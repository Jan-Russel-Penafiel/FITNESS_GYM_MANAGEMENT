<?php

namespace App\Models;

use CodeIgniter\Model;

class UserSubscriptionModel extends Model
{
    protected $table            = 'user_subscriptions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'user_id', 'subscription_plan_id', 'start_date', 'end_date', 
        'status', 'payment_status', 'auto_renew', 'payment_method',
        'reference_number', 'sender_number', 'payment_proof', 
        'payment_verified', 'verified_by', 'verified_at'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [
        'id'                   => 'integer',
        'user_id'              => 'integer',
        'subscription_plan_id' => 'integer',
        'auto_renew'           => 'boolean'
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
        'user_id'              => 'required|integer',
        'subscription_plan_id' => 'required|integer',
        'start_date'           => 'required|valid_date',
        'end_date'             => 'required|valid_date',
        'status'               => 'required|in_list[active,expired,cancelled,pending]',
        'payment_status'       => 'required|in_list[paid,pending,failed,refunded]',
        'payment_method'       => 'permit_empty|in_list[card,gcash]',
        'reference_number'     => 'permit_empty|max_length[50]',
        'sender_number'        => 'permit_empty|max_length[20]',
        'payment_proof'        => 'permit_empty|max_length[255]'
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

    public function getUserSubscriptions($userId)
    {
        return $this->select('user_subscriptions.*, subscription_plans.name as plan_name, 
                             subscription_plans.price, subscription_plans.duration_months')
                    ->join('subscription_plans', 'subscription_plans.id = user_subscriptions.subscription_plan_id')
                    ->where('user_subscriptions.user_id', $userId)
                    ->orderBy('user_subscriptions.created_at', 'DESC')
                    ->findAll();
    }

    public function getActiveSubscription($userId)
    {
        return $this->select('user_subscriptions.*, subscription_plans.name as plan_name, 
                             subscription_plans.features, subscription_plans.price')
                    ->join('subscription_plans', 'subscription_plans.id = user_subscriptions.subscription_plan_id')
                    ->where('user_subscriptions.user_id', $userId)
                    ->where('user_subscriptions.status', 'active')
                    ->where('user_subscriptions.end_date >=', date('Y-m-d'))
                    ->first();
    }

    public function getExpiringSubscriptions($days = 7)
    {
        return $this->select('user_subscriptions.*, users.first_name, users.last_name, 
                             users.email, subscription_plans.name as plan_name')
                    ->join('users', 'users.id = user_subscriptions.user_id')
                    ->join('subscription_plans', 'subscription_plans.id = user_subscriptions.subscription_plan_id')
                    ->where('user_subscriptions.status', 'active')
                    ->where('user_subscriptions.end_date <=', date('Y-m-d', strtotime("+{$days} days")))
                    ->where('user_subscriptions.end_date >=', date('Y-m-d'))
                    ->findAll();
    }

    public function getSubscriptionTrends()
    {
        return $this->select('DATE_FORMAT(created_at, "%Y-%m") as month, 
                             subscription_plans.name as plan_name,
                             COUNT(*) as subscriptions')
                    ->join('subscription_plans', 'subscription_plans.id = user_subscriptions.subscription_plan_id')
                    ->where('created_at >=', date('Y-01-01'))
                    ->groupBy('DATE_FORMAT(created_at, "%Y-%m"), subscription_plans.id')
                    ->orderBy('month')
                    ->findAll();
    }
}
