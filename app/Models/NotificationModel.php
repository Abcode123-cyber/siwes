<?php namespace App\Models;
use CodeIgniter\Model;
class NotificationModel extends Model {
    protected $table      = 'notifications';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_type','user_id','title','message','is_read','created_at'];
    protected $useTimestamps = false;
    public function getUserNotifications(string $type, int $userId, int $limit = 15): array {
        return $this->where('user_type',$type)->where('user_id',$userId)->orderBy('created_at','DESC')->limit($limit)->findAll();
    }
    public function getUnreadCount(string $type, int $userId): int {
        return $this->where('user_type',$type)->where('user_id',$userId)->where('is_read',0)->countAllResults();
    }
}
