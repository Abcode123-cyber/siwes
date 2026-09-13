<?php namespace App\Models;
use CodeIgniter\Model;
class AuditLogModel extends Model {
    protected $table      = 'audit_logs';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_type','user_id','action','description','ip_address','created_at'];
    protected $useTimestamps = false;
}
