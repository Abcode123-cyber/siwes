<?php namespace App\Models;
use CodeIgniter\Model;
class WorkCategoryModel extends Model {
    protected $table         = 'work_categories';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['name','status','created_at'];
    protected $useTimestamps = false;
    public function getActive(): array { return $this->where('status',1)->orderBy('name')->findAll(); }
}
