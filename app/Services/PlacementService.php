<?php namespace App\Services;
use App\Models\PlacementModel;

class PlacementService {
    public function create(array $data): array {
        $m = new PlacementModel();
        if ($m->getStudentActivePlacement($data['student_id'], $data['siwes_exercise_id'])) return responseError('Student already has an active placement.');
        $m->insert(array_merge($data,['status'=>'Pending','created_at'=>date('Y-m-d H:i:s')]));
        logAudit('PLACEMENT_CREATED',"Placement for student #{$data['student_id']}");
        return responseSuccess('Placement created.',['id'=>$m->getInsertID()]);
    }
    public function approve(int $id, int $by): array {
        $m = new PlacementModel();
        $p = $m->find($id);
        if (!$p) return responseError('Not found.');
        if ($p['status'] !== 'Pending') return responseError('Only pending placements can be approved.');
        $ex = model('SiwesExerciseModel')->find($p['siwes_exercise_id']);
        $m->update($id,['status'=>'Approved','approved_by'=>$by,'approved_at'=>date('Y-m-d H:i:s'),'placement_start_date'=>$ex['start_date'],'placement_end_date'=>$ex['end_date']]);
        $u = model('UserModel')->where('reference_id',$p['student_id'])->where('user_type','student')->first();
        if ($u) sendNotification('student',$u['id'],'Placement Approved','Your SIWES placement has been approved!');
        logAudit('PLACEMENT_APPROVED',"Placement #{$id} approved");
        return responseSuccess('Placement approved.');
    }
    public function reject(int $id, int $by): array {
        $m = new PlacementModel();
        if (!$m->find($id)) return responseError('Not found.');
        $m->update($id,['status'=>'Rejected']);
        logAudit('PLACEMENT_REJECTED',"Placement #{$id} rejected");
        return responseSuccess('Placement rejected.');
    }
    public function assignSupervisor(int $id, int $supId): array {
        (new PlacementModel())->update($id,['supervisor_id'=>$supId]);
        logAudit('SUPERVISOR_ASSIGNED',"Supervisor #{$supId} to placement #{$id}");
        return responseSuccess('Supervisor assigned.');
    }
}
