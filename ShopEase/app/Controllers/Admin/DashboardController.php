<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\StorefrontCatalog;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $userModel  = new UserModel();
        $roleCounts = $userModel->countByRole();
        $users      = $userModel
            ->select('id_user, name, email, role, phone, address, created_at')
            ->orderBy('id_user', 'DESC')
            ->findAll();

        $data = array_merge(
            $this->baseViewData('Dashboard Admin - ShopEase', 'admin'),
            [
                'roleCounts'       => $roleCounts,
                'users'            => $users,
                'totalProducts'    => count(StorefrontCatalog::getActiveProducts()),
                'totalCategories'  => count(StorefrontCatalog::getActiveCategoriesWithCounts()),
            ]
        );

        return view('admin/dashboard', $data);
    }
}
