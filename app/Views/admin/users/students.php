<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/admin_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="card mb-3">
  <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <span><i class="fas fa-user-graduate me-2"></i>Students</span>
    <div class="d-flex gap-2">
      <button class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#importModal"><i class="fas fa-file-csv me-1"></i>Import CSV</button>
      <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#studentModal" onclick="resetForm()"><i class="fas fa-plus me-1"></i>Add Student</button>
    </div>
  </div>
  <div class="table-responsive p-4">
    <table class="table table-hover mb-0" id="studentsTable">
      <thead><tr><th>#</th><th>Matric No</th><th>Full Name</th><th>Department</th><th>Level</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
      <?php foreach($students as $i=>$s): ?>
      <tr>
        <td><?= $i+1 ?></td>
        <td class="fw-bold text-primary"><?= esc($s['matric_no']) ?></td>
        <td><?= esc($s['surname'].' '.$s['first_name']) ?></td>
        <td><?= esc($s['department_name']??'--') ?></td>
        <td><?= esc($s['level_name']??'--') ?></td>
        <td><span class="badge <?= $s['status']?'badge-active':'badge-inactive' ?>"><?= $s['status']?'Active':'Inactive' ?></span></td>
        <td>
          <a href="/admin/users/students/view/<?= $s['id'] ?>" class="btn btn-sm btn-outline-info me-1"><i class="fas fa-eye"></i></a>
          <button class="btn btn-sm btn-outline-primary me-1" onclick="editStudent(<?= htmlspecialchars(json_encode($s)) ?>)"><i class="fas fa-edit"></i></button>
          <button class="btn btn-sm <?= $s['status'] ? 'btn-outline-warning' : 'btn-outline-success' ?> me-1" onclick="toggleStudent(<?= $s['id'] ?>,<?= $s['status'] ?>)">
            <i class="fas fa-<?= $s['status'] ? 'ban' : 'check' ?>"></i>
          </button>
          <button class="btn btn-sm btn-outline-danger" onclick="deleteStudent(<?= $s['id'] ?>, '<?= esc($s['surname'].' '.$s['first_name']) ?>', '<?= esc($s['matric_no']) ?>')" title="Delete student">
            <i class="fas fa-trash"></i>
          </button>
        </td>
      </tr>
      <?php endforeach ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Student Modal -->
<div class="modal fade" id="studentModal" tabindex="-1"><div class="modal-dialog modal-lg"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title"><i class="fas fa-user-graduate me-2"></i>Student Details</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <form id="studentForm"><?= csrf_field() ?><input type="hidden" name="id" id="studentId">
    <div class="modal-body">
      <div class="row">
        <div class="col-md-4 mb-3">
          <label class="form-label fw-semibold">Matric No *</label>
          <input type="text" class="form-control" name="matric_no" id="sMatric" required>
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label fw-semibold">Surname *</label>
          <input type="text" class="form-control" name="surname" id="sSurname" required>
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label fw-semibold">First Name *</label>
          <input type="text" class="form-control" name="first_name" id="sFirstName" required>
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label fw-semibold">Other Name</label>
          <input type="text" class="form-control" name="other_name" id="sOtherName">
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label fw-semibold">Gender</label>
          <select class="form-select" name="gender" id="sGender">
            <option value="">Select</option>
            <option>Male</option>
            <option>Female</option>
          </select>
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label fw-semibold">Phone</label>
          <input type="text" class="form-control" name="phone" id="sPhone">
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label fw-semibold">Email</label>
          <input type="email" class="form-control" name="email" id="sEmail">
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label fw-semibold">Faculty *</label>
          <select class="form-select select2" name="faculty_id" id="sFaculty" required>
            <option value="">Select Faculty</option>
            <?php foreach($faculties as $f): ?>
              <option value="<?= $f['id'] ?>"><?= esc($f['name']) ?></option>
            <?php endforeach ?>
          </select>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label fw-semibold">Department *</label>
          <select class="form-select select2" name="department_id" id="sDept" required>
            <option value="">Select Faculty First</option>
          </select>
        </div>
        <div class="col-md-6 mb-3"><label class="form-label fw-semibold">Programme *</label>
          <select class="form-select select2" name="programme_id" id="sProg" required>
            <option value="">Select Department First</option>
          </select>
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label fw-semibold">Level *</label>
          <select class="form-select select2" name="level_id" id="sLevel" required>
            <option value="">Select Level</option>
            <?php foreach($levels as $l): ?>
              <option value="<?= $l['id'] ?>"><?= esc($l['name']) ?></option>
            <?php endforeach ?>
          </select>
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label fw-semibold">Study Mode *</label>
          <select class="form-select select2" name="study_mode_id" id="sMode" required>
            <option value="">Select Mode</option>
            <?php foreach($study_modes as $m): ?>
              <option value="<?= $m['id'] ?>"><?= esc($m['name']) ?></option>
            <?php endforeach ?>
          </select>
        </div>
        <div class="col-md-4 mb-3"><label class="form-label fw-semibold">Session *</label><select class="form-select select2" name="academic_session_id" id="sSession" required><option value="">Select Session</option><?php foreach($sessions as $ses): ?><option value="<?= $ses['id'] ?>"><?= esc($ses['session_name']) ?></option><?php endforeach ?></select></div>
      </div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Save Student</button></div>
  </form>
