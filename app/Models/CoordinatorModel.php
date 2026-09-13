<?php namespace App\Models;
use CodeIgniter\Model;
class CoordinatorModel extends Model {
    protected $table         = 'coordinators';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['department_id','level_id','study_mode_id','full_name','phone','email','status'];
    protected $useTimestamps = true;

    public function getWithDepartment(): array {
        return $this->select('coordinators.*, departments.name as department_name, levels.name as level_name, study_modes.name as study_mode_name')
            ->join('departments','departments.id = coordinators.department_id','left')
            ->join('levels','levels.id = coordinators.level_id','left')
            ->join('study_modes','study_modes.id = coordinators.study_mode_id','left')
            ->findAll();
    }

    public function getScope(int $coordinatorId): array {
        $coord = $this->find($coordinatorId);
        return [
            'department_id' => $coord['department_id'],
            'level_id'      => $coord['level_id'],
            'study_mode_id' => $coord['study_mode_id'],
        ];
    }
}