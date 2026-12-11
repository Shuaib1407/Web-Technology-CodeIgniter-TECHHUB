<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    // LOGIN PAGE
    public function login()
    {
        return view('auth/login');
    }

    // LOGIN AUTHENTICATION
    public function authenticate()
    {
        $rules = [
            'email' => 'required|valid_email',
            'password' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();

        $user = $userModel
            ->where('email', $this->request->getPost('email'))
            ->first();

        if (!$user || !password_verify(
            $this->request->getPost('password'),
            $user['password']
        )) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Invalid email or password.');
        }

        // CREATE LOGIN SESSION
        session()->regenerate();

        session()->set([
            'user_id' => $user['id'],
            'user_name' => $user['name'],
            'user_email' => $user['email'],
            'isLoggedIn' => true
        ]);

        // REDIRECT TO TECHHUB HOMEPAGE
        return redirect()->to('/');
    }

    // REGISTRATION PAGE
    public function register()
    {
        return view('auth/register');
    }

    // STORE NEW USER
    public function store()
    {
        $rules = [
            'name' => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[8]',
            'confirm_password' => 'required|matches[password]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();

        $userModel->insert([
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            )
        ]);

        $userId = $userModel->getInsertID();

        // CREATE LOGIN SESSION AFTER REGISTRATION
        session()->regenerate();

        session()->set([
            'user_id' => $userId,
            'user_name' => $this->request->getPost('name'),
            'user_email' => $this->request->getPost('email'),
            'isLoggedIn' => true
        ]);

        // REDIRECT TO HOMEPAGE
        return redirect()->to('/');
    }

    // LOGOUT
    public function logout()
    {
        session()->destroy();

        return view('logout/index');
    }

    // PROFILE PAGE
    public function profile()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $userModel = new UserModel();

        $user = $userModel->find(session()->get('user_id'));

        if (!$user) {
            session()->destroy();

            return redirect()->to('/login');
        }

        return view('profile/index', [
            'user' => $user
        ]);
    }

    // UPDATE PROFILE
    public function updateProfile()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $id = session()->get('user_id');

        $rules = [
            'name' => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $name = trim($this->request->getPost('name'));
        $email = trim($this->request->getPost('email'));

        $userModel = new UserModel();

        // CHECK WHETHER ANOTHER USER ALREADY USES THIS EMAIL
        $existingUser = $userModel
            ->where('email', $email)
            ->where('id !=', $id)
            ->first();

        if ($existingUser) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'This email is already registered.');
        }

        // UPDATE USER DETAILS
        $userModel->update($id, [
            'name' => $name,
            'email' => $email
        ]);

        // UPDATE SESSION DETAILS
        session()->set([
            'user_name' => $name,
            'user_email' => $email
        ]);

        return redirect()->to('/profile')
            ->with('success', 'Profile updated successfully!');
    }
}