<?php namespace App\Models;
use CodeIgniter\Model;

class SettingModel extends Model {
    protected $table         = 'settings';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['setting_key','setting_value'];
    protected $useTimestamps = false;

    public function get(string $key): ?string {
        $row = $this->where('setting_key', $key)->first();
        return $row ? $row['setting_value'] : null;
    }

    public function setValue(string $key, string $value): void {
        $existing = $this->where('setting_key', $key)->first();
        if ($existing) {
            $this->db->table('settings')->where('setting_key',$key)->update(['setting_value'=>$value,'updated_at'=>date('Y-m-d H:i:s')]);
        } else {
            $this->db->table('settings')->insert(['setting_key'=>$key,'setting_value'=>$value,'updated_at'=>date('Y-m-d H:i:s')]);
        }
    }

    public function getAllAsArray(): array {
        $rows = $this->findAll();
        $result = [];
        foreach ($rows as $r) { $result[$r['setting_key']] = $r['setting_value']; }
        return $result;
    }
}