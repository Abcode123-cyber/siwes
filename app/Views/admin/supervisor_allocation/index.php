<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/admin_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>

<!-- Summary Strip -->
<div class="row g-3 mb-4">
  <?php foreach([
    ['Total Students','users',$total,'#dbeafe','#1e40af'],
    ['Assigned','user-check',$assigned,'#d1fae5','#065f46'],
    ['Unassigned','user-clock',$unassigned,'#fee2e2','#991b1b'],
    ['Supervisors','user-tie',count($supervisors),'#fef3c7','#92400e'],
  ] as $c): ?>
  <div class="col-6 col-md-3">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:<?= $c[3] ?>;color:<?= $c[4] ?>"><i class="fas fa-<?= $c[1] ?>"></i></div>
      <div><div class="stat-number"><?= $c[2] ?></div><p class="stat-label"><?= $c[0] ?></p></div>
    </div>
  </div>
  <?php endforeach ?>
</div>

<!-- Supervisor Load Overview -->
<div class="card mb-4">
  <div class="card-header"><i class="fas fa-chart-bar me-2"></i>Supervisor Load</div>
  <div class="card-body" style="max-height:300px;overflow-y:auto">
    <div class="row g-2">
      <?php foreach($supervisor_load as $sid => $sv):
        $pct = $sv['count'] > 0 ? min(100,$sv['count']*10) : 0;
        $cls = $sv['count'] >= 10 ? 'bg-danger' : ($sv['count'] >= 7 ? 'bg-warning' : 'bg-success');
      ?>
      <div class="col-md-4 col-lg-3">
        <div class="p-2 bg-light rounded">
          <div class="d-flex justify-content-between mb-1">
            <span style="font-size:.8rem;font-weight:600"><?= esc($sv['name']) ?></span>
            <span class="badge bg-secondary"><?= $sv['count'] ?></span>
          </div>
          <div class="progress" style="height:5px;border-radius:4px">
            <div class="progress-bar <?= $cls ?>" style="width:<?= $pct ?>%"></div>
          </div>
          <div style="font-size:.7rem;color:#64748b"><?= esc($sv['email']) ?><?= $sv['staff_no'] ? ' — '.$sv['staff_no'] : '' ?></div>
        </div>
      </div>
      <?php endforeach ?>
    </div>
  </div>
</div>

