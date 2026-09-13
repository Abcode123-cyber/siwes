<?php namespace App\Models;
use CodeIgniter\Model;
class UserModel extends Model {
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['username','email','password','user_type','reference_id','last_login','is_active'];
    protected $useTimestamps = true;
    public function findByUsernameOrEmail(string $login): ?array {
        return $this->where('username', $login)->orWhere('email', $login)->first();
    }
}