</div></div></div>

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title"><i class="fas fa-file-csv me-2"></i>Import Students (CSV)</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <form id="importForm" enctype="multipart/form-data"><?= csrf_field() ?>
    <div class="modal-body">
      <div class="d-flex gap-2 mb-3">
        <a href="/admin/users/students/download-template" class="btn btn-outline-primary btn-sm"><i class="fas fa-download me-1"></i>Download Template</a>
        <a href="/admin/users/students/download-reference" class="btn btn-outline-secondary btn-sm"><i class="fas fa-table me-1"></i>Download Reference IDs</a>
      </div>
      <div class="alert alert-info py-2" style="font-size:.82rem">
        <i class="fas fa-info-circle me-1"></i>
        Fill the template using IDs from the <strong>Reference IDs</strong> file. Ensure faculty, department and programme IDs correspond correctly.
      </div>
      <div class="mb-3"><label class="form-label fw-semibold">Academic Session *</label><select class="form-select" name="session_id" required><option value="">Select Session</option><?php foreach($sessions as $ses): ?><option value="<?= $ses['id'] ?>"><?= esc($ses['session_name']) ?></option><?php endforeach ?></select></div>
      <div class="mb-3"><label class="form-label fw-semibold">CSV File *</label><input type="file" class="form-control" name="import_file" accept=".csv" required></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-success"><i class="fas fa-upload me-1"></i>Import</button></div>
  </form>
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
<script>
// Store all data as JSON - safe from special characters
const allDepartments = <?= json_encode($departments) ?>;
const allProgrammes  = <?= json_encode($programmes) ?>;

// Manual DataTable init with export buttons
$(document).ready(function() {
    $('#studentsTable').DataTable({
        pageLength: 10,
        lengthMenu: [[5, 10, 25, 50, 100, -1], ['5', '10', '25', '50', '100', 'All']],
        responsive: true,
        dom: '<"d-flex justify-content-between align-items-center mb-2"Bl>frtip',
        buttons: [
            {
                extend: 'copy',
                className: 'btn btn-sm btn-secondary',
                text: '<i class="fas fa-copy me-1"></i>Copy'
            },
            {
                extend: 'csv',
                className: 'btn btn-sm btn-success',
                text: '<i class="fas fa-file-csv me-1"></i>CSV',
                title: 'Students List'
            },
            {
                extend: 'excel',
                className: 'btn btn-sm btn-success',
                text: '<i class="fas fa-file-excel me-1"></i>Excel',
                title: 'Students List'
            },
            {
                extend: 'pdf',
                className: 'btn btn-sm btn-danger',
                text: '<i class="fas fa-file-pdf me-1"></i>PDF',
                title: 'Students List'
            },
            {
                extend: 'print',
                className: 'btn btn-sm btn-dark',
                text: '<i class="fas fa-print me-1"></i>Print'
            },
        ],
        language: {
            search: '<i class="fas fa-search"></i> _INPUT_',
            searchPlaceholder: 'Search students...',
            lengthMenu: 'Show _MENU_ records',
            info: 'Showing _START_ to _END_ of _TOTAL_ students',
            infoEmpty: 'No students found',
            paginate: {previous:'&laquo;', next:'&raquo;'}
        },
        columnDefs: [{targets: [-1], orderable: false}]
    });
});

function deleteStudent(id, name, matric) {
    Swal.fire({
        title: 'Delete Student?',
        html: 'Are you sure you want to delete <strong>'+name+'</strong> ('+matric+')?' +
              '<br><small class="text-danger">This only works if the student has no records in the system.</small>',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        confirmButtonText: 'Yes, Delete',
        cancelButtonText: 'Cancel'
    }).then(function(result) {
        if (!result.isConfirmed) return;
        var payload = {};
        payload[CSRF_NAME] = CSRF;
        $.ajax({
            url: '/admin/users/students/delete/' + id,
            type: 'DELETE',
            data: payload,
            dataType: 'json',
            success: function(r) {
                if (r.csrf_hash) CSRF = r.csrf_hash;
                if (r.status) {
                    Swal.fire({icon:'success', title:'Deleted!', text: r.message, timer:2000, showConfirmButton:false});
                    setTimeout(() => location.reload(), 2100);
                } else {
                    Swal.fire({icon:'error', title:'Cannot Delete', text: r.message});
                }
            },
            error: function() {
                Swal.fire({icon:'error', title:'Error', text:'Delete request failed.'});
            }
        });
    });
}

function resetForm() {
    $('#studentId,#sMatric,#sSurname,#sFirstName,#sOtherName,#sPhone,#sEmail').val('');
    $('#sGender').val('');
    $('#sFaculty,#sLevel,#sMode,#sSession').val('').trigger('change');
    $('#sDept').empty().append('<option value="">Select Faculty First</option>').trigger('change');
    $('#sProg').empty().append('<option value="">Select Department First</option>').trigger('change');
}

