<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'role_id', 'username', 'email', 'password', 'first_name', 'last_name',
        'phone', 'address', 'date_of_birth', 'gender', 'profile_image', 'is_active'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [
        'id'             => 'integer',
        'role_id'        => 'integer',
        'is_active'      => 'boolean'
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
        'username'      => 'required|alpha_numeric_punct|min_length[3]|max_length[100]|is_unique[users.username,id,{id}]',
        'email'         => 'required|valid_email|is_unique[users.email,id,{id}]',
        'password'      => 'required|min_length[6]',
        'first_name'    => 'required|alpha_space|max_length[100]',
        'last_name'     => 'required|alpha_space|max_length[100]',
        'role_id'       => 'required|integer',
        'phone'         => 'permit_empty|max_length[20]',
        'date_of_birth' => 'permit_empty|valid_date[Y-m-d]',
        'gender'        => 'permit_empty|in_list[male,female,other]',
        'address'       => 'permit_empty|max_length[500]'
    ];
    
    protected $validationMessages   = [
        'email' => [
            'is_unique' => 'This email is already registered.'
        ],
        'username' => [
            'is_unique' => 'This username is already taken.'
        ]
    ];
    
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = ['hashPassword'];
    protected $afterInsert    = [];
    protected $beforeUpdate   = ['hashPassword'];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }
        return $data;
    }

    public function getUserWithRole($id)
    {
        return $this->select('users.*, roles.name as role_name')
                    ->join('roles', 'roles.id = users.role_id')
                    ->where('users.id', $id)
                    ->first();
    }

    public function getUserByEmail($email)
    {
        return $this->select('users.*, roles.name as role_name')
                    ->join('roles', 'roles.id = users.role_id')
                    ->where('users.email', $email)
                    ->first();
    }

    public function getUserByUsername($username)
    {
        return $this->select('users.*, roles.name as role_name')
                    ->join('roles', 'roles.id = users.role_id')
                    ->where('users.username', $username)
                    ->first();
    }

    public function getActiveUsers()
    {
        return $this->select('users.*, roles.name as role_name')
                    ->join('roles', 'roles.id = users.role_id')
                    ->where('users.is_active', true)
                    ->findAll();
    }

    public function getMemberStatistics()
    {
        return [
            'total_members' => $this->where('role_id', 2)->countAllResults(),
            'active_members' => $this->where('role_id', 2)->where('is_active', true)->countAllResults(),
            'new_this_month' => $this->where('role_id', 2)
                                    ->where('created_at >=', date('Y-m-01'))
                                    ->countAllResults(),
            'new_this_week' => $this->where('role_id', 2)
                                   ->where('created_at >=', date('Y-m-d', strtotime('monday this week')))
                                   ->countAllResults()
        ];
    }

    public function getMemberGrowth()
    {
        return $this->select('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as new_members')
                    ->where('role_id', 2)
                    ->where('created_at >=', date('Y-01-01'))
                    ->groupBy('DATE_FORMAT(created_at, "%Y-%m")')
                    ->orderBy('month')
                    ->findAll();
    }

    public function getMembersReportData()
    {
        return $this->select('CONCAT(first_name, " ", last_name) as name, email, 
                             DATE(created_at) as join_date, 
                             CASE WHEN is_active = 1 THEN "Active" ELSE "Inactive" END as status,
                             roles.name as role')
                    ->join('roles', 'roles.id = users.role_id')
                    ->where('users.role_id', 2)
                    ->orderBy('users.created_at', 'DESC')
                    ->findAll();
    }
}
