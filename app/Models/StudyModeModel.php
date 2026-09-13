<?php namespace App\Models;
use CodeIgniter\Model;
class StudyModeModel extends Model {
    protected $table = 'study_modes';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name','code','status'];
    protected $useTimestamps = false;
    public function getActive(): array { return $this->where('status',1)->findAll(); }
}
