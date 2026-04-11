<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function signUp()
    {
        if (session()->get('user_id') !== null) {
            return redirect()->to('/');
        }

        return view('auth/sign_up');
    }

    public function attemptSignUp()
    {
        if (! $this->validate($this->getSignUpRules(), $this->getSignUpMessages())) {
            return redirect()->to('/sign-up')->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();

        $userModel->insert([
            'email' => (string) $this->request->getPost('email'),
            'password' => (string) $this->request->getPost('password'),
        ]);

        return redirect()->to('/sign-in')->with('success', 'Your account has been created. You can sign in now.');
    }

    public function signIn()
    {
        if (session()->get('user_id') !== null) {
            return redirect()->to('/');
        }

        return view('auth/sign_in');
    }

    public function attemptSignIn()
    {
        if (! $this->validate($this->getSignInRules(), $this->getSignInMessages())) {
            return redirect()->to('/sign-in')->withInput()->with('errors', $this->validator->getErrors());
        }

        $email = (string) $this->request->getPost('email');
        $password = (string) $this->request->getPost('password');

        $userModel = new UserModel();
        $user = $userModel->findByEmail($email);

        if ($user === null) {
            return redirect()->to('/sign-in')
                ->withInput()
                ->with('auth_error', 'User with this email address does not exist.');
        }

        if (! password_verify($password, (string) $user['password'])) {
            return redirect()->to('/sign-in')
                ->withInput()
                ->with('auth_error', 'Your email and/or password are incorrect.');
        }

        session()->set([
            'user_id' => (int) $user['id'],
            'user_email' => (string) $user['email'],
        ]);

        return redirect()->to('/');
    }

    public function signOut()
    {
        session()->destroy();

        return redirect()->to('/sign-in')->with('success', 'You have signed out.');
    }

    private function getSignUpRules(): array
    {
        return [
            'email' => 'required|valid_email|regex_match[/@salle\.url\.edu$/i]|is_unique[users.email]',
            'password' => 'required|min_length[7]|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/]',
            'repeat_password' => 'required|matches[password]',
        ];
    }

    private function getSignUpMessages(): array
    {
        return [
            'email' => [
                'required' => 'The email address is not valid.',
                'valid_email' => 'The email address is not valid.',
                'regex_match' => 'Only emails from the domain @salle.url.edu are accepted.',
                'is_unique' => 'The email address is already registered.',
            ],
            'password' => [
                'required' => 'The password must contain at least 7 characters.',
                'min_length' => 'The password must contain at least 7 characters.',
                'regex_match' => 'The password must contain both upper and lower case letters and numbers.',
            ],
            'repeat_password' => [
                'required' => 'Passwords do not match.',
                'matches' => 'Passwords do not match.',
            ],
        ];
    }

    private function getSignInRules(): array
    {
        return [
            'email' => 'required|valid_email|regex_match[/@salle\.url\.edu$/i]',
            'password' => 'required|min_length[7]|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/]',
        ];
    }

    private function getSignInMessages(): array
    {
        return [
            'email' => [
                'required' => 'The email address is not valid.',
                'valid_email' => 'The email address is not valid.',
                'regex_match' => 'Only emails from the domain @salle.url.edu are accepted.',
            ],
            'password' => [
                'required' => 'The password must contain at least 7 characters.',
                'min_length' => 'The password must contain at least 7 characters.',
                'regex_match' => 'The password must contain both upper and lower case letters and numbers.',
            ],
        ];
    }
}
