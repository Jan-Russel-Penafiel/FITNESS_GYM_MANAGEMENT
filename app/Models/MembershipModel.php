<?php

namespace App\Models;

use CodeIgniter\Model;

class MembershipModel extends Model
{
    protected $table            = 'memberships';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'user_id', 'membership_number', 'join_date', 'emergency_contact_name',
        'emergency_contact_phone', 'medical_conditions', 'fitness_goals'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [
        'id'        => 'integer',
        'user_id'   => 'integer'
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
        'user_id'            => 'required|integer|is_unique[memberships.user_id,id,{id}]',
        'membership_number'  => 'required|alpha_numeric|max_length[20]|is_unique[memberships.membership_number,id,{id}]',
        'join_date'          => 'required|valid_date'
    ];
    
    protected $validationMessages = [
        'user_id' => [
            'is_unique' => 'This user already has a membership.'
        ],
        'membership_number' => [
            'is_unique' => 'This membership number is already taken.'
        ]
    ];
    
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = ['generateMembershipNumber'];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    protected function generateMembershipNumber(array $data)
    {
        if (empty($data['data']['membership_number'])) {
            $data['data']['membership_number'] = 'GYM' . str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
            
            // Ensure uniqueness
            while ($this->where('membership_number', $data['data']['membership_number'])->first()) {
                $data['data']['membership_number'] = 'GYM' . str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
            }
        }
        return $data;
    }

    public function getMembershipByUser($userId)
    {
        return $this->select('memberships.*, users.first_name, users.last_name, users.email, users.phone')
                    ->join('users', 'users.id = memberships.user_id')
                    ->where('memberships.user_id', $userId)
                    ->first();
    }

    public function getMembershipWithUser($membershipId)
    {
        return $this->select('memberships.*, users.first_name, users.last_name, 
                             users.email, users.phone, users.profile_image')
                    ->join('users', 'users.id = memberships.user_id')
                    ->where('memberships.id', $membershipId)
                    ->first();
    }
}
