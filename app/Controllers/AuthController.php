<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Request;
use App\Core\Session;
use App\Services\AuthService;

class AuthController extends Controller
{
    public function showLogin(Request $request): void
    {
        $this->view('auth/login', [
            'title' => 'Sign In',
            'layout' => 'guest',
        ]);
    }

    public function login(Request $request): void
    {
        if (! Csrf::verify($request->input('_token'))) {
            flash('error', 'Session expired. Please try again.');
            $this->redirect('/login');
        }

        $identifier = trim((string) $request->input('identifier'));
        $password = (string) $request->input('password');

        $_SESSION['_old'] = ['identifier' => $identifier];

        if ($identifier === '' || $password === '') {
            flash('error', 'Username or email and password are required.');
            $this->redirect('/login');
        }

        $auth = new AuthService();

        if (! $auth->attempt($identifier, $password, $request->ip(), $request->userAgent())) {
            flash('error', 'Invalid login details.');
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
