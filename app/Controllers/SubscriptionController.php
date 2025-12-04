<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SubscriptionPlanModel;
use App\Models\UserSubscriptionModel;
use App\Models\PaymentModel;
use CodeIgniter\HTTP\ResponseInterface;

class SubscriptionController extends BaseController
{
    protected $subscriptionPlanModel;
    protected $userSubscriptionModel;
    protected $paymentModel;
    protected $session;

    public function __construct()
    {
        $this->subscriptionPlanModel = new SubscriptionPlanModel();
        $this->userSubscriptionModel = new UserSubscriptionModel();
        $this->paymentModel = new PaymentModel();
        $this->session = \Config\Services::session();
    }

    public function plans()
    {
        $plans = $this->subscriptionPlanModel->getActivePlans();
        
        $data = [
            'title' => 'Subscription Plans - John\'s Gym',
            'showNavbar' => true,
            'showFooter' => true,
            'plans' => $plans
        ];

        return view('subscriptions/plans', $data);
    }

    public function subscribe($planId)
    {
        // Check if user already has an active subscription
        $userId = $this->session->get('user_id');
        $activeSubscription = $this->userSubscriptionModel->getActiveSubscription($userId);
        
        if ($activeSubscription) {
            return redirect()->to('/subscriptions/plans')
                           ->with('error', 'You already have an active subscription. Please wait for it to expire or contact admin.');
        }

        $plan = $this->subscriptionPlanModel->find($planId);
        
        if (!$plan || !$plan['is_active']) {
            return redirect()->to('/subscriptions/plans')
                           ->with('error', 'Selected plan is not available.');
        }

        $data = [
            'title' => 'Subscribe - ' . $plan['name'] . ' - John\'s Gym',
            'showNavbar' => true,
            'showFooter' => true,
            'plan' => $plan
        ];

        return view('subscriptions/subscribe', $data);
    }

