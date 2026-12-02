const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const { spawn } = require('node:child_process');
const { once } = require('node:events');
const { setTimeout: delay } = require('node:timers/promises');

const [baseUrl, fixtureDirectory] = process.argv.slice(2);
const profile = path.join(fixtureDirectory, 'chrome-profile');
const accounts = JSON.parse(process.env.SHOPEASE_ACCOUNTS);
const shouldCapture = process.env.SHOPEASE_CAPTURE === '1';

const chrome = spawn(process.env.SHOPEASE_CHROME, [
  '--headless=new',
  '--disable-gpu',
  '--no-first-run',
  '--disable-background-networking',
  '--host-resolver-rules=MAP * ~NOTFOUND, EXCLUDE 127.0.0.1',
  '--remote-debugging-port=0',
  '--user-data-dir=' + profile,
  '--no-sandbox',
  'about:blank',
], { windowsHide: true, stdio: 'ignore' });

async function eventually(check, description) {
  for (let i = 0; i < 120; i++) {
    if (await check()) {
      return;
    }
    await delay(75);
  }
  throw new Error('Timed out waiting for ' + description);
}

async function connect() {
  let endpoint;
  await eventually(async () => {
    try {
      const [port] = fs.readFileSync(path.join(profile, 'DevToolsActivePort'), 'utf8').split(/\r?\n/);
      const pages = await (await fetch('http://127.0.0.1:' + port + '/json/list', {
        signal: AbortSignal.timeout(750),
      })).json();
      endpoint = pages.find((page) => page.type === 'page')?.webSocketDebuggerUrl;
      return Boolean(endpoint);
    } catch {
      return false;
    }
  }, 'Chrome DevTools');

  const socket = new WebSocket(endpoint);
  await once(socket, 'open', { signal: AbortSignal.timeout(4000) });
  return socket;
}

