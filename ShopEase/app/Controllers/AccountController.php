<?php

namespace App\Controllers;

use App\Models\UserModel;

class AccountController extends BaseController
{
    public function profile(): string
    {
        $userModel = new UserModel();
        $user      = $userModel
            ->select('id_user, name, email, role, phone, address, created_at, updated_at')
            ->find((int) session()->get('user_id'));

        $data = array_merge(
            $this->baseViewData('Profil Akun - ShopEase', 'akun'),
            ['account' => $user]
        );

        return view('account/profile', $data);
    }
}
