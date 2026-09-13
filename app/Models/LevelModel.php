<?php namespace App\Models;
use CodeIgniter\Model;
class LevelModel extends Model {
    protected $table = 'levels';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name','level_order','status'];
    protected $useTimestamps = true;
    public function getActive(): array { return $this->where('status',1)->orderBy('level_order','ASC')->findAll(); }
}
