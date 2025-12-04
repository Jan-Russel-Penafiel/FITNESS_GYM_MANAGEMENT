<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SubscriptionPlanModel;
use App\Models\UserSubscriptionModel;
use App\Models\PaymentModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\API\ResponseTrait;

class ApiController extends BaseController
{
    use ResponseTrait;
    
    protected $subscriptionPlanModel;
    protected $userSubscriptionModel;
    protected $paymentModel;
    protected $userModel;
    protected $session;

    public function __construct()
    {
        $this->subscriptionPlanModel = new SubscriptionPlanModel();
        $this->userSubscriptionModel = new UserSubscriptionModel();
        $this->paymentModel = new PaymentModel();
        $this->userModel = new UserModel();
        $this->session = \Config\Services::session();
    }

    /**
     * Get all active subscription plans
     */
    public function getPlans()
    {
        try {
            $plans = $this->subscriptionPlanModel->getActivePlans();
            
            return $this->respond([
                'status' => 'success',
                'message' => 'Plans retrieved successfully',
                'data' => $plans
            ]);
        } catch (\Exception $e) {
            return $this->fail('Failed to retrieve plans', 500);
        }
    }

    /**
     * Get specific subscription plan
     */
    public function getPlan($planId)
    {
        try {
            $plan = $this->subscriptionPlanModel->find($planId);
            
            if (!$plan || !$plan['is_active']) {
                return $this->failNotFound('Plan not found');
            }
            
            return $this->respond([
                'status' => 'success',
                'message' => 'Plan retrieved successfully',
                'data' => $plan
            ]);
        } catch (\Exception $e) {
            return $this->fail('Failed to retrieve plan', 500);
        }
    }

    /**
     * Get user's subscriptions (requires authentication)
     */
    public function getUserSubscriptions()
    {
        try {
            $userId = $this->session->get('user_id');
            if (!$userId) {
                return $this->failUnauthorized('Authentication required');
            }
            
            $subscriptions = $this->userSubscriptionModel->getUserSubscriptions($userId);
            
            return $this->respond([
                'status' => 'success',
                'message' => 'Subscriptions retrieved successfully',
                'data' => $subscriptions
            ]);
        } catch (\Exception $e) {
            return $this->fail('Failed to retrieve subscriptions', 500);
        }
    }

