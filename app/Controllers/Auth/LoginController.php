<?php

namespace App\Controllers\Auth;

use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Request;
use App\Core\Session;
use App\Services\AuthService;

class LoginController extends Controller
{
    public function show(Request $request): void
    {
        $this->view('auth/login', ['title' => 'Sign In'], 'layouts/guest');
    }

    public function login(Request $request): void
    {
        $_SESSION['_old'] = [
            'identifier' => trim((string) $request->input('identifier')),
        ];

        if (! Csrf::verify($request->input('_token'))) {
            flash('error', 'Session validation failed. Please try again.');
            $this->redirect('/login');
        }

        $identifier = trim((string) $request->input('identifier'));
        $password = (string) $request->input('password');

        if ($identifier === '' || $password === '') {
            flash('error', 'Username/email and password are required.');
            $this->redirect('/login');
        }

        $auth = new AuthService();
        $success = $auth->attempt($identifier, $password, $request->ip(), $request->userAgent());

        if (! $success) {
            flash('error', 'Invalid credentials or inactive account.');
            $this->redirect('/login');
        }

        Session::forget('_old');
        flash('success', 'Welcome back.');
        $this->redirect('/dashboard');
    }

    public function logout(Request $request): void
    {
        if (Csrf::verify($request->input('_token'))) {
            (new AuthService())->logout($request->ip(), $request->userAgent());
        }

        $this->redirect('/login');
    }
}
