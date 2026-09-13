<?php namespace App\Models;
use CodeIgniter\Model;
class AdministratorModel extends Model {
    protected $table = 'administrators';
    protected $primaryKey = 'id';
    protected $allowedFields = ['full_name','phone','email','status'];
    protected $useTimestamps = true;
}