    /**
     * Create new subscription (requires authentication)
     */
    public function createSubscription()
    {
        try {
            $userId = $this->session->get('user_id');
            if (!$userId) {
                return $this->failUnauthorized('Authentication required');
            }
            
            $json = $this->request->getJSON();
            
            if (!isset($json->plan_id) || !isset($json->payment_method)) {
                return $this->fail('Missing required fields: plan_id, payment_method');
            }
            
            $plan = $this->subscriptionPlanModel->find($json->plan_id);
            if (!$plan || !$plan['is_active']) {
                return $this->fail('Invalid or inactive plan');
            }
            
            // Check for existing active subscription
            $activeSubscription = $this->userSubscriptionModel->getActiveSubscription($userId);
            if ($activeSubscription) {
                return $this->fail('User already has an active subscription');
            }
            
            // Create subscription
            $startDate = date('Y-m-d');
            $endDate = date('Y-m-d', strtotime('+' . $plan['duration_months'] . ' months'));
            
            $subscriptionData = [
                'user_id' => $userId,
                'subscription_plan_id' => $json->plan_id,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'status' => 'active',
                'payment_status' => 'paid',
                'auto_renew' => $json->auto_renew ?? false
            ];
            
            $subscriptionId = $this->userSubscriptionModel->insert($subscriptionData);
            
            if ($subscriptionId) {
                // Create payment record
                $paymentData = [
                    'user_subscription_id' => $subscriptionId,
                    'amount' => $plan['price'],
                    'payment_method' => $json->payment_method,
                    'payment_date' => date('Y-m-d H:i:s'),
                    'status' => 'completed',
                    'transaction_id' => 'API_TXN_' . time() . '_' . $subscriptionId,
                    'notes' => 'API subscription payment for ' . $plan['name']
                ];
                
                $this->paymentModel->insert($paymentData);
                
                return $this->respondCreated([
                    'status' => 'success',
                    'message' => 'Subscription created successfully',
                    'data' => [
                        'subscription_id' => $subscriptionId,
                        'plan_name' => $plan['name'],
                        'start_date' => $startDate,
                        'end_date' => $endDate
                    ]
                ]);
            }
            
            return $this->fail('Failed to create subscription');
            
        } catch (\Exception $e) {
            return $this->fail('Failed to create subscription: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get user's payments (requires authentication)
     */
    public function getUserPayments()
    {
        try {
            $userId = $this->session->get('user_id');
            if (!$userId) {
                return $this->failUnauthorized('Authentication required');
            }
            
            $payments = $this->paymentModel->getUserPayments($userId);
            
            return $this->respond([
                'status' => 'success',
                'message' => 'Payments retrieved successfully',
                'data' => $payments
            ]);
        } catch (\Exception $e) {
            return $this->fail('Failed to retrieve payments', 500);
        }
    }

    /**
     * Get admin statistics (requires admin privileges)
     */
    public function getStats()
    {
        try {
            $roleId = $this->session->get('role_id');
            if ($roleId != 1) {
                return $this->failForbidden('Admin access required');
            }
            
            $stats = [
                'total_users' => $this->userModel->where('role_id', 2)->countAllResults(),
                'active_subscriptions' => $this->userSubscriptionModel->where('status', 'active')->countAllResults(),
                'total_revenue' => $this->paymentModel->getTotalRevenue(),
                'monthly_revenue' => $this->paymentModel->getTotalRevenue(date('Y-m-01'), date('Y-m-t')),
                'pending_payments' => $this->paymentModel->where('status', 'pending')->countAllResults()
            ];
            
            return $this->respond([
                'status' => 'success',
                'message' => 'Statistics retrieved successfully',
                'data' => $stats
            ]);
        } catch (\Exception $e) {
            return $this->fail('Failed to retrieve statistics', 500);
        }
    }

    /**
     * Get revenue data (requires admin privileges)
     */
    public function getRevenue()
    {
        try {
            $roleId = $this->session->get('role_id');
            if ($roleId != 1) {
                return $this->failForbidden('Admin access required');
            }
            
            $year = $this->request->getGet('year') ?? date('Y');
            $monthlyRevenue = $this->paymentModel->getMonthlyRevenue($year);
            
            return $this->respond([
                'status' => 'success',
                'message' => 'Revenue data retrieved successfully',
                'data' => [
                    'year' => $year,
                    'monthly_revenue' => $monthlyRevenue
                ]
            ]);
        } catch (\Exception $e) {
            return $this->fail('Failed to retrieve revenue data', 500);
        }
    }

    /**
     * Get members list (requires admin privileges)
     */
    public function getMembers()
    {
        try {
            $roleId = $this->session->get('role_id');
            if ($roleId != 1) {
                return $this->failForbidden('Admin access required');
            }
            
            $page = $this->request->getGet('page') ?? 1;
            $limit = $this->request->getGet('limit') ?? 20;
            
            $members = $this->userModel->select('users.id, users.first_name, users.last_name, users.email, users.phone, users.created_at, users.is_active')
                                    ->where('users.role_id', 2)
                                    ->orderBy('users.created_at', 'DESC')
                                    ->paginate($limit, 'default', $page);
            
            return $this->respond([
                'status' => 'success',
                'message' => 'Members retrieved successfully',
                'data' => $members,
                'pagination' => [
                    'current_page' => $page,
                    'per_page' => $limit,
                    'total' => $this->userModel->where('role_id', 2)->countAllResults()
                ]
            ]);
        } catch (\Exception $e) {
            return $this->fail('Failed to retrieve members', 500);
        }
    }

    /**
     * Get all subscriptions (requires admin privileges)
     */
    public function getAllSubscriptions()
    {
        try {
            $roleId = $this->session->get('role_id');
            if ($roleId != 1) {
                return $this->failForbidden('Admin access required');
            }
            
            $page = $this->request->getGet('page') ?? 1;
            $limit = $this->request->getGet('limit') ?? 20;
            $status = $this->request->getGet('status');
            
            $builder = $this->userSubscriptionModel->select('user_subscriptions.*, users.first_name, users.last_name, users.email, subscription_plans.name as plan_name, subscription_plans.price')
                                                  ->join('users', 'users.id = user_subscriptions.user_id')
                                                  ->join('subscription_plans', 'subscription_plans.id = user_subscriptions.subscription_plan_id')
                                                  ->orderBy('user_subscriptions.created_at', 'DESC');
            
            if ($status) {
                $builder->where('user_subscriptions.status', $status);
            }
            
            $subscriptions = $builder->paginate($limit, 'default', $page);
            
            return $this->respond([
                'status' => 'success',
                'message' => 'Subscriptions retrieved successfully',
                'data' => $subscriptions,
                'pagination' => [
                    'current_page' => $page,
                    'per_page' => $limit,
                    'total' => $builder->countAllResults(false)
                ]
            ]);
        } catch (\Exception $e) {
            return $this->fail('Failed to retrieve subscriptions', 500);
        }
    }

    /**
     * Get all payments (requires admin privileges)
     */
    public function getAllPayments()
    {
        try {
            $roleId = $this->session->get('role_id');
            if ($roleId != 1) {
                return $this->failForbidden('Admin access required');
            }
            
            $page = $this->request->getGet('page') ?? 1;
            $limit = $this->request->getGet('limit') ?? 20;
            $status = $this->request->getGet('status');
            
            $builder = $this->paymentModel->select('payments.*, users.first_name, users.last_name, subscription_plans.name as plan_name')
                                        ->join('user_subscriptions', 'user_subscriptions.id = payments.user_subscription_id')
                                        ->join('users', 'users.id = user_subscriptions.user_id')
                                        ->join('subscription_plans', 'subscription_plans.id = user_subscriptions.subscription_plan_id')
                                        ->orderBy('payments.created_at', 'DESC');
            
            if ($status) {
                $builder->where('payments.status', $status);
            }
            
            $payments = $builder->paginate($limit, 'default', $page);
            
            return $this->respond([
                'status' => 'success',
                'message' => 'Payments retrieved successfully',
                'data' => $payments,
                'pagination' => [
                    'current_page' => $page,
                    'per_page' => $limit,
                    'total' => $builder->countAllResults(false)
                ]
            ]);
        } catch (\Exception $e) {
            return $this->fail('Failed to retrieve payments', 500);
        }
    }
}
