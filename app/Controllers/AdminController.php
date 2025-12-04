<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\SubscriptionPlanModel;
use App\Models\UserSubscriptionModel;
use App\Models\PaymentModel;
use App\Models\MembershipModel;
use CodeIgniter\HTTP\ResponseInterface;

class AdminController extends BaseController
{
    protected $userModel;
    protected $subscriptionPlanModel;
    protected $userSubscriptionModel;
    protected $paymentModel;
    protected $membershipModel;
    protected $session;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->subscriptionPlanModel = new SubscriptionPlanModel();
        $this->userSubscriptionModel = new UserSubscriptionModel();
        $this->paymentModel = new PaymentModel();
        $this->membershipModel = new MembershipModel();
        $this->session = \Config\Services::session();
    }

    public function dashboard()
    {
        // Get dashboard statistics
        $totalUsers = $this->userModel->where('role_id', 2)->countAllResults();
        $activeSubscriptions = $this->userSubscriptionModel->where('status', 'active')->countAllResults();
        $totalRevenue = $this->paymentModel->getTotalRevenue();
        $monthlyRevenue = $this->paymentModel->getTotalRevenue(date('Y-m-01'), date('Y-m-t'));
        
        // Get recent activities
        $recentUsers = $this->userModel->select('users.*, roles.name as role_name')
                                     ->join('roles', 'roles.id = users.role_id')
                                     ->where('users.role_id', 2)
                                     ->orderBy('users.created_at', 'DESC')
                                     ->limit(5)
                                     ->findAll();
                                     
        $recentPayments = $this->paymentModel->select('payments.*, users.first_name, users.last_name, subscription_plans.name as plan_name')
                                           ->join('user_subscriptions', 'user_subscriptions.id = payments.user_subscription_id')
                                           ->join('users', 'users.id = user_subscriptions.user_id')
                                           ->join('subscription_plans', 'subscription_plans.id = user_subscriptions.subscription_plan_id')
                                           ->orderBy('payments.created_at', 'DESC')
                                           ->limit(5)
                                           ->findAll();

        // Get expiring subscriptions
        $expiringSubscriptions = $this->userSubscriptionModel->getExpiringSubscriptions(7);

        $data = [
            'title' => 'Admin Dashboard - John\'s Gym',
            'showNavbar' => true,
            'showFooter' => true,
            'stats' => [
                'totalUsers' => $totalUsers,
                'activeSubscriptions' => $activeSubscriptions,
                'totalRevenue' => $totalRevenue,
                'monthlyRevenue' => $monthlyRevenue
            ],
            'recentUsers' => $recentUsers,
            'recentPayments' => $recentPayments,
            'expiringSubscriptions' => $expiringSubscriptions
        ];

        return view('admin/dashboard', $data);
    }

    public function users()
    {
        $search = $this->request->getGet('search');
        $builder = $this->userModel->select('users.*, roles.name as role_name')
                                  ->join('roles', 'roles.id = users.role_id');

        if ($search) {
            $builder->groupStart()
                   ->like('users.first_name', $search)
                   ->orLike('users.last_name', $search)
                   ->orLike('users.email', $search)
                   ->orLike('users.username', $search)
                   ->groupEnd();
        }

        $users = $builder->paginate(20);
        $pager = $this->userModel->pager;

        $data = [
            'title' => 'Manage Users - John\'s Gym',
            'showNavbar' => true,
            'showFooter' => true,
            'users' => $users,
            'pager' => $pager,
            'search' => $search
        ];

        return view('admin/users', $data);
    }

    public function plans()
    {
        $plans = $this->subscriptionPlanModel->findAll();

        $data = [
            'title' => 'Manage Plans - John\'s Gym',
            'showNavbar' => true,
            'showFooter' => true,
            'plans' => $plans
        ];

        return view('admin/plans', $data);
    }

    public function createPlan()
    {
        $data = [
            'title' => 'Create Plan - John\'s Gym',
            'showNavbar' => true,
            'showFooter' => true,
            'validation' => \Config\Services::validation()
        ];

        return view('admin/create_plan', $data);
    }

    public function storePlan()
    {
        // Handle backward compatibility for old form format
        $duration = $this->request->getPost('duration');
        $durationType = $this->request->getPost('duration_type');
        $durationMonths = $this->request->getPost('duration_months');
        
        // Convert old format to months if needed
        if (!$durationMonths && $duration && $durationType) {
            switch ($durationType) {
                case 'day':
                    $durationMonths = max(1, ceil($duration / 30));
                    break;
                case 'week':
                    $durationMonths = max(1, ceil($duration / 4));
                    break;
                case 'month':
                    $durationMonths = $duration;
                    break;
                case 'year':
                    $durationMonths = $duration * 12;
                    break;
                default:
                    $durationMonths = null;
            }
        }

        $rules = [
            'name' => 'required|max_length[100]',
            'price' => 'required|decimal|greater_than[0]'
        ];

        if (!$durationMonths || $durationMonths < 1) {
            return redirect()->back()->withInput()->with('errors', ['duration_months' => 'The duration_months field is required.']);
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Process features
        $features = $this->request->getPost('features');
        $featuresArray = array_filter(explode("\n", $features));
        
        $planData = [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'duration_months' => $durationMonths,
            'price' => $this->request->getPost('price'),
            'features' => $featuresArray, // Store as array, not JSON string
            'is_active' => ($this->request->getPost('status') ?? 'active') === 'active'
        ];

        if ($this->subscriptionPlanModel->insert($planData)) {
            return redirect()->to('/admin/plans')->with('message', 'Subscription plan created successfully!');
        }

        return redirect()->back()->withInput()->with('error', 'Failed to create plan. Please try again.');
    }

    public function subscriptions()
    {
        // Get subscription statistics
        $stats = [
            'active' => $this->userSubscriptionModel->where('status', 'active')->countAllResults(),
            'pending' => $this->userSubscriptionModel->where('status', 'pending')->countAllResults(),
            'expired' => $this->userSubscriptionModel->where('status', 'expired')->countAllResults(),
            'suspended' => $this->userSubscriptionModel->where('status', 'suspended')->countAllResults()
        ];

        // Get pending payments count for GCash verification
        $pendingPaymentsCount = $this->userSubscriptionModel
            ->where('payment_method', 'gcash')
            ->where('payment_verified', 0)
            ->where('status', 'pending')
            ->countAllResults();

        // Get subscriptions with GCash payment details
        $subscriptions = $this->userSubscriptionModel
            ->select('user_subscriptions.*, users.first_name, users.last_name, users.email, 
                     subscription_plans.name as plan_name, subscription_plans.price as plan_price,
                     CONCAT(users.first_name, " ", users.last_name) as member_name,
                     users.email as member_email,
                     DATE_ADD(user_subscriptions.end_date, INTERVAL 1 MONTH) as next_payment_date')
            ->join('users', 'users.id = user_subscriptions.user_id')
            ->join('subscription_plans', 'subscription_plans.id = user_subscriptions.subscription_plan_id')
            ->orderBy('user_subscriptions.created_at', 'DESC')
            ->paginate(20);
        
        $pager = $this->userSubscriptionModel->pager;

        // Get available plans for filtering
        $availablePlans = $this->subscriptionPlanModel->select('id, name')->findAll();

        $data = [
            'title' => 'Manage Subscriptions - John\'s Gym',
            'showNavbar' => true,
            'showFooter' => true,
            'subscriptions' => $subscriptions,
            'stats' => $stats,
            'available_plans' => $availablePlans,
            'pager' => $pager,
            'pending_count' => $pendingPaymentsCount
        ];

        return view('admin/subscriptions', $data);
    }

    public function payments()
    {
        $payments = $this->paymentModel->select('payments.*, users.first_name, users.last_name, subscription_plans.name as plan_name')
                                     ->join('user_subscriptions', 'user_subscriptions.id = payments.user_subscription_id')
                                     ->join('users', 'users.id = user_subscriptions.user_id')
                                     ->join('subscription_plans', 'subscription_plans.id = user_subscriptions.subscription_plan_id')
                                     ->orderBy('payments.created_at', 'DESC')
                                     ->paginate(20);
        
        $pager = $this->paymentModel->pager;

        $data = [
            'title' => 'Manage Payments - John\'s Gym',
            'showNavbar' => true,
            'showFooter' => true,
            'payments' => $payments,
            'pager' => $pager
        ];

        return view('admin/payments', $data);
    }

    public function updateSubscriptionStatus($subscriptionId)
    {
        $status = $this->request->getPost('status');
        $validStatuses = ['active', 'expired', 'cancelled', 'pending'];
        
        if (!in_array($status, $validStatuses)) {
            return redirect()->back()->with('error', 'Invalid status selected.');
        }

        if ($this->userSubscriptionModel->update($subscriptionId, ['status' => $status])) {
            return redirect()->back()->with('message', 'Subscription status updated successfully!');
        }

        return redirect()->back()->with('error', 'Failed to update subscription status.');
    }

    public function updatePaymentStatus($paymentId)
    {
        $status = $this->request->getPost('status');
        $validStatuses = ['completed', 'pending', 'failed', 'refunded'];
        
        if (!in_array($status, $validStatuses)) {
            return redirect()->back()->with('error', 'Invalid status selected.');
        }

        $updateData = ['status' => $status];
        
        // If completing a payment, add transaction ID
        if ($status === 'completed' && empty($this->paymentModel->find($paymentId)['transaction_id'])) {
            $updateData['transaction_id'] = 'TXN_' . time() . '_' . $paymentId;
        }

        if ($this->paymentModel->update($paymentId, $updateData)) {
            return redirect()->back()->with('message', 'Payment status updated successfully!');
        }

        return redirect()->back()->with('error', 'Failed to update payment status.');
    }

    public function reports()
    {
        // Get monthly revenue for current year
        $monthlyRevenue = $this->paymentModel->getMonthlyRevenue();
        
        // Get subscription statistics
        $subscriptionStats = $this->userSubscriptionModel->select('subscription_plans.name, COUNT(*) as count, SUM(subscription_plans.price) as total_revenue')
                                                        ->join('subscription_plans', 'subscription_plans.id = user_subscriptions.subscription_plan_id')
                                                        ->where('user_subscriptions.status', 'active')
                                                        ->groupBy('subscription_plans.id')
                                                        ->findAll();

        // Get basic metrics for the dashboard
        $totalRevenue = $this->paymentModel->getTotalRevenue();
        $totalMembers = $this->userModel->where('role_id', 2)->countAllResults();
        $activeSubscriptions = $this->userSubscriptionModel->where('status', 'active')->countAllResults();
        
        $data = [
            'title' => 'Reports - John\'s Gym',
            'showNavbar' => true,
            'showFooter' => true,
            'monthlyRevenue' => $monthlyRevenue,
            'subscriptionStats' => $subscriptionStats,
            'metrics' => [
                'total_revenue' => $totalRevenue,
                'new_members' => $totalMembers,
                'active_subscriptions' => $activeSubscriptions,
                'avg_revenue_per_member' => $totalMembers > 0 ? $totalRevenue / $totalMembers : 0,
                'revenue_growth' => 0,
                'member_growth' => 0,
                'retention_rate' => 85.5,
                'arpu_growth' => 0
            ],
            'revenue_chart_labels' => array_column($monthlyRevenue, 'month'),
            'revenue_chart_data' => array_column($monthlyRevenue, 'revenue'),
            'member_chart_labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            'member_chart_data' => [12, 19, 30, 50, 20, 30],
            'payment_status_data' => [85, 10, 5]
        ];

        return view('admin/reports', $data);
    }

    public function createUser()
    {
        $data = [
            'title' => 'Create User - John\'s Gym',
            'showNavbar' => true,
            'showFooter' => true
        ];

        return view('admin/users_create', $data);
    }

    public function storeUser()
    {
        $validation = \Config\Services::validation();
        
        $rules = [
            'first_name' => 'required|min_length[2]',
            'last_name' => 'required|min_length[2]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[8]',
            'role_id' => 'required|integer'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $userData = [
            'first_name' => $this->request->getPost('first_name'),
            'last_name' => $this->request->getPost('last_name'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role_id' => $this->request->getPost('role_id'),
            'created_at' => date('Y-m-d H:i:s')
        ];

        if ($this->userModel->insert($userData)) {
            return redirect()->to('/admin/users')->with('message', 'User created successfully!');
        }

        return redirect()->back()->with('error', 'Failed to create user.');
    }

    public function editUser($userId)
    {
        $user = $this->userModel->find($userId);
        
        if (!$user) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('User not found');
        }

        $data = [
            'title' => 'Edit User - John\'s Gym',
            'showNavbar' => true,
            'showFooter' => true,
            'user' => $user
        ];

        return view('admin/users_edit', $data);
    }

    public function updateUser($userId)
    {
        $user = $this->userModel->find($userId);
        
        if (!$user) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('User not found');
        }

        $validation = \Config\Services::validation();
        
        $rules = [
            'first_name' => 'required|min_length[2]',
            'last_name' => 'required|min_length[2]',
            'email' => "required|valid_email|is_unique[users.email,id,{$userId}]",
            'role_id' => 'required|integer'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $userData = [
            'first_name' => $this->request->getPost('first_name'),
            'last_name' => $this->request->getPost('last_name'),
            'email' => $this->request->getPost('email'),
            'role_id' => $this->request->getPost('role_id'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        // Update password if provided
        if ($this->request->getPost('password')) {
            $userData['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        if ($this->userModel->update($userId, $userData)) {
            return redirect()->to('/admin/users')->with('message', 'User updated successfully!');
        }

        return redirect()->back()->with('error', 'Failed to update user.');
    }

    public function deleteUser($userId)
    {
        $user = $this->userModel->find($userId);
        
        if (!$user) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('User not found');
        }

        // Don't allow deletion of admin users
        if ($user['role_id'] == 1) {
            return redirect()->back()->with('error', 'Cannot delete admin users.');
        }

        if ($this->userModel->delete($userId)) {
            return redirect()->to('/admin/users')->with('message', 'User deleted successfully!');
        }

        return redirect()->back()->with('error', 'Failed to delete user.');
    }

    public function viewUser($userId)
    {
        $user = $this->userModel->select('users.*, roles.name as role_name')
                               ->join('roles', 'roles.id = users.role_id')
                               ->where('users.id', $userId)
                               ->first();
        
        if (!$user) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('User not found');
        }

        // Get user's subscriptions
        $subscriptions = $this->userSubscriptionModel->select('user_subscriptions.*, subscription_plans.name as plan_name, subscription_plans.price')
                                                    ->join('subscription_plans', 'subscription_plans.id = user_subscriptions.subscription_plan_id')
                                                    ->where('user_subscriptions.user_id', $userId)
                                                    ->orderBy('user_subscriptions.created_at', 'DESC')
                                                    ->findAll();

        $data = [
            'title' => 'View User - John\'s Gym',
            'showNavbar' => true,
            'showFooter' => true,
            'user' => $user,
            'subscriptions' => $subscriptions
        ];

        return view('admin/users_view', $data);
    }

    public function revenueReport()
    {
        // Get detailed revenue data
        $monthlyRevenue = $this->paymentModel->getMonthlyRevenue();
        $dailyRevenue = $this->paymentModel->getDailyRevenue(30); // Last 30 days
        $revenueByPlan = $this->paymentModel->getRevenueByPlan();

        $data = [
            'title' => 'Revenue Report - John\'s Gym',
            'showNavbar' => true,
            'showFooter' => true,
            'monthlyRevenue' => $monthlyRevenue,
            'dailyRevenue' => $dailyRevenue,
            'revenueByPlan' => $revenueByPlan
        ];

        return view('admin/reports_revenue', $data);
    }

    public function membersReport()
    {
        // Get member statistics
        $memberStats = $this->userModel->getMemberStatistics();
        $subscriptionTrends = $this->userSubscriptionModel->getSubscriptionTrends();
        $memberGrowth = $this->userModel->getMemberGrowth();

        $data = [
            'title' => 'Members Report - John\'s Gym',
            'showNavbar' => true,
            'showFooter' => true,
            'memberStats' => $memberStats,
            'subscriptionTrends' => $subscriptionTrends,
            'memberGrowth' => $memberGrowth
        ];

        return view('admin/reports_members', $data);
    }

    public function exportReport()
    {
        $type = $this->request->getGet('type') ?? 'revenue';
        $format = $this->request->getGet('format') ?? 'csv';

        switch ($type) {
            case 'revenue':
                return $this->exportRevenueReport($format);
            case 'members':
                return $this->exportMembersReport($format);
            default:
                throw new \CodeIgniter\Exceptions\PageNotFoundException('Report type not found');
        }
    }

    private function exportRevenueReport($format)
    {
        $data = $this->paymentModel->getRevenueReportData();
        
        switch ($format) {
            case 'csv':
                return $this->exportToCsv($data, 'revenue_report', ['Date', 'Amount', 'Plan', 'Customer']);
            case 'pdf':
                return $this->exportToPdf($data, 'Revenue Report', ['Date', 'Amount', 'Plan', 'Customer']);
            case 'excel':
                return $this->exportToExcel($data, 'revenue_report', ['Date', 'Amount', 'Plan', 'Customer']);
            default:
                throw new \CodeIgniter\Exceptions\PageNotFoundException('Export format not supported');
        }
    }

    private function exportMembersReport($format)
    {
        $data = $this->userModel->getMembersReportData();
        
        switch ($format) {
            case 'csv':
                return $this->exportToCsv($data, 'members_report', ['Name', 'Email', 'Join Date', 'Status', 'Role']);
            case 'pdf':
                return $this->exportToPdf($data, 'Members Report', ['Name', 'Email', 'Join Date', 'Status', 'Role']);
            case 'excel':
                return $this->exportToExcel($data, 'members_report', ['Name', 'Email', 'Join Date', 'Status', 'Role']);
            default:
                throw new \CodeIgniter\Exceptions\PageNotFoundException('Export format not supported');
        }
    }

    private function exportToCsv($data, $filename, $headers)
    {
        $filename = $filename . '_' . date('Y-m-d') . '.csv';
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, $headers);
        
        foreach ($data as $row) {
            fputcsv($output, array_values($row));
        }
        
        fclose($output);
        exit();
    }

    private function exportToPdf($data, $title, $headers)
    {
        // For now, return CSV format with PDF extension as placeholder
        // In production, you would use a PDF library like TCPDF or DOMPDF
        $filename = strtolower(str_replace(' ', '_', $title)) . '_' . date('Y-m-d') . '.txt';
        
        header('Content-Type: text/plain');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        echo $title . "\n";
        echo str_repeat('=', strlen($title)) . "\n\n";
        echo implode("\t", $headers) . "\n";
        echo str_repeat('-', count($headers) * 15) . "\n";
        
        foreach ($data as $row) {
            echo implode("\t", array_values($row)) . "\n";
        }
        
        exit();
    }

    private function exportToExcel($data, $filename, $headers)
    {
        // For now, return CSV format as Excel can open CSV files
        // In production, you would use a library like PhpSpreadsheet
        return $this->exportToCsv($data, $filename, $headers);
    }

    // GCash Payment Verification Methods

    public function pendingPayments()
    {
        $pendingSubscriptions = $this->userSubscriptionModel
            ->select('user_subscriptions.*, users.first_name, users.last_name, users.email, 
                     subscription_plans.name as plan_name, subscription_plans.price as plan_price')
            ->join('users', 'users.id = user_subscriptions.user_id')
            ->join('subscription_plans', 'subscription_plans.id = user_subscriptions.subscription_plan_id')
            ->where('user_subscriptions.payment_method', 'gcash')
            ->where('user_subscriptions.status', 'pending')
            ->orderBy('user_subscriptions.created_at', 'DESC')
            ->findAll();

        $data = [
            'title' => 'Pending GCash Payments - John\'s Gym Admin',
            'showNavbar' => true,
            'showFooter' => true,
            'pending_payments' => $pendingSubscriptions
        ];

        return view('admin/pending_payments', $data);
    }

    public function verifyPayment($subscriptionId)
    {
        $subscription = $this->userSubscriptionModel->find($subscriptionId);
        
        if (!$subscription || $subscription['payment_method'] !== 'gcash') {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid subscription']);
        }

        try {
            $db = \Config\Database::connect();
            $db->transStart();

            // Update subscription status
            $this->userSubscriptionModel->update($subscriptionId, [
                'status' => 'active',
                'payment_status' => 'paid',
                'payment_verified' => true,
                'verified_by' => $this->session->get('user_id'),
                'verified_at' => date('Y-m-d H:i:s')
            ]);

            // Update payment record
            $payment = $this->paymentModel->where('user_subscription_id', $subscriptionId)->first();
            if ($payment) {
                $this->paymentModel->update($payment['id'], [
                    'status' => 'completed'
                ]);
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \Exception('Transaction failed');
            }

            return $this->response->setJSON(['success' => true, 'message' => 'Payment verified successfully']);

        } catch (\Exception $e) {
            log_message('error', 'Payment verification failed: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to verify payment']);
        }
    }

    public function rejectPayment($subscriptionId)
    {
        $subscription = $this->userSubscriptionModel->find($subscriptionId);
        
        if (!$subscription || $subscription['payment_method'] !== 'gcash') {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid subscription']);
        }

        try {
            $db = \Config\Database::connect();
            $db->transStart();

            // Update subscription status
            $this->userSubscriptionModel->update($subscriptionId, [
                'status' => 'rejected',
                'payment_status' => 'failed',
                'verified_by' => $this->session->get('user_id'),
                'verified_at' => date('Y-m-d H:i:s')
            ]);

            // Update payment record
            $payment = $this->paymentModel->where('user_subscription_id', $subscriptionId)->first();
            if ($payment) {
                $this->paymentModel->update($payment['id'], [
                    'status' => 'failed'
                ]);
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \Exception('Transaction failed');
            }

            return $this->response->setJSON(['success' => true, 'message' => 'Payment rejected successfully']);

        } catch (\Exception $e) {
            log_message('error', 'Payment rejection failed: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to reject payment']);
        }
    }

    public function viewSubscription($subscriptionId)
    {
        $subscription = $this->userSubscriptionModel->select('user_subscriptions.*, 
                                                              subscription_plans.name as plan_name,
                                                              subscription_plans.price,
                                                              subscription_plans.duration_months,
                                                              users.first_name,
                                                              users.last_name,
                                                              users.email')
                                                    ->join('subscription_plans', 'subscription_plans.id = user_subscriptions.subscription_plan_id')
                                                    ->join('users', 'users.id = user_subscriptions.user_id')
                                                    ->find($subscriptionId);
        
        if (!$subscription) {
            return redirect()->to('/admin/subscriptions')->with('error', 'Subscription not found');
        }

        $payments = $this->paymentModel->where('user_subscription_id', $subscriptionId)->findAll();

        $data = [
            'title' => 'View Subscription - Admin',
            'showNavbar' => true,
            'subscription' => $subscription,
            'payments' => $payments
        ];

        return view('admin/view_subscription', $data);
    }

    public function editSubscription($subscriptionId)
    {
        $subscription = $this->userSubscriptionModel->select('user_subscriptions.*, 
                                                              subscription_plans.name as plan_name,
                                                              users.first_name,
                                                              users.last_name,
                                                              users.email')
                                                    ->join('subscription_plans', 'subscription_plans.id = user_subscriptions.subscription_plan_id')
                                                    ->join('users', 'users.id = user_subscriptions.user_id')
                                                    ->find($subscriptionId);
        
        if (!$subscription) {
            return redirect()->to('/admin/subscriptions')->with('error', 'Subscription not found');
        }

        $plans = $this->subscriptionPlanModel->findAll();

        $data = [
            'title' => 'Edit Subscription - Admin',
            'showNavbar' => true,
            'subscription' => $subscription,
            'plans' => $plans
        ];

        return view('admin/edit_subscription', $data);
    }



    public function viewPaymentProof($subscriptionId)
    {
        $subscription = $this->userSubscriptionModel->find($subscriptionId);
        
        if (!$subscription || !$subscription['payment_proof']) {
            return redirect()->back()->with('error', 'Payment proof not found');
        }

        $filePath = WRITEPATH . 'uploads/payment_proofs/' . $subscription['payment_proof'];
        
        if (!file_exists($filePath)) {
            return redirect()->back()->with('error', 'Payment proof file not found');
        }

        $mimeType = mime_content_type($filePath);
        
        return $this->response->setHeader('Content-Type', $mimeType)
                            ->setBody(file_get_contents($filePath));
    }
}
