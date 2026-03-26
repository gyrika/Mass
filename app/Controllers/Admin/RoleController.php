<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Models\Permission;
use App\Models\Role;
use App\Services\AuthService;

class RoleController extends Controller
{
    public function index(Request $request): void
    {
        $this->view('admin/roles/index', [
            'title' => 'Roles & Permissions',
            'roles' => (new Role())->all(),
            'permissions' => (new Permission())->all(),
            'matrix' => (new Role())->permissionMatrix(),
            'authUser' => AuthService::user(),
        ]);
    }
}