<!-- Action Tabs -->
<div class="card mb-4">
  <div class="card-header p-0">
    <ul class="nav nav-tabs border-0">
      <li class="nav-item"><a class="nav-link active px-4 py-3" data-bs-toggle="tab" href="#tabSingle"><i class="fas fa-user-check me-2"></i>Single</a></li>
      <li class="nav-item"><a class="nav-link px-4 py-3" data-bs-toggle="tab" href="#tabBulk"><i class="fas fa-users me-2"></i>Bulk</a></li>
      <li class="nav-item"><a class="nav-link px-4 py-3" data-bs-toggle="tab" href="#tabAuto"><i class="fas fa-magic me-2"></i>Auto Allocate</a></li>
      <li class="nav-item"><a class="nav-link px-4 py-3" data-bs-toggle="tab" href="#tabUpload"><i class="fas fa-file-csv me-2"></i>CSV Upload</a></li>
    </ul>
  </div>
  <div class="tab-content">

    <!-- SINGLE TAB -->
    <div class="tab-pane fade show active p-4" id="tabSingle">
      <p class="text-muted" style="font-size:.83rem"><i class="fas fa-info-circle me-1"></i>Only students without a supervisor are listed here.</p>
      <div class="row g-3 align-items-end">
        <div class="col-md-5">
          <label class="form-label fw-semibold">Student</label>
          <select class="form-select select2" id="singleStudent">
            <option value="">Search unassigned student...</option>
            <?php foreach($students as $s): if($s['supervisor_id']) continue; ?>
            <option value="<?= $s['id'] ?>"><?= esc($s['surname'].' '.$s['first_name'].' ('.$s['matric_no'].') — '.$s['department_name']) ?></option>
            <?php endforeach ?>
          </select>
        </div>
        <div class="col-md-5">
          <label class="form-label fw-semibold">Supervisor</label>
          <select class="form-select select2" id="singleSupervisor">
            <option value="">Select Supervisor</option>
            <?php foreach($supervisors as $sv): ?>
            <option value="<?= $sv['id'] ?>"><?= esc($sv['full_name']) ?> — <?= esc($sv['email']) ?> (<?= $supervisor_load[$sv['id']]['count'] ?> students)</option>
            <?php endforeach ?>
          </select>
        </div>
        <div class="col-md-2">
          <button class="btn btn-primary w-100" onclick="doSingleAssign()"><i class="fas fa-user-check me-1"></i>Assign</button>
        </div>
      </div>
    </div>

    <!-- BULK TAB -->
    <div class="tab-pane fade p-4" id="tabBulk">
      <p class="text-muted" style="font-size:.83rem"><i class="fas fa-info-circle me-1"></i>Only students without a supervisor are listed here.</p>
      <div class="row g-3 align-items-end mb-3">
        <div class="col-md-5">
          <label class="form-label fw-semibold">Assign Selected To Supervisor</label>
          <select class="form-select select2" id="bulkSupervisor">
            <option value="">Select Supervisor</option>
            <?php foreach($supervisors as $sv): ?>
            <option value="<?= $sv['id'] ?>"><?= esc($sv['full_name']) ?> (<?= $supervisor_load[$sv['id']]['count'] ?> students)</option>
            <?php endforeach ?>
          </select>
        </div>
        <div class="col-md-4 d-flex gap-2 align-items-end">
          <button class="btn btn-outline-secondary btn-sm" onclick="selectAll()"><i class="fas fa-check-double me-1"></i>All</button>
          <button class="btn btn-outline-secondary btn-sm" onclick="selectNone()"><i class="fas fa-times me-1"></i>None</button>
          <button class="btn btn-success" onclick="doBulkAssign()"><i class="fas fa-users me-1"></i>Assign Selected</button>
        </div>
        <div class="col-md-3 text-end"><span class="badge bg-primary fs-6" id="selectedCount">0 selected</span></div>
      </div>
      <div class="table-responsive" style="max-height:340px;overflow-y:auto">
        <table class="table table-sm table-hover mb-0">
          <thead style="position:sticky;top:0;background:#f8fafc">
            <tr><th width="36"><input type="checkbox" id="checkAll" onchange="toggleAll(this)"></th><th>Student</th><th>Matric No</th><th>Department</th><th>Level</th></tr>
          </thead>
          <tbody>
          <?php foreach($students as $s): if($s['supervisor_id']) continue; ?>
          <tr>
            <td><input type="checkbox" class="bulk-check" value="<?= $s['id'] ?>" onchange="updateCount()"></td>
            <td class="fw-semibold" style="font-size:.84rem"><?= esc($s['surname'].' '.$s['first_name']) ?></td>
            <td class="text-primary" style="font-size:.82rem"><?= esc($s['matric_no']) ?></td>
            <td style="font-size:.82rem"><?= esc($s['department_name']??'--') ?></td>
            <td style="font-size:.82rem"><?= esc($s['level_name']??'--') ?></td>
          </tr>
          <?php endforeach ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- AUTO ALLOCATE TAB -->
    <div class="tab-pane fade p-4" id="tabAuto">
      <div class="row g-3">
        <div class="col-lg-5">
          <div class="card border-primary h-100">
            <div class="card-header bg-primary text-white"><i class="fas fa-sliders-h me-2"></i>Allocation Criteria</div>
            <div class="card-body">
              <div class="mb-3">
                <label class="form-label fw-semibold">Session</label>
                <select class="form-select" id="autoSession">
                  <option value="">All Sessions</option>
                  <?php foreach($sessions as $ses): ?>
                  <option value="<?= $ses['id'] ?>" <?= ($session_id==$ses['id'])?'selected':'' ?>><?= esc($ses['session_name']) ?><?= ($ses['is_current']??false)?' (Current)':'' ?></option>
                  <?php endforeach ?>
                </select>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Department <span class="text-muted">(optional)</span></label>
                <select class="form-select select2" id="autoDept">
                  <option value="">All Departments</option>
                  <?php foreach($departments as $d): ?><option value="<?= $d['id'] ?>"><?= esc($d['name']) ?></option><?php endforeach ?>
                </select>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Level <span class="text-muted">(optional)</span></label>
                <select class="form-select" id="autoLevel">
                  <option value="">All Levels</option>
                  <?php foreach($levels as $l): ?><option value="<?= $l['id'] ?>"><?= esc($l['name']) ?></option><?php endforeach ?>
                </select>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Supervisors to Use</label>
                <select class="form-select select2" id="autoSupervisors" multiple>
                  <?php foreach($supervisors as $sv): ?>
                  <option value="<?= $sv['id'] ?>" selected><?= esc($sv['full_name']) ?> (<?= $supervisor_load[$sv['id']]['count'] ?> current)</option>
                  <?php endforeach ?>
                </select>
                <div class="form-text">Leave all selected to use all supervisors.</div>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Max Students Per Supervisor</label>
                <input type="number" class="form-control" id="autoMax" value="10" min="1" max="500">
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Distribution Method</label>
                <div class="row g-2">
                  <div class="col-6">
                    <div class="p-3 border rounded text-center method-card active-method" id="methodRR" onclick="selectMethod('round_robin')" style="cursor:pointer">
                      <i class="fas fa-sync-alt fa-2x mb-2 text-primary"></i>
                      <div class="fw-bold" style="font-size:.84rem">Round Robin</div>
                      <div class="text-muted" style="font-size:.74rem">Spread evenly across supervisors</div>
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="p-3 border rounded text-center method-card" id="methodFF" onclick="selectMethod('fill_first')" style="cursor:pointer">
                      <i class="fas fa-fill-drip fa-2x mb-2 text-warning"></i>
                      <div class="fw-bold" style="font-size:.84rem">Fill First</div>
                      <div class="text-muted" style="font-size:.74rem">Fill one supervisor before next</div>
                    </div>
                  </div>
                </div>
                <input type="hidden" id="autoMethod" value="round_robin">
              </div>
              <div class="mb-3">
                <div class="form-check form-switch">
                  <input class="form-check-input" type="checkbox" id="autoOnlyUnassigned" checked>
                  <label class="form-check-label fw-semibold">Only assign unassigned students</label>
                </div>
                <div class="form-text">Turn off to reassign students who already have a supervisor.</div>
              </div>
              <div class="d-grid">
                <button class="btn btn-outline-primary" onclick="runAutoPreview()"><i class="fas fa-eye me-2"></i>Preview Allocation</button>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-7">
          <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
              <span><i class="fas fa-clipboard-list me-2"></i>Preview</span>
              <button class="btn btn-success btn-sm d-none" id="confirmAutoBtn" onclick="confirmAutoApply()"><i class="fas fa-check me-1"></i>Confirm & Apply</button>
            </div>
            <div class="card-body" id="previewBody">
              <div class="text-center text-muted py-5">
                <i class="fas fa-magic fa-3x mb-3 d-block"></i>
                <p>Set criteria and click <strong>Preview Allocation</strong> to see the plan before applying.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="mt-3 d-none" id="autoProgress">
        <div class="card border-success">
          <div class="card-body">
            <div class="fw-bold mb-2" id="progressLabel">Processing...</div>
            <div class="progress" style="height:14px;border-radius:8px">
              <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" id="progressBar" style="width:0%"></div>
            </div>
            <div class="text-muted mt-1" style="font-size:.82rem" id="progressDetail"></div>
          </div>
        </div>
      </div>
    </div>

    <!-- CSV UPLOAD TAB -->
    <div class="tab-pane fade p-4" id="tabUpload">
      <div class="mb-3">
        <a href="/admin/supervisor-allocation/download-template" class="btn btn-outline-primary btn-sm"><i class="fas fa-download me-1"></i>Download CSV Template</a>
      </div>
      <div class="alert alert-info" style="font-size:.83rem">
        <strong>CSV Columns:</strong> <code>matric_no, supervisor_reg_number, supervisor_email, reallocate</code><br>
        <strong>reallocate:</strong> Set to <code>1</code> to reassign a student already allocated. Set to <code>0</code> or leave empty to skip.<br>
        Supervisor identified by <strong>supervisor_reg_number</strong> (staff_no) OR <strong>supervisor_email</strong> — at least one required.
      </div>
      <form id="uploadForm" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label fw-semibold">CSV File *</label><input type="file" class="form-control" name="allocation_file" accept=".csv" required></div>
        <button type="submit" class="btn btn-success"><i class="fas fa-upload me-2"></i>Upload & Process</button>
      </form>
    </div>

  </div>
