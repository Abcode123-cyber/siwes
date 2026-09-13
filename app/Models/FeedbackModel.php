<?php namespace App\Models;
use CodeIgniter\Model;
class FeedbackModel extends Model {
    protected $table         = 'feedback';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['activity_id','supervisor_id','student_id','feedback_type','feedback_text','created_at'];
    protected $useTimestamps = false;
    public function getByActivity(int $activityId): array {
        return $this->select('feedback.*, supervisors.full_name as supervisor_name')
            ->join('supervisors','supervisors.id = feedback.supervisor_id','left')
            ->where('activity_id',$activityId)->orderBy('created_at','ASC')->findAll();
    }
    public function getByStudent(int $studentId): array {
        return $this->select('feedback.*, supervisors.full_name as supervisor_name, activities.title as activity_title, activities.activity_date')
            ->join('supervisors','supervisors.id = feedback.supervisor_id','left')
            ->join('activities','activities.id = feedback.activity_id','left')
            ->where('feedback.student_id',$studentId)->orderBy('feedback.created_at','DESC')->findAll();
    }
}
