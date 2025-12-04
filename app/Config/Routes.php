<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Home route - show landing page
$routes->get('/', 'HomeController::landing');

// Dashboard redirect route for authenticated users
$routes->get('/dashboard', function() {
    $session = \Config\Services::session();
    if ($session->get('isLoggedIn')) {
        $roleName = $session->get('role_name');
        if ($roleName === 'admin') {
            return redirect()->to('/admin/dashboard');
        } else {
            return redirect()->to('/user/dashboard');
        }
    }
    return redirect()->to('/auth/login');
});

// Authentication Routes (no filters needed)
$routes->group('auth', function($routes) {
    $routes->get('login', 'AuthController::login');
    $routes->post('login', 'AuthController::attemptLogin');
    $routes->get('register', 'AuthController::register');
    $routes->post('register', 'AuthController::attemptRegister');
    $routes->get('logout', 'AuthController::logout');
});

// User Dashboard Routes (requires authentication)
$routes->group('user', ['filter' => 'auth'], function($routes) {
    $routes->get('dashboard', 'UserController::dashboard');
    $routes->get('profile', 'UserController::profile');
    $routes->post('profile/update', 'UserController::updateProfile');
    $routes->get('subscriptions', 'UserController::subscriptions');
    $routes->get('payments', 'UserController::payments');
    $routes->get('payments/receipt/(:num)', 'UserController::downloadReceipt/$1');
    $routes->get('payments/receipt-data/(:num)', 'UserController::getReceiptData/$1');
});

// Public Subscription Routes (no authentication required)
$routes->get('subscriptions/plans', 'SubscriptionController::plans');

// Subscription Routes (requires authentication)
$routes->group('subscriptions', ['filter' => 'auth'], function($routes) {
    $routes->get('subscribe/(:num)', 'SubscriptionController::subscribe/$1');
    $routes->post('process', 'SubscriptionController::processSubscription');
    $routes->get('cancel/(:num)', 'SubscriptionController::cancel/$1');
    $routes->post('payment', 'PaymentController::processPayment');
});

// Admin Routes (requires admin privileges)
$routes->group('admin', ['filter' => 'admin'], function($routes) {
    // Dashboard
    $routes->get('dashboard', 'AdminController::dashboard');
    
    // User Management
    $routes->get('users', 'AdminController::users');
    $routes->get('users/create', 'AdminController::createUser');
    $routes->post('users/store', 'AdminController::storeUser');
    $routes->get('users/edit/(:num)', 'AdminController::editUser/$1');
    $routes->post('users/update/(:num)', 'AdminController::updateUser/$1');
    $routes->get('users/delete/(:num)', 'AdminController::deleteUser/$1');
    $routes->get('users/view/(:num)', 'AdminController::viewUser/$1');
    
    // Subscription Plan Management
    $routes->get('plans', 'AdminController::plans');
    $routes->get('plans/create', 'AdminController::createPlan');
    $routes->post('plans/store', 'AdminController::storePlan');
    $routes->get('plans/edit/(:num)', 'AdminController::editPlan/$1');
    $routes->post('plans/update/(:num)', 'AdminController::updatePlan/$1');
    $routes->get('plans/delete/(:num)', 'AdminController::deletePlan/$1');
    
    // Subscription Management
    $routes->get('subscriptions', 'AdminController::subscriptions');
    $routes->get('subscriptions/view/(:num)', 'AdminController::viewSubscription/$1');
    $routes->get('subscriptions/edit/(:num)', 'AdminController::editSubscription/$1');
    $routes->post('subscriptions/update-status/(:num)', 'AdminController::updateSubscriptionStatus/$1');
    
    // Payment Management
    $routes->get('payments', 'AdminController::payments');
    $routes->get('payments/view/(:num)', 'AdminController::viewPayment/$1');
    $routes->post('payments/update-status/(:num)', 'AdminController::updatePaymentStatus/$1');
    
    // GCash Payment Verification
    $routes->get('pending-payments', 'AdminController::pendingPayments');
    $routes->post('verify-payment/(:num)', 'AdminController::verifyPayment/$1');
    $routes->post('reject-payment/(:num)', 'AdminController::rejectPayment/$1');
    $routes->get('payment-proof/(:num)', 'AdminController::viewPaymentProof/$1');
    $routes->get('view-payment-proof/(:num)', 'AdminController::viewPaymentProof/$1');
    
    // Reports
    $routes->get('reports', 'AdminController::reports');
    $routes->get('reports/revenue', 'AdminController::revenueReport');
    $routes->get('reports/members', 'AdminController::membersReport');
    $routes->get('reports/export', 'AdminController::exportReport');
});

// API Routes (for REST API functionality)
$routes->group('api', function($routes) {
    // Subscription Plans API
    $routes->get('plans', 'ApiController::getPlans');
    $routes->get('plans/(:num)', 'ApiController::getPlan/$1');
    
    // User Subscriptions API (requires authentication)
    $routes->group('user', ['filter' => 'auth'], function($routes) {
        $routes->get('subscriptions', 'ApiController::getUserSubscriptions');
        $routes->post('subscribe', 'ApiController::createSubscription');
        $routes->get('payments', 'ApiController::getUserPayments');
    });
    
    // Admin API (requires admin privileges)
    $routes->group('admin', ['filter' => 'admin'], function($routes) {
        $routes->get('stats', 'ApiController::getStats');
        $routes->get('revenue', 'ApiController::getRevenue');
        $routes->get('members', 'ApiController::getMembers');
        $routes->get('subscriptions', 'ApiController::getAllSubscriptions');
        $routes->get('payments', 'ApiController::getAllPayments');
    });
});
