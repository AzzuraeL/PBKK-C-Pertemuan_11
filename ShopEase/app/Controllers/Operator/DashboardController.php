<?php

namespace App\Controllers\Operator;

use App\Controllers\BaseController;
use App\Libraries\StorefrontCatalog;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $userModel  = new UserModel();
        $roleCounts = $userModel->countByRole();
        $products   = StorefrontCatalog::getActiveProducts();

        $lowStockProducts = array_values(array_filter(
            $products,
            static fn (array $product): bool => (int) $product['stock'] <= 15
        ));

        $data = array_merge(
            $this->baseViewData('Dashboard Operator - ShopEase', 'operator'),
            [
                'roleCounts'       => $roleCounts,
                'totalProducts'    => count($products),
                'lowStockProducts' => $lowStockProducts,
            ]
        );

        return view('operator/dashboard', $data);
    }
}
