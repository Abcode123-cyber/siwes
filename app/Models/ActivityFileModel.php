<?php namespace App\Models;
use CodeIgniter\Model;
class ActivityFileModel extends Model {
    protected $table         = 'activity_files';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['activity_id','file_name','file_path','file_type','file_size','mime_type','created_at'];
    protected $useTimestamps = false;
    public function getByActivity(int $activityId): array {
        return $this->where('activity_id',$activityId)->findAll();
    }
}
