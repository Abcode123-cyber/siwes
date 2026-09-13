<?php namespace App\Models;
use CodeIgniter\Model;
class SiwesExerciseModel extends Model {
    protected $table = 'siwes_exercises';
    protected $primaryKey = 'id';
    protected $allowedFields = ['exercise_name','academic_session_id','start_date','end_date','attendance_radius','status'];
    protected $useTimestamps = true;
    public function getActive(): ?array { return $this->where('status',1)->first(); }
    public function getWithSession(): array {
        return $this->select('siwes_exercises.*, academic_sessions.session_name')
            ->join('academic_sessions','academic_sessions.id = siwes_exercises.academic_session_id','left')
            ->findAll();
    }
    public function getEligibleLevels(int $exerciseId): array {
        return $this->db->table('siwes_exercise_levels')
            ->select('levels.id, levels.name')
            ->join('levels','levels.id = siwes_exercise_levels.level_id')
            ->where('siwes_exercise_id',$exerciseId)->get()->getResultArray();
    }
}