function loadDepartments(facultyId, selectedDeptId) {
    $('#sDept').empty().append('<option value="">Select Department</option>');
    $('#sProg').empty().append('<option value="">Select Department First</option>');
    if (!facultyId) return;
    allDepartments.filter(d => d.faculty_id == facultyId).forEach(function(d) {
        $('#sDept').append('<option value="' + d.id + '">' + d.name + '</option>');
    });
    if (selectedDeptId) $('#sDept').val(selectedDeptId);
    $('#sDept').trigger('change.select2');
}

function loadProgrammes(deptId, selectedProgId) {
    $('#sProg').empty().append('<option value="">Select Programme</option>');
    if (!deptId) return;
    allProgrammes.filter(p => p.department_id == deptId).forEach(function(p) {
        $('#sProg').append('<option value="' + p.id + '">' + p.name + '</option>');
    });
    if (selectedProgId) $('#sProg').val(selectedProgId);
    $('#sProg').trigger('change.select2');
}

$('#sFaculty').on('change', function() {
    loadDepartments($(this).val(), null);
});

$('#sDept').on('change', function() {
    var deptId = $(this).val();
    if (deptId) loadProgrammes(deptId, null);
});

function editStudent(s) {
    $('#studentId').val(s.id);
    $('#sMatric').val(s.matric_no);
    $('#sSurname').val(s.surname);
    $('#sFirstName').val(s.first_name);
    $('#sOtherName').val(s.other_name || '');
    $('#sGender').val(s.gender || '');
    $('#sPhone').val(s.phone || '');
    $('#sEmail').val(s.email || '');
    $('#sLevel').val(s.level_id).trigger('change');
    $('#sMode').val(s.study_mode_id).trigger('change');
    $('#sSession').val(s.academic_session_id).trigger('change');
    loadDepartments(s.faculty_id, s.department_id);
    $('#sFaculty').val(s.faculty_id).trigger('change.select2');
    setTimeout(function() {
        loadProgrammes(s.department_id, s.programme_id);
    }, 150);
    new bootstrap.Modal('#studentModal').show();
}

function toggleStudent(id, s) {
    confirmAction(s ? 'Deactivate this student?' : 'Activate this student?', '/admin/users/students/toggle/' + id, {}, () => location.reload());
}

$('#studentForm').on('submit', function(e) {
    e.preventDefault();
    var d = {};
    $(this).serializeArray().forEach(f => d[f.name] = f.value);
    ajaxPost('/admin/users/students/save', d, () => {
        bootstrap.Modal.getInstance('#studentModal').hide();
        location.reload();
    });
});

$('#importForm').on('submit', function(e) {
    e.preventDefault();
    var fileInput = document.getElementById ? document.querySelector('#importForm input[type=file]') : null;
    if (!fileInput || !fileInput.files.length) {
        Swal.fire({icon:'warning', title:'Required', text:'Please select a CSV file.'});
        return;
    }
    var sessionId = $('#importForm select[name=session_id]').val();
    if (!sessionId) {
        Swal.fire({icon:'warning', title:'Required', text:'Please select an academic session.'});
        return;
    }
    var fd = new FormData();
    fd.append('import_file', fileInput.files[0]);
    fd.append('session_id', sessionId);
    fd.append('<?= csrf_token() ?>', CSRF);
    showLoader();
    $.ajax({
        url: '/admin/users/students/import',
        type: 'POST',
        data: fd,
        processData: false,
        contentType: false,
        timeout: 120000,
        success: function(r) {
            if (r.csrf_hash) CSRF = r.csrf_hash;
            hideLoader();
            // Auto-download error CSV if any rows failed
            if (r.data && r.data.error_csv) {
                var blob = new Blob([r.data.error_csv], {type: 'text/csv'});
                var url  = URL.createObjectURL(blob);
                var a    = document.createElement('a');
                a.href = url; a.download = 'import_errors.csv'; a.click();
                URL.revokeObjectURL(url);
            }
            var msg = r.message;
            if (r.data && r.data.error_count > 0) {
                msg += '\n\n' + r.data.error_count + ' row(s) failed — downloading import_errors.csv';
            }
            Swal.fire({
                icon: (r.data && r.data.created > 0) ? 'success' : 'error',
                title: (r.data && r.data.created > 0) ? 'Import Complete' : 'Import Failed',
                text: msg
            });
            if (r.data && r.data.created > 0) {
                bootstrap.Modal.getInstance('#importModal').hide();
                setTimeout(() => location.reload(), 2500);
            }
        },
        error: function(xhr, status, error) {
            hideLoader();
            var msg = 'Upload failed.';
            if (status === 'timeout') msg = 'Upload timed out. Try a smaller file.';
            else if (xhr.status === 413) msg = 'File too large. Reduce file size and try again.';
            else if (xhr.status === 419) msg = 'Session expired. Please refresh the page and try again.';
            else if (xhr.responseText) {
                try {
                    var r = JSON.parse(xhr.responseText);
                    msg = r.message || msg;
                } catch(e) {}
            }
            Swal.fire({icon: 'error', title: 'Upload Error', text: msg});
        }
    });
});
</script>
<?= $this->endSection() ?>