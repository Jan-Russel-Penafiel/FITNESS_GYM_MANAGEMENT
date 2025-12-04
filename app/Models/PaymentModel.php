<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table            = 'payments';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'user_subscription_id', 'amount', 'payment_method', 'transaction_id',
        'payment_date', 'status', 'notes', 'reference_number'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [
        'id'                   => 'integer',
        'user_subscription_id' => 'integer',
        'amount'               => 'float'
    ];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules = [
        'user_subscription_id' => 'required|integer',
        'amount'               => 'required|decimal|greater_than[0]',
        'payment_method'       => 'required|in_list[cash,card,gcash,bank_transfer,online]',
        'payment_date'         => 'required|valid_date',
        'status'               => 'required|in_list[completed,pending,failed,refunded]'
    ];
    
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    public function getUserPayments($userId)
    {
        return $this->select('payments.*, subscription_plans.name as plan_name,
                             users.first_name, users.last_name')
                    ->join('user_subscriptions', 'user_subscriptions.id = payments.user_subscription_id')
                    ->join('subscription_plans', 'subscription_plans.id = user_subscriptions.subscription_plan_id')
                    ->join('users', 'users.id = user_subscriptions.user_id')
                    ->where('users.id', $userId)
                    ->orderBy('payments.payment_date', 'DESC')
                    ->findAll();
    }

    public function getTotalRevenue($startDate = null, $endDate = null)
    {
        $builder = $this->builder();
        $builder->selectSum('amount', 'total_revenue');
        $builder->where('status', 'completed');
        
        if ($startDate) {
            $builder->where('payment_date >=', $startDate);
        }
        if ($endDate) {
            $builder->where('payment_date <=', $endDate);
        }
        
        $result = $builder->get()->getRowArray();
        return $result['total_revenue'] ?? 0;
    }

    public function getMonthlyRevenue($year = null)
    {
        if (!$year) {
            $year = date('Y');
        }
        
        return $this->select('MONTH(payment_date) as month, SUM(amount) as revenue')
                    ->where('status', 'completed')
                    ->where('YEAR(payment_date)', $year)
                    ->groupBy('MONTH(payment_date)')
                    ->orderBy('month')
                    ->findAll();
    }

    public function getDailyRevenue($days = 30)
    {
        return $this->select('DATE(payment_date) as date, SUM(amount) as revenue')
                    ->where('status', 'completed')
                    ->where('payment_date >=', date('Y-m-d', strtotime("-{$days} days")))
                    ->groupBy('DATE(payment_date)')
                    ->orderBy('date')
                    ->findAll();
    }

    public function getRevenueByPlan()
    {
        return $this->select('subscription_plans.name as plan_name, SUM(payments.amount) as total_revenue, COUNT(payments.id) as total_payments')
                    ->join('user_subscriptions', 'user_subscriptions.id = payments.user_subscription_id')
                    ->join('subscription_plans', 'subscription_plans.id = user_subscriptions.subscription_plan_id')
                    ->where('payments.status', 'completed')
                    ->groupBy('subscription_plans.id')
                    ->orderBy('total_revenue', 'DESC')
                    ->findAll();
    }

    public function getRevenueReportData()
    {
        return $this->select('payments.payment_date as date, payments.amount, subscription_plans.name as plan, 
                             CONCAT(users.first_name, " ", users.last_name) as customer')
                    ->join('user_subscriptions', 'user_subscriptions.id = payments.user_subscription_id')
                    ->join('subscription_plans', 'subscription_plans.id = user_subscriptions.subscription_plan_id')
                    ->join('users', 'users.id = user_subscriptions.user_id')
                    ->where('payments.status', 'completed')
                    ->orderBy('payments.payment_date', 'DESC')
                    ->findAll();
    }
}