async function run(socket) {
  let seq = 0;
  const pending = new Map();
  const runtimeErrors = [];

  socket.addEventListener('message', ({ data }) => {
    const msg = JSON.parse(data);
    if (msg.id && pending.has(msg.id)) {
      pending.get(msg.id)(msg);
      return;
    }
    if (msg.method === 'Runtime.exceptionThrown') {
      runtimeErrors.push(msg.params?.exceptionDetails?.text || 'Runtime exception');
    }
  });

  const send = (method, params = {}) => new Promise((resolve, reject) => {
    const id = ++seq;
    const timer = setTimeout(() => {
      pending.delete(id);
      reject(new Error('Timeout: ' + method));
    }, 8000);
    pending.set(id, ({ result, error }) => {
      clearTimeout(timer);
      pending.delete(id);
      error ? reject(new Error(error.message)) : resolve(result);
    });
    socket.send(JSON.stringify({ id, method, params }));
  });

  const evaluate = async (expression) => {
    const { result, exceptionDetails } = await send('Runtime.evaluate', {
      expression,
      returnByValue: true,
    });
    if (exceptionDetails) {
      throw new Error(exceptionDetails.text);
    }
    return result.value;
  };

  const viewport = async (width, height, mobile = false) => {
    await send('Emulation.setDeviceMetricsOverride', {
      width,
      height,
      deviceScaleFactor: 1,
      mobile,
    });
    await eventually(() => evaluate(`window.innerWidth === ${width}`), `${width}px viewport`);
  };

  const assertLayoutHealthy = async (label) => {
    const check = await evaluate(`(() => {
      const imgs = Array.from(document.querySelectorAll('img'));
      const brokenImgs = imgs.filter(img => !img.complete || img.naturalWidth === 0).map(img => img.src);
      const overflow = document.documentElement.scrollWidth > window.innerWidth;
      return { brokenImgs, overflow, scrollWidth: document.documentElement.scrollWidth, innerWidth: window.innerWidth };
    })()`);
    assert.deepEqual(check.brokenImgs, [], `Broken images on ${label}: ${check.brokenImgs.join(', ')}`);
    assert.equal(check.overflow, false, `Horizontal overflow on ${label}: ${check.scrollWidth} > ${check.innerWidth}`);
  };

  const visit = async (route, expectedText) => {
    await send('Page.navigate', { url: new URL(route, baseUrl).href });
    await eventually(
      () => evaluate(`document.readyState === 'complete' && document.body && document.body.innerText.includes(${JSON.stringify(expectedText)})`),
      `${route} containing "${expectedText}"`
    );
    await delay(150);
    await assertLayoutHealthy(route);
  };

  const snap = async (name) => {
    if (!shouldCapture) {
      return;
    }
    await evaluate(`(() => {
      const tb = document.getElementById('toolbarContainer');
      if (tb) tb.style.display = 'none';
    })()`);
    const dir = path.resolve('docs', 'screenshots');
    fs.mkdirSync(dir, { recursive: true });
    const { data } = await send('Page.captureScreenshot', { format: 'png' });
    fs.writeFileSync(path.join(dir, name + '.png'), Buffer.from(data, 'base64'));
  };

  const submitLogin = async (email, password, expectedPath, expectedText) => {
    await visit('/login', 'Login Pengguna');
    await evaluate(`(() => {
      document.querySelector('main [name=email]').value = ${JSON.stringify(email)};
      document.querySelector('main [name=password]').value = ${JSON.stringify(password)};
      document.querySelector('main form button[type=submit]').click();
    })()`);
    await eventually(
      () => evaluate(`document.readyState === 'complete' && location.pathname === ${JSON.stringify(expectedPath)} && document.body.innerText.includes(${JSON.stringify(expectedText)})`),
      `login -> ${expectedPath}`
    );
    await delay(150);
    await assertLayoutHealthy(expectedPath);
  };

  const logout = async () => {
    await evaluate(`document.querySelector('header form[action$="/logout"] button[type=submit]').click()`);
    await eventually(
      () => evaluate(`document.readyState === 'complete' && location.pathname === '/login' && document.body.innerText.includes('Anda berhasil logout.')`),
      'logout redirect to /login'
    );
    await delay(150);
  };

  await send('Page.enable');
  await viewport(1440, 900);

  // 1. Register page
  await visit('/register', 'Registrasi Akun Baru');
  await snap('register-page');

  // 2. Registration validation error (password mismatch)
  await evaluate(`(() => {
    document.querySelector('[name=name]').value = 'Sari Pelanggan';
    document.querySelector('[name=email]').value = 'sari.baru@shopease.test';
    document.querySelector('[name=phone]').value = '081234567890';
    document.querySelector('[name=address]').value = 'Jl. Melati No. 4, Surabaya';
    document.querySelector('[name=password]').value = 'Rahasia123!';
    document.querySelector('[name=password_confirm]').value = 'Salah123!';
    document.querySelector('main form button[type=submit]').click();
  })()`);
  await eventually(
    () => evaluate(`document.readyState === 'complete' && document.body.innerText.includes('Konfirmasi password tidak sama.')`),
    'registration validation alert'
  );
  await delay(150);
  await snap('register-validation-error');

  // 3. Successful registration -> redirects to /login with flash success
  await evaluate(`(() => {
    document.querySelector('[name=password]').value = 'Rahasia123!';
    document.querySelector('[name=password_confirm]').value = 'Rahasia123!';
    document.querySelector('main form button[type=submit]').click();
  })()`);
  await eventually(
    () => evaluate(`document.readyState === 'complete' && location.pathname === '/login' && document.body.innerText.includes('Registrasi berhasil. Silakan login.')`),
    'successful registration redirect'
  );
  await delay(150);
  await snap('register-success-login');

  // 4. Login failure with wrong password
  await evaluate(`(() => {
    document.querySelector('main [name=email]').value = 'sari.baru@shopease.test';
    document.querySelector('main [name=password]').value = 'SalahPassword123';
    document.querySelector('main form button[type=submit]').click();
  })()`);
  await eventually(
    () => evaluate(`document.readyState === 'complete' && location.pathname === '/login' && document.body.innerText.includes('Email atau password salah.')`),
    'invalid login error alert'
  );
  await delay(150);
  await snap('login-error');

  // 5. Login as newly registered customer -> /
  await submitLogin('sari.baru@shopease.test', 'Rahasia123!', '/', 'Profil Saya');
  await snap('customer-home-logged-in');

  // 6. Customer profile (/akun)
  await visit('/akun', 'sari.baru@shopease.test');
  await snap('customer-profile');

  // 7. Customer tries accessing /admin -> AuthFilter redirects to / with error flash
  await send('Page.navigate', { url: new URL('/admin', baseUrl).href });
  await eventually(
    () => evaluate(`document.readyState === 'complete' && location.pathname === '/' && document.body.innerText.includes('Anda tidak memiliki izin untuk mengakses halaman tersebut.')`),
    'AuthFilter role restriction redirect'
  );
  await delay(150);
  await snap('auth-filter-role-denied');

  // 8. Logout customer -> /login
  await logout();
  await snap('logout-success');

  // 9. Guest accessing /admin -> AuthFilter redirects to /login
  await send('Page.navigate', { url: new URL('/admin', baseUrl).href });
  await eventually(
    () => evaluate(`document.readyState === 'complete' && location.pathname === '/login' && document.body.innerText.includes('Silakan login terlebih dahulu.')`),
    'AuthFilter guest redirect'
  );
  await delay(150);
  await snap('auth-filter-guest-redirect');

  // 10. Admin login -> /admin
  await submitLogin(accounts.admin.email, accounts.admin.password, '/admin', 'Dashboard Admin ShopEase');
  await snap('admin-dashboard');
  await logout();

  // 11. Operator login -> /operator
  await submitLogin(accounts.operator.email, accounts.operator.password, '/operator', 'Dashboard Operator ShopEase');
  await snap('operator-dashboard');
  await logout();

  // 12. Mobile viewport check on /login
  await viewport(390, 844, true);
  await visit('/login', 'Login Pengguna');
  await snap('login-mobile');

  assert.deepEqual(runtimeErrors, [], 'Runtime console exceptions: ' + runtimeErrors.join('; '));
  console.log('Chrome smoke test passed all authentication scenarios cleanly.');
}

(async () => {
  const socket = await connect();
  try {
    await run(socket);
  } finally {
    socket.close();
  }
})()
  .catch((error) => {
    console.error(error);
    process.exitCode = 1;
  })
  .finally(() => {
    chrome.kill('SIGKILL');
  });