</div>

<!-- Allocation Overview Table -->
<div class="card">
  <div class="card-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
      <span><i class="fas fa-list me-2"></i>Allocation Overview</span>
      <div class="d-flex gap-2 flex-wrap">
        <select class="form-select form-select-sm" id="filterSession" style="width:170px">
          <?php foreach($sessions as $ses): ?>
          <option value="<?= $ses['id'] ?>" <?= ($session_id==$ses['id'])?'selected':'' ?>><?= esc($ses['session_name']) ?><?= ($ses['is_current']??false)?' ★':'' ?></option>
          <?php endforeach ?>
        </select>
        <select class="form-select form-select-sm" id="filterDept" style="width:160px">
          <option value="">All Departments</option>
          <?php foreach($departments as $d): ?><option value="<?= $d['id'] ?>"><?= esc($d['name']) ?></option><?php endforeach ?>
        </select>
        <select class="form-select form-select-sm" id="filterLevel" style="width:120px">
          <option value="">All Levels</option>
          <?php foreach($levels as $l): ?><option value="<?= $l['id'] ?>"><?= esc($l['name']) ?></option><?php endforeach ?>
        </select>
        <select class="form-select form-select-sm" id="filterAssigned" style="width:130px">
          <option value="">All Students</option>
          <option value="yes">Assigned</option>
          <option value="no">Unassigned</option>
        </select>
        <button class="btn btn-primary btn-sm" onclick="loadTable()"><i class="fas fa-filter me-1"></i>Filter</button>
        <button class="btn btn-outline-secondary btn-sm" onclick="resetFilters()"><i class="fas fa-undo"></i></button>
      </div>
    </div>
  </div>
  <div class="table-responsive">
    <table class="table table-hover mb-0" id="allocTable">
      <thead>
        <tr><th>#</th><th>Student</th><th>Matric No</th><th>Department</th><th>Level</th><th>Mode</th><th>Placement</th><th>Supervisor</th><th>Action</th></tr>
      </thead>
      <tbody id="allocTableBody">
        <tr><td colspan="9" class="text-center py-4"><div class="spinner-border text-primary"></div></td></tr>
      </tbody>
    </table>
  </div>
