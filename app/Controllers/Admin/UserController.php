<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Request;
use App\Models\Role;
use App\Models\User;
use App\Services\AuditService;
use App\Services\AuthService;

class UserController extends Controller
{
    public function index(Request $request): void
    {
        $this->view('admin/users/index', [
            'title' => 'Users',
            'users' => (new User())->all(),
            'roles' => (new Role())->all(),
            'authUser' => AuthService::user(),
        ]);
    }

    public function store(Request $request): void
    {
        if (! Csrf::verify($request->input('_token'))) {
            flash('error', 'Session validation failed.');
            $this->redirect('/admin/users');
        }

        $fullName = trim((string) $request->input('full_name'));
        $username = trim((string) $request->input('username'));
        $email = trim((string) $request->input('email'));
        $phone = trim((string) $request->input('phone'));
        $password = (string) $request->input('password');
        $roleId = (int) $request->input('role_id');
        $authUser = AuthService::user();

        if ($fullName === '' || $username === '' || $email === '' || $password === '' || $roleId === 0) {
            flash('error', 'All required user fields must be completed.');
            $this->redirect('/admin/users');
        }

        $userId = (new User())->create([
            'role_id' => $roleId,
            'full_name' => $fullName,
            'username' => $username,
            'email' => $email,
            'phone' => $phone ?: null,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'is_active' => 1,
            'created_by' => $authUser['id'],
            'updated_by' => $authUser['id'],
        ]);

        AuditService::log(
            $authUser['id'],
            'user.create',
            'user',
            $userId,
            'Created a new user account.',
            $request->ip(),
            $request->userAgent(),
            null,
            ['full_name' => $fullName, 'username' => $username, 'role_id' => $roleId]
        );

        flash('success', 'User created successfully.');
        $this->redirect('/admin/users');
    }

    public function update(Request $request): void
    {
        if (! Csrf::verify($request->input('_token'))) {
            flash('error', 'Session validation failed.');
            $this->redirect('/admin/users');
        }

        $userId = (int) $request->input('user_id');
        $roleId = (int) $request->input('role_id');
        $isActive = $request->input('is_active') === '1';
        $authUser = AuthService::user();

        if ($userId === 0 || $roleId === 0) {
            flash('error', 'User update data is incomplete.');
            $this->redirect('/admin/users');
        }

        $targetUserModel = new User();
        $before = $targetUserModel->find($userId);

        if (! $before) {
            flash('error', 'User record not found.');
            $this->redirect('/admin/users');
        }

        if (($before['role_code'] ?? '') === 'super_admin' && ($authUser['role_code'] ?? '') !== 'super_admin') {
            flash('error', 'Only a Super Admin can change a Super Admin account.');
            $this->redirect('/admin/users');
        }

        $targetUserModel->updateRoleAndStatus($userId, $roleId, $isActive, (int) $authUser['id']);

        AuditService::log(
            $authUser['id'],
            'user.update',
            'user',
            $userId,
            'Updated user role or account status.',
            $request->ip(),
            $request->userAgent(),
            ['role_id' => $before['role_id'], 'is_active' => $before['is_active']],
            ['role_id' => $roleId, 'is_active' => $isActive ? 1 : 0]
        );

        flash('success', 'User updated successfully.');
        $this->redirect('/admin/users');
    }
}