    public function processSubscription()
    {
        try {
            $userId = $this->session->get('user_id');
            $planId = $this->request->getPost('plan_id');
            $paymentMethod = $this->request->getPost('payment_method');

            // Debug log
            log_message('info', 'Processing subscription for user: ' . $userId . ', plan: ' . $planId . ', payment: ' . $paymentMethod);

            // Validate inputs
            $validation = \Config\Services::validation();
            
            $rules = [
                'plan_id' => 'required|integer',
                'payment_method' => 'required|in_list[gcash,card]',
                'terms_accepted' => 'required'
            ];

            // Add GCash specific validation
            if ($paymentMethod === 'gcash') {
                $rules['reference_number'] = 'required|min_length[10]';
                $rules['sender_number'] = 'required|min_length[11]';
                $rules['payment_proof'] = 'uploaded[payment_proof]|is_image[payment_proof]|max_size[payment_proof,5120]';
            }

            if (!$this->validate($rules)) {
                $errors = $this->validator->getErrors();
                log_message('error', 'Validation failed: ' . json_encode($errors));
                return redirect()->back()->withInput()->with('errors', $errors);
            }
        } catch (\Exception $e) {
            log_message('error', 'Exception in processSubscription: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while processing your subscription. Please try again.');
        }

        $plan = $this->subscriptionPlanModel->find($planId);
        if (!$plan || !$plan['is_active']) {
            return redirect()->to('/subscriptions/plans')
                           ->with('error', 'Selected plan is not available.');
        }

        // Check for existing active subscription
        $activeSubscription = $this->userSubscriptionModel->getActiveSubscription($userId);
        if ($activeSubscription) {
            return redirect()->to('/subscriptions/plans')
                           ->with('error', 'You already have an active subscription.');
        }

        // Create subscription record
        $startDate = date('Y-m-d');
        $endDate = date('Y-m-d', strtotime('+' . $plan['duration_months'] . ' months'));
        
        $subscriptionData = [
            'user_id' => $userId,
            'subscription_plan_id' => $planId,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => $paymentMethod === 'gcash' ? 'pending' : 'active',
            'payment_status' => $paymentMethod === 'gcash' ? 'pending' : 'paid',
            'auto_renew' => $this->request->getPost('auto_renew') ? true : false,
            'payment_method' => $paymentMethod
        ];

        // Handle GCash payment data
        if ($paymentMethod === 'gcash') {
            $subscriptionData['reference_number'] = $this->request->getPost('reference_number');
            $subscriptionData['sender_number'] = $this->request->getPost('sender_number');
            
            // Handle file upload
            $paymentProof = $this->request->getFile('payment_proof');
            if ($paymentProof->isValid() && !$paymentProof->hasMoved()) {
                $fileName = $paymentProof->getRandomName();
                $paymentProof->move(WRITEPATH . 'uploads/payment_proofs', $fileName);
                $subscriptionData['payment_proof'] = $fileName;
            }
        }

        try {
            $subscriptionId = $this->userSubscriptionModel->insert($subscriptionData);
            
            if ($subscriptionId) {
                log_message('info', 'Subscription created with ID: ' . $subscriptionId);
                
                // Create payment record
                $paymentData = [
                    'user_subscription_id' => $subscriptionId,
                    'amount' => $plan['price'],
                    'payment_method' => $paymentMethod,
                    'payment_date' => date('Y-m-d H:i:s'),
                    'status' => $paymentMethod === 'gcash' ? 'pending' : 'completed',
                    'notes' => 'Initial subscription payment for ' . $plan['name']
                ];

                if ($paymentMethod === 'gcash') {
                    $paymentData['reference_number'] = $this->request->getPost('reference_number');
                }

                $paymentId = $this->paymentModel->insert($paymentData);

                if ($paymentId) {
                    log_message('info', 'Payment record created with ID: ' . $paymentId);
                    
                    if ($paymentMethod === 'gcash') {
                        // GCash payments need admin verification
                        $this->sendAdminNotification($subscriptionId, $userId);
                        $message = 'Subscription created successfully! Your GCash payment is being verified. You will receive confirmation once approved.';
                    } else {
                        // Simulate card payment processing
                        $this->simulatePaymentProcessing($subscriptionId, $paymentId);
                        $message = 'Subscription activated successfully! Welcome to ' . $plan['name'] . ' plan.';
                    }
                    
                    return redirect()->to('/user/subscriptions')
                                   ->with('message', $message);
                } else {
                    log_message('error', 'Failed to create payment record. Errors: ' . json_encode($this->paymentModel->errors()));
                    
                    // Rollback subscription if payment fails
                    $this->userSubscriptionModel->delete($subscriptionId);
                    return redirect()->back()->withInput()->with('error', 'Failed to create payment record. Please try again.');
                }
            } else {
                $modelErrors = $this->userSubscriptionModel->errors();
                log_message('error', 'Failed to create subscription record. Errors: ' . json_encode($modelErrors));
                
                // Return validation errors if available
                if (!empty($modelErrors)) {
                    return redirect()->back()->withInput()->with('errors', $modelErrors);
                }
                return redirect()->back()->withInput()->with('error', 'Failed to create subscription. Please try again.');
            }
        } catch (\Exception $e) {
            log_message('error', 'Exception in subscription creation: ' . $e->getMessage() . ' | Trace: ' . $e->getTraceAsString());
            return redirect()->back()->withInput()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function cancel($subscriptionId)
    {
        $userId = $this->session->get('user_id');
        
        // Verify subscription belongs to user
        $subscription = $this->userSubscriptionModel->where('id', $subscriptionId)
                                                    ->where('user_id', $userId)
                                                    ->first();
        
        if (!$subscription) {
            return redirect()->to('/user/subscriptions')
                           ->with('error', 'Subscription not found.');
        }

        if ($subscription['status'] !== 'active') {
            return redirect()->to('/user/subscriptions')
                           ->with('error', 'Can only cancel active subscriptions.');
        }

        // Update subscription status
        $updateData = [
            'status' => 'cancelled',
            'auto_renew' => false
        ];

        if ($this->userSubscriptionModel->update($subscriptionId, $updateData)) {
            return redirect()->to('/user/subscriptions')
                           ->with('message', 'Subscription cancelled successfully.');
        }

        return redirect()->to('/user/subscriptions')
                       ->with('error', 'Failed to cancel subscription. Please try again.');
    }

    private function simulatePaymentProcessing($subscriptionId, $paymentId)
    {
        // Simulate payment processing delay
        // In real application, this would be handled by payment gateway webhook
        
        // Update payment status
        $this->paymentModel->update($paymentId, [
            'status' => 'completed',
            'transaction_id' => 'TXN_' . time() . '_' . $paymentId
        ]);

        // Update subscription status
        $this->userSubscriptionModel->update($subscriptionId, [
            'status' => 'active',
            'payment_status' => 'paid'
        ]);
    }

    private function sendAdminNotification($subscriptionId, $userId)
    {
        // Log notification for admin - in production you'd send email/SMS
        log_message('info', "New GCash payment pending verification - Subscription ID: {$subscriptionId}, User ID: {$userId}");
        
        // You could also create a notifications table and insert a record here
        // Or send email to admin using CodeIgniter's Email library
    }

    public function process()
    {
        return $this->processSubscription();
    }
}