</div>

<!-- View Modal -->
<div class="modal fade" id="viewModal" tabindex="-1"><div class="modal-dialog modal-lg"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title"><i class="fas fa-eye me-2"></i>Student Allocation Details</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body" id="viewModalBody"><div class="text-center py-3"><div class="spinner-border text-primary"></div></div></div>
</div></div></div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title"><i class="fas fa-edit me-2"></i>Change Supervisor</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body">
    <input type="hidden" id="editStudentId">
    <div class="mb-3"><label class="form-label fw-semibold">Student</label><div class="p-2 bg-light rounded" id="editStudentName" style="font-size:.9rem"></div></div>
    <div class="mb-3">
      <label class="form-label fw-semibold">Select Supervisor *</label>
      <select class="form-select select2" id="editSupervisor">
        <option value="">Select Supervisor</option>
        <?php foreach($supervisors as $sv): ?>
        <option value="<?= $sv['id'] ?>"><?= esc($sv['full_name']) ?> — <?= esc($sv['email']) ?> (<?= $supervisor_load[$sv['id']]['count'] ?> students)</option>
        <?php endforeach ?>
      </select>
    </div>
  </div>
  <div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
    <button type="button" class="btn btn-primary" onclick="saveEdit()"><i class="fas fa-save me-1"></i>Save</button>
  </div>
