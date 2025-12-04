<?php

namespace App\Models;

use CodeIgniter\Model;

class SubscriptionPlanModel extends Model
{
    protected $table            = 'subscription_plans';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'name', 'description', 'duration_months', 'price', 'features', 'is_active', 'status'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [
        'id'              => 'integer',
        'duration_months' => 'integer',
        'price'           => 'float',
        'features'        => 'json',
        'is_active'       => 'boolean'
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
        'name'            => 'required|max_length[100]',
        'duration_months' => 'required|integer|greater_than[0]',
        'price'           => 'required|decimal|greater_than[0]'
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

    public function getActivePlans()
    {
        return $this->where('is_active', true)->findAll();
    }

    public function getPlanWithSubscriptions($planId)
    {
        return $this->select('subscription_plans.*, COUNT(user_subscriptions.id) as total_subscriptions')
                    ->join('user_subscriptions', 'user_subscriptions.subscription_plan_id = subscription_plans.id', 'left')
                    ->where('subscription_plans.id', $planId)
                    ->groupBy('subscription_plans.id')
                    ->first();
    }


}
