<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\UserSubscriptionModel;
use App\Models\PaymentModel;
use App\Models\MembershipModel;
use CodeIgniter\HTTP\ResponseInterface;

class UserController extends BaseController
{
    protected $userModel;
    protected $userSubscriptionModel;
    protected $paymentModel;
    protected $membershipModel;
    protected $session;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->userSubscriptionModel = new UserSubscriptionModel();
        $this->paymentModel = new PaymentModel();
        $this->membershipModel = new MembershipModel();
        $this->session = \Config\Services::session();
    }

    public function dashboard()
    {
        $userId = $this->session->get('user_id');
        
        // Get user's active subscription
        $activeSubscription = $this->userSubscriptionModel->getActiveSubscription($userId);
        
        // Get user's membership info
        $membership = $this->membershipModel->getMembershipByUser($userId);
        
        // Get recent payments
        $recentPayments = $this->paymentModel->getUserPayments($userId);
        
        // Get subscription history
        $subscriptionHistory = $this->userSubscriptionModel->getUserSubscriptions($userId);
        
        $data = [
            'title' => 'Dashboard - John\'s Gym',
            'showNavbar' => true,
            'showFooter' => true,
            'activeSubscription' => $activeSubscription,
            'membership' => $membership,
            'recentPayments' => array_slice($recentPayments, 0, 5), // Last 5 payments
            'subscriptionHistory' => array_slice($subscriptionHistory, 0, 3) // Last 3 subscriptions
        ];

        return view('user/dashboard', $data);
    }

    public function profile()
    {
        $userId = $this->session->get('user_id');
        $user = $this->userModel->getUserWithRole($userId);
        $membership = $this->membershipModel->getMembershipByUser($userId);

        $data = [
            'title' => 'Profile - John\'s Gym',
            'showNavbar' => true,
            'showFooter' => true,
            'user' => $user,
            'membership' => $membership,
            'validation' => \Config\Services::validation()
        ];

        return view('user/profile', $data);
    }

    public function updateProfile()
    {
        $userId = $this->session->get('user_id');
        
        $rules = [
            'first_name' => 'required|alpha_space|max_length[100]',
            'last_name' => 'required|alpha_space|max_length[100]',
            'email' => "required|valid_email|is_unique[users.email,id,{$userId}]",
            'phone' => 'permit_empty|max_length[20]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Update user data
        $userData = [
            'first_name' => $this->request->getPost('first_name'),
            'last_name' => $this->request->getPost('last_name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address'),
            'date_of_birth' => $this->request->getPost('date_of_birth'),
            'gender' => $this->request->getPost('gender')
        ];

        // Update password if provided
        $newPassword = $this->request->getPost('new_password');
        if (!empty($newPassword)) {
            if (strlen($newPassword) < 6) {
                return redirect()->back()->withInput()->with('error', 'Password must be at least 6 characters long.');
            }
            
            if ($newPassword !== $this->request->getPost('confirm_password')) {
                return redirect()->back()->withInput()->with('error', 'Password confirmation does not match.');
            }
            
            $userData['password'] = $newPassword;
        }

        if ($this->userModel->update($userId, $userData)) {
            // Update membership data
            $membershipData = [
                'emergency_contact_name' => $this->request->getPost('emergency_contact_name'),
                'emergency_contact_phone' => $this->request->getPost('emergency_contact_phone'),
                'medical_conditions' => $this->request->getPost('medical_conditions'),
                'fitness_goals' => $this->request->getPost('fitness_goals')
            ];

            $membership = $this->membershipModel->getMembershipByUser($userId);
            if ($membership) {
                $this->membershipModel->update($membership['id'], $membershipData);
            }

            // Update session data
            $updatedUser = $this->userModel->getUserWithRole($userId);
            $this->session->set([
                'first_name' => $updatedUser['first_name'],
                'last_name' => $updatedUser['last_name'],
                'email' => $updatedUser['email']
            ]);

            return redirect()->to('/user/profile')->with('message', 'Profile updated successfully!');
        }

        return redirect()->back()->withInput()->with('error', 'Failed to update profile. Please try again.');
    }

    public function subscriptions()
    {
        $userId = $this->session->get('user_id');
        
        // Get active subscription with full details
        $activeSubscription = $this->userSubscriptionModel->select('user_subscriptions.*, 
                                                                     subscription_plans.name as plan_name,
                                                                     subscription_plans.price as plan_price,
                                                                     subscription_plans.duration_months as plan_duration,
                                                                     subscription_plans.features as plan_features')
                                                          ->join('subscription_plans', 'subscription_plans.id = user_subscriptions.subscription_plan_id')
                                                          ->where('user_subscriptions.user_id', $userId)
                                                          ->where('user_subscriptions.status', 'active')
                                                          ->where('user_subscriptions.end_date >=', date('Y-m-d'))
                                                          ->first();
        
        // Calculate next payment date if active subscription exists
        if ($activeSubscription) {
            $activeSubscription['next_payment_date'] = date('Y-m-d', strtotime($activeSubscription['end_date']));
        }
        
        // Get subscription history (all past and current subscriptions)
        $subscriptionHistory = $this->userSubscriptionModel->select('user_subscriptions.*, 
                                                                      subscription_plans.name as plan_name')
                                                            ->join('subscription_plans', 'subscription_plans.id = user_subscriptions.subscription_plan_id')
                                                            ->where('user_subscriptions.user_id', $userId)
                                                            ->orderBy('user_subscriptions.created_at', 'DESC')
                                                            ->findAll();
        
        $data = [
            'title' => 'My Subscriptions - John\'s Gym',
            'showNavbar' => true,
            'showFooter' => true,
            'subscription' => $activeSubscription,
            'subscription_history' => $subscriptionHistory
        ];

        return view('user/subscriptions', $data);
    }

    public function payments()
    {
        $userId = $this->session->get('user_id');
        
        // Get all user payments
        $payments = $this->paymentModel->getUserPayments($userId);
        
        $data = [
            'title' => 'Payment History - John\'s Gym',
            'showNavbar' => true,
            'showFooter' => true,
            'payments' => $payments
        ];

        return view('user/payments', $data);
    }

    public function downloadReceipt($paymentId)
    {
        $userId = $this->session->get('user_id');
        
        // Get payment details and verify it belongs to the user
        $payment = $this->paymentModel->select('payments.*, 
                                                user_subscriptions.user_id,
                                                subscription_plans.name as plan_name')
                                      ->join('user_subscriptions', 'user_subscriptions.id = payments.user_subscription_id')
                                      ->join('subscription_plans', 'subscription_plans.id = user_subscriptions.subscription_plan_id')
                                      ->where('payments.id', $paymentId)
                                      ->where('user_subscriptions.user_id', $userId)
                                      ->first();
        
        if (!$payment) {
            return redirect()->back()->with('error', 'Payment not found');
        }

        // Generate receipt HTML
        $receiptHtml = $this->generateReceiptHtml($payment);
        
        // Return as downloadable HTML or you can use a PDF library
        return $this->response->setHeader('Content-Type', 'text/html')
                            ->setHeader('Content-Disposition', 'attachment; filename="receipt_' . $paymentId . '.html"')
                            ->setBody($receiptHtml);
    }

    public function getReceiptData($paymentId)
    {
        $userId = $this->session->get('user_id');
        
        // Get payment details and verify it belongs to the user
        $payment = $this->paymentModel->select('payments.*, 
                                                user_subscriptions.user_id,
                                                subscription_plans.name as plan_name')
                                      ->join('user_subscriptions', 'user_subscriptions.id = payments.user_subscription_id')
                                      ->join('subscription_plans', 'subscription_plans.id = user_subscriptions.subscription_plan_id')
                                      ->where('payments.id', $paymentId)
                                      ->where('user_subscriptions.user_id', $userId)
                                      ->first();
        
        if (!$payment) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Payment not found'
            ]);
        }

        // Format payment date
        $payment['payment_date'] = date('M d, Y h:i A', strtotime($payment['payment_date']));

        return $this->response->setJSON([
            'success' => true,
            'payment' => $payment
        ]);
    }

    private function generateReceiptHtml($payment)
    {
        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <title>Payment Receipt</title>
            <style>
                body { font-family: Arial, sans-serif; padding: 20px; }
                .header { text-align: center; margin-bottom: 30px; }
                .details { margin: 20px 0; }
                .row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #eee; }
                .total { font-size: 18px; font-weight: bold; margin-top: 20px; }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>John\'s Gym</h1>
                <h2>Payment Receipt</h2>
            </div>
            <div class="details">
                <div class="row">
                    <span>Receipt #:</span>
                    <span>' . esc($payment['id']) . '</span>
                </div>
                <div class="row">
                    <span>Date:</span>
                    <span>' . date('M d, Y H:i', strtotime($payment['payment_date'])) . '</span>
                </div>
                <div class="row">
                    <span>Plan:</span>
                    <span>' . esc($payment['plan_name'] ?? 'N/A') . '</span>
                </div>
                <div class="row">
                    <span>Payment Method:</span>
                    <span>' . ucfirst(esc($payment['payment_method'])) . '</span>
                </div>
                <div class="row">
                    <span>Transaction ID:</span>
                    <span>' . esc($payment['transaction_id'] ?? 'N/A') . '</span>
                </div>
                <div class="row">
                    <span>Status:</span>
                    <span>' . ucfirst(esc($payment['status'])) . '</span>
                </div>
                <div class="row total">
                    <span>Total Amount:</span>
                    <span>₱' . number_format($payment['amount'], 2) . '</span>
                </div>
            </div>
            <div style="margin-top: 40px; text-align: center; color: #666;">
                <p>Thank you for your payment!</p>
                <p>This is a computer-generated receipt.</p>
            </div>
        </body>
        </html>';
        
        return $html;
    }
}