</div></div></div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
<style>
.method-card{transition:.2s;}
.method-card.active-method{border-color:#1a3c6b !important;background:#f0f4ff;}
</style>
<script>
let allocDT         = null;
let autoPreviewData = null;
let selectedMethod  = 'round_robin';
const currentSessionId = '<?= $session_id ?>';

$(document).ready(function() { loadTable(); });

// ── Load Table ─────────────────────────────────────────────────────────
// Uses ajaxPost so CSRF is always current
// function loadTable() {
//     var data = {
//         session_id:    $('#filterSession').val(),
//         department_id: $('#filterDept').val(),
//         level_id:      $('#filterLevel').val(),
//         assigned:      $('#filterAssigned').val()
//     };
//     $('#allocTableBody').html('<tr><td colspan="9" class="text-center py-4"><div class="spinner-border text-primary"></div><div class="mt-2 text-muted">Loading students...</div></td></tr>');
//     if (allocDT) { allocDT.destroy(); allocDT = null; }
//     ajaxPost('/admin/supervisor-allocation/load-table', data, function(r) {
//         renderTable(r.data);
//     }, function(r) {
//         $('#allocTableBody').html('<tr><td colspan="9" class="text-center text-danger py-4">'+(r ? r.message : 'Failed to load data.')+'</td></tr>');
//     });
// }

function loadTable() {
    var data = {
        session_id:    $('#filterSession').val(),
        department_id: $('#filterDept').val(),
        level_id:      $('#filterLevel').val(),
        assigned:      $('#filterAssigned').val()
    };
    data[CSRF_NAME] = CSRF;
    $('#allocTableBody').html('<tr><td colspan="9" class="text-center py-4"><div class="spinner-border text-primary"></div><div class="mt-2 text-muted">Loading students...</div></td></tr>');
    if (allocDT) { allocDT.destroy(); allocDT = null; }
    $.post('/admin/supervisor-allocation/load-table', data, function(r) {
        if (r.csrf_hash) CSRF = r.csrf_hash;
        if (!r.status) {
            $('#allocTableBody').html('<tr><td colspan="9" class="text-center text-danger py-4">'+r.message+'</td></tr>');
            return;
        }
        renderTable(r.data);
    }, 'json').fail(function() {
        $('#allocTableBody').html('<tr><td colspan="9" class="text-center text-danger py-4">Failed to load data.</td></tr>');
    });
}

function resetFilters() {
    $('#filterSession').val(currentSessionId);
    $('#filterDept,#filterLevel').val('');
    $('#filterAssigned').val('');
    loadTable();
}

function renderTable(rows) {
    if (!rows || !rows.length) {
        $('#allocTableBody').html('<tr><td colspan="9" class="text-center text-muted py-4"><i class="fas fa-inbox fa-2x mb-2 d-block"></i>No students found.</td></tr>');
        return;
    }
    var tbody = '';
    rows.forEach(function(s, i) {
        var supBadge = s.supervisor_name
            ? '<span class="badge badge-approved" id="supBadge-'+s.id+'">'+escHtml(s.supervisor_name)+'</span>'
            : '<span class="badge badge-inactive" id="supBadge-'+s.id+'">Unassigned</span>';
        var placeBadge = s.placement_status === 'No Placement'
            ? '<span class="badge badge-inactive">No Placement</span>'
            : '<span class="badge badge-approved">'+escHtml(s.placement_status)+'</span>';
        var supIdSafe = s.supervisor_id || '';
        var nameSafe  = escHtml(s.surname+' '+s.first_name);
        var actions = '<div class="d-flex gap-1">'
            +'<button class="btn btn-sm btn-outline-info" onclick="viewStudent('+s.id+')" title="View"><i class="fas fa-eye"></i></button>'
            +'<button class="btn btn-sm btn-outline-primary" onclick="editStudent('+s.id+',\''+nameSafe+'\',\''+supIdSafe+'\')" title="Edit"><i class="fas fa-edit"></i></button>'
            +(s.supervisor_id ? '<button class="btn btn-sm btn-outline-danger" onclick="removeAlloc('+s.id+')" title="Remove"><i class="fas fa-user-minus"></i></button>' : '')
            +'</div>';
        tbody += '<tr id="srow-'+s.id+'">'
            +'<td>'+(i+1)+'</td>'
            +'<td class="fw-semibold" style="font-size:.85rem">'+nameSafe+'</td>'
            +'<td class="text-primary" style="font-size:.82rem">'+escHtml(s.matric_no)+'</td>'
            +'<td style="font-size:.82rem">'+escHtml(s.department_name)+'</td>'
            +'<td style="font-size:.82rem">'+escHtml(s.level_name)+'</td>'
            +'<td style="font-size:.82rem">'+escHtml(s.study_mode_name)+'</td>'
            +'<td>'+placeBadge+'</td>'
            +'<td>'+supBadge+'</td>'
            +'<td>'+actions+'</td>'
            +'</tr>';
    });
    $('#allocTableBody').html(tbody);
    allocDT = $('#allocTable').DataTable({
        pageLength: 20, responsive: true, dom: 'Bfrtip',
        buttons: [
            {extend:'copy',  className:'btn btn-sm btn-outline-secondary'},
            {extend:'csv',   className:'btn btn-sm btn-outline-success', title:'Supervisor Allocation'},
            {extend:'excel', className:'btn btn-sm btn-outline-success', title:'Supervisor Allocation'},
            {extend:'pdf',   className:'btn btn-sm btn-outline-danger',  title:'Supervisor Allocation'},
            {extend:'print', className:'btn btn-sm btn-outline-dark'},
        ],
        language:{search:'<i class="fas fa-search"></i> _INPUT_',searchPlaceholder:'Search...'},
        columnDefs:[{targets:[8],orderable:false}]
    });
}

function escHtml(str) {
    if (!str) return '--';
    return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

// ── View Modal ─────────────────────────────────────────────────────────
function viewStudent(id) {
    $('#viewModalBody').html('<div class="text-center py-3"><div class="spinner-border text-primary"></div></div>');
    new bootstrap.Modal('#viewModal').show();
    $.get('/admin/supervisor-allocation/student-details/'+id, function(r) {
        if (!r.status) { $('#viewModalBody').html('<div class="alert alert-danger">'+r.message+'</div>'); return; }
        var s=r.data.student, a=r.data.allocation, p=r.data.placement;
        var html = '<div class="row g-3">'
            +'<div class="col-md-6"><div class="p-3 bg-light rounded">'
            +'<h6 class="fw-bold text-primary mb-3"><i class="fas fa-user-graduate me-2"></i>Student Info</h6>'
            +'<div class="mb-1"><small class="text-muted">Full Name</small><div class="fw-semibold">'+escHtml(s.surname+' '+s.first_name+(s.other_name?' '+s.other_name:''))+'</div></div>'
            +'<div class="mb-1"><small class="text-muted">Matric No</small><div class="fw-semibold text-primary">'+escHtml(s.matric_no)+'</div></div>'
            +'<div class="mb-1"><small class="text-muted">Department</small><div>'+escHtml(s.department_name)+'</div></div>'
            +'<div class="mb-1"><small class="text-muted">Level</small><div>'+escHtml(s.level_name)+'</div></div>'
            +'<div class="mb-1"><small class="text-muted">Study Mode</small><div>'+escHtml(s.study_mode_name)+'</div></div>'
            +'<div class="mb-1"><small class="text-muted">Session</small><div>'+escHtml(s.session_name)+'</div></div>'
            +'</div></div>'
            +'<div class="col-md-6">'
            +(a ? '<div class="p-3 bg-success bg-opacity-10 rounded mb-3">'
                +'<h6 class="fw-bold text-success mb-3"><i class="fas fa-user-check me-2"></i>Supervisor</h6>'
                +'<div class="mb-1"><small class="text-muted">Name</small><div class="fw-semibold">'+escHtml(a.supervisor_name)+'</div></div>'
                +'<div class="mb-1"><small class="text-muted">Email</small><div>'+escHtml(a.supervisor_email)+'</div></div>'
                +'<div class="mb-1"><small class="text-muted">Staff No</small><div>'+escHtml(a.supervisor_reg||'--')+'</div></div>'
                +'<div class="mb-1"><small class="text-muted">Allocated On</small><div>'+escHtml(a.allocated_at)+'</div></div>'
                +'</div>'
              : '<div class="p-3 bg-warning bg-opacity-10 rounded mb-3"><div class="text-center text-warning py-2"><i class="fas fa-user-clock fa-2x mb-2 d-block"></i>No supervisor assigned yet</div></div>')
            +(p ? '<div class="p-3 bg-light rounded">'
                +'<h6 class="fw-bold mb-3"><i class="fas fa-building me-2"></i>Placement</h6>'
                +'<div class="mb-1"><small class="text-muted">Organization</small><div class="fw-semibold">'+escHtml(p.organization_name)+'</div></div>'
                +'<div class="mb-1"><small class="text-muted">Status</small><div><span class="badge badge-approved">'+escHtml(p.status)+'</span></div></div>'
                +'</div>'
              : '<div class="p-3 bg-light rounded"><div class="text-center text-muted py-2"><i class="fas fa-map-marker-alt fa-2x mb-2 d-block"></i>No placement yet</div></div>')
            +'</div></div>';
        $('#viewModalBody').html(html);
    }, 'json');
}

// ── Edit Modal ─────────────────────────────────────────────────────────
function editStudent(id, name, currentSupId) {
    $('#editStudentId').val(id);
    $('#editStudentName').text(name);
    $('#editSupervisor').val(currentSupId||'').trigger('change');
    new bootstrap.Modal('#editModal').show();
}

function saveEdit() {
    var sid   = $('#editStudentId').val();
    var supId = $('#editSupervisor').val();
    if (!supId) { Swal.fire({icon:'warning',title:'Required',text:'Please select a supervisor.'}); return; }
    ajaxPost('/admin/supervisor-allocation/assign-single', {student_id:sid, supervisor_id:supId}, function(r) {
        bootstrap.Modal.getInstance('#editModal').hide();
        if (allocDT) { allocDT.destroy(); allocDT = null; }
        loadTable();
    });
}

// ── Remove ─────────────────────────────────────────────────────────────
function removeAlloc(studentId) {
    confirmAction('Remove supervisor from this student?', '/admin/supervisor-allocation/remove-supervisor', {student_id:studentId}, function(){
        if (allocDT) { allocDT.destroy(); allocDT = null; }
        loadTable();
    });
}

// ── Single Assign ──────────────────────────────────────────────────────
function doSingleAssign() {
    var sid   = $('#singleStudent').val();
    var supId = $('#singleSupervisor').val();
    if (!sid || !supId) { Swal.fire({icon:'warning',title:'Required',text:'Please select both a student and a supervisor.'}); return; }
    ajaxPost('/admin/supervisor-allocation/assign-single', {student_id:sid, supervisor_id:supId}, function(r) {
        $('#singleStudent option[value="'+sid+'"]').remove();
        $('#singleStudent').trigger('change');
        if (allocDT) { allocDT.destroy(); allocDT = null; }
        loadTable();
    });
}

// ── Bulk Assign ────────────────────────────────────────────────────────
function selectAll()  { $('.bulk-check').prop('checked',true);  updateCount(); }
function selectNone() { $('.bulk-check').prop('checked',false); updateCount(); }
function toggleAll(el){ $('.bulk-check').prop('checked',el.checked); updateCount(); }
function updateCount(){ $('#selectedCount').text($('.bulk-check:checked').length+' selected'); }

function doBulkAssign() {
    var ids   = $('.bulk-check:checked').map(function(){return $(this).val();}).get();
    var supId = $('#bulkSupervisor').val();
    if (!ids.length) { Swal.fire({icon:'warning',title:'None Selected',text:'Please select at least one student.'}); return; }
    if (!supId)      { Swal.fire({icon:'warning',title:'Required',text:'Please select a supervisor.'}); return; }
    Swal.fire({title:'Assign '+ids.length+' student(s)?',text:'To: '+$('#bulkSupervisor option:selected').text(),icon:'question',showCancelButton:true,confirmButtonColor:'#1a3c6b',confirmButtonText:'Yes, assign!'})
    .then(function(result){
        if (!result.isConfirmed) return;
        // Build payload with indexed array keys so PHP receives it correctly
        var payload = {supervisor_id: supId};
        ids.forEach(function(id, idx){ payload['student_ids['+idx+']'] = id; });
        ajaxPost('/admin/supervisor-allocation/assign-bulk', payload, function(r) {
            ids.forEach(function(id){
                $('#singleStudent option[value="'+id+'"]').remove();
                $('[value="'+id+'"].bulk-check').closest('tr').remove();
            });
            updateCount();
            if (allocDT) { allocDT.destroy(); allocDT = null; }
            loadTable();
        });
    });
}

// ── Auto Allocation ────────────────────────────────────────────────────
function selectMethod(m){
    selectedMethod = m;
    $('.method-card').removeClass('active-method');
    $('#method'+(m==='round_robin'?'RR':'FF')).addClass('active-method');
    $('#autoMethod').val(m);
}

function getAutoCriteria(){
    return {
        session_id:         $('#autoSession').val(),
        dept_id:            $('#autoDept').val(),
        level_id:           $('#autoLevel').val(),
        max_per_supervisor: $('#autoMax').val(),
        method:             selectedMethod,
        only_unassigned:    $('#autoOnlyUnassigned').is(':checked')?'1':'0',
        supervisor_ids:     $('#autoSupervisors').val()||[],
    };
}

function runAutoPreview(){
    var d = getAutoCriteria();
    $('#previewBody').html('<div class="text-center py-4"><div class="spinner-border text-primary mb-2"></div><div>Calculating allocation plan...</div></div>');
    $('#confirmAutoBtn').addClass('d-none');
    ajaxPost('/admin/supervisor-allocation/auto-preview', d, function(r) {
        autoPreviewData = r.data;
        renderPreview(r.data);
    }, function(r) {
        $('#previewBody').html('<div class="alert alert-danger">'+(r?r.message:'Preview failed.')+'</div>');
    });
}

function renderPreview(data){
    if (data.error) {
        $('#previewBody').html('<div class="alert alert-warning"><i class="fas fa-exclamation-triangle me-2"></i>'+data.error+'</div>');
        $('#confirmAutoBtn').addClass('d-none');
        return;
    }
    var html = '<div class="row g-2 mb-3">'
        +'<div class="col-4"><div class="p-2 bg-success bg-opacity-10 rounded text-center"><div class="fw-bold text-success fs-4">'+data.assigned+'</div><div style="font-size:.78rem">Will Be Assigned</div></div></div>'
        +'<div class="col-4"><div class="p-2 bg-warning bg-opacity-10 rounded text-center"><div class="fw-bold text-warning fs-4">'+data.skipped+'</div><div style="font-size:.78rem">Skipped (cap reached)</div></div></div>'
        +'<div class="col-4"><div class="p-2 bg-primary bg-opacity-10 rounded text-center"><div class="fw-bold text-primary fs-4">'+data.total_eligible+'</div><div style="font-size:.78rem">Total Eligible</div></div></div>'
        +'</div><div style="max-height:260px;overflow-y:auto">';
    for (var sid in data.load_map) {
        var sv = data.load_map[sid];
        if (sv.new === 0) continue;
        html += '<div class="mb-2 p-2 border rounded"><div class="d-flex justify-content-between mb-1"><span class="fw-semibold" style="font-size:.84rem">'+sv.name+'</span><span class="badge bg-primary">+'+sv.new+' new</span></div>';
        sv.students.forEach(function(s){ html += '<div style="font-size:.78rem;color:#475569"><i class="fas fa-user-graduate me-1"></i>'+s.name+' ('+s.matric+')</div>'; });
        html += '</div>';
    }
    html += '</div>';
    $('#previewBody').html(html);
    if (data.assigned > 0) $('#confirmAutoBtn').removeClass('d-none');
}

function confirmAutoApply(){
    if (!autoPreviewData) return;
    Swal.fire({title:'Apply Auto Allocation?',text:autoPreviewData.assigned+' students will be assigned.',icon:'question',showCancelButton:true,confirmButtonColor:'#16a34a',confirmButtonText:'Yes, Apply!'})
    .then(function(r){
        if (!r.isConfirmed) return;
        $('#confirmAutoBtn').addClass('d-none');
        $('#autoProgress').removeClass('d-none');
        animateProgress(autoPreviewData.assigned);
        ajaxPost('/admin/supervisor-allocation/auto-apply', getAutoCriteria(), function(r) {
            $('#progressBar').css('width','100%');
            $('#progressLabel').text('Complete!');
            $('#progressDetail').text(r.message);
            setTimeout(function(){
                $('#autoProgress').addClass('d-none');
                loadTable();
            },800);
        }, function(r){
            $('#autoProgress').addClass('d-none');
        });
    });
}

function animateProgress(total){
    var step = 0;
    var interval = setInterval(function(){
        step += Math.ceil(total/20);
        if (step >= total) { step = total; clearInterval(interval); }
        var pct = Math.round(step/total*90);
        $('#progressBar').css('width', pct+'%');
        $('#progressLabel').text('Assigning student '+Math.min(step,total)+' of '+total+'...');
        $('#progressDetail').text(pct+'% complete');
    }, 120);
}

// ── CSV Upload ─────────────────────────────────────────────────────────
$('#uploadForm').on('submit', function(e){
    e.preventDefault();
    var fd = new FormData(this);
    fd.append(CSRF_NAME, CSRF);
    showLoader();
    $.ajax({url:'/admin/supervisor-allocation/upload', type:'POST', data:fd, processData:false, contentType:false,
        success:function(r){
            if (r.csrf_hash) CSRF = r.csrf_hash;
            hideLoader();
            if (r.data && r.data.error_csv) {
                var blob = new Blob([r.data.error_csv],{type:'text/csv'});
                var url  = URL.createObjectURL(blob);
                var a    = document.createElement('a'); a.href=url; a.download='allocation_errors.csv'; a.click();
                URL.revokeObjectURL(url);
            }
            var msg = r.message;
            if (r.data && r.data.error_count > 0) msg += '\n\n'+r.data.error_count+' row(s) failed — downloading allocation_errors.csv';
            Swal.fire({icon:r.data&&r.data.assigned>0?'success':'error', title:'Upload Result', text:msg});
            if (r.data && r.data.assigned > 0) loadTable();
        },
        error:function(){ hideLoader(); Swal.fire({icon:'error',title:'Error',text:'Upload failed.'}); }
    });
});
</script>
<?= $this->endSection() ?>