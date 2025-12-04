<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\MembershipModel;
use CodeIgniter\HTTP\ResponseInterface;

class AuthController extends BaseController
{
    protected $userModel;
    protected $membershipModel;
    protected $session;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->membershipModel = new MembershipModel();
        $this->session = \Config\Services::session();
    }

    public function login()
    {
        // If user is already logged in, redirect to dashboard
        if ($this->session->get('isLoggedIn')) {
            return $this->redirectToDashboard();
        }

        $data = [
            'title' => 'Login - John\'s Gym',
            'validation' => \Config\Services::validation()
        ];

        return view('auth/login', $data);
    }

    public function attemptLogin()
    {
        $rules = [
            'username' => 'required',
            'password' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Try login with username or email
        $user = $this->userModel->getUserByUsername($username);
        if (!$user) {
            $user = $this->userModel->getUserByEmail($username);
        }

        if ($user && password_verify($password, $user['password']) && $user['is_active']) {
            $sessionData = [
                'user_id' => $user['id'],
                'username' => $user['username'],
                'email' => $user['email'],
                'role_id' => $user['role_id'],
                'role_name' => $user['role_name'],
                'first_name' => $user['first_name'],
                'last_name' => $user['last_name'],
                'isLoggedIn' => true
            ];

            $this->session->set($sessionData);
            
            return redirect()->to($this->getDashboardUrl($user['role_name']))
                           ->with('message', 'Welcome back, ' . $user['first_name'] . '!');
        }

        return redirect()->back()->withInput()
                        ->with('error', 'Invalid username/email or password.');
    }

    public function register()
    {
        // If user is already logged in, redirect to dashboard
        if ($this->session->get('isLoggedIn')) {
            return $this->redirectToDashboard();
        }

        $data = [
            'title' => 'Register - John\'s Gym',
            'validation' => \Config\Services::validation()
        ];

        return view('auth/register', $data);
    }

    public function attemptRegister()
    {
        $rules = [
            'username' => 'required|alpha_numeric_punct|min_length[3]|max_length[100]|is_unique[users.username]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'confirm_password' => 'required|matches[password]',
            'first_name' => 'required|alpha_space|max_length[100]',
            'last_name' => 'required|alpha_space|max_length[100]',
            'phone' => 'permit_empty|max_length[20]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userData = [
            'role_id' => 2, // User role
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'first_name' => $this->request->getPost('first_name'),
            'last_name' => $this->request->getPost('last_name'),
            'phone' => $this->request->getPost('phone') ?: null,
            'address' => $this->request->getPost('address') ?: null,
            'date_of_birth' => $this->request->getPost('date_of_birth') ?: null,
            'gender' => $this->request->getPost('gender') ?: null,
            'is_active' => true
        ];

        if ($userId = $this->userModel->insert($userData)) {
            // Create membership record
            $membershipData = [
                'user_id' => $userId,
                'join_date' => date('Y-m-d'),
                'emergency_contact_name' => $this->request->getPost('emergency_contact_name'),
                'emergency_contact_phone' => $this->request->getPost('emergency_contact_phone'),
                'medical_conditions' => $this->request->getPost('medical_conditions'),
                'fitness_goals' => $this->request->getPost('fitness_goals')
            ];

            $this->membershipModel->insert($membershipData);

            return redirect()->to('/auth/login')
                           ->with('message', 'Registration successful! Please login to continue.');
        }

        return redirect()->back()->withInput()
                        ->with('error', 'Registration failed. Please try again.');
    }

    public function logout()
    {
        $this->session->destroy();
        return redirect()->to('/auth/login')->with('message', 'You have been logged out successfully.');
    }

    private function redirectToDashboard()
    {
        $roleName = $this->session->get('role_name');
        return redirect()->to($this->getDashboardUrl($roleName));
    }

    private function getDashboardUrl($roleName)
    {
        switch ($roleName) {
            case 'admin':
                return '/admin/dashboard';
            case 'user':
            default:
                return '/user/dashboard';
        }
    }
}
