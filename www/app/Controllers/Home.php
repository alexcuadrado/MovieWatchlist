<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $userEmail = (string) session()->get('user_email');
        $username = null;

        if ($userEmail !== '') {
            $parts = explode('@', $userEmail);
            $username = $parts[0] ?? null;
        }

        return view('home/index', [
            'isAuthenticated' => session()->get('user_id') !== null,
            'username' => $username,
        ]);
    }
}
