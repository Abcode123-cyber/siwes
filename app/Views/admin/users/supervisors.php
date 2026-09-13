<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/admin_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>

<div class="card mb-3">
  <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <span><i class="fas fa-user-check me-2"></i>Institute Supervisors (<?= count($supervisors) ?>)</span>
    <div class="d-flex gap-2">
      <button class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#importModal">
        <i class="fas fa-file-csv me-1"></i>Import CSV
      </button>
      <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#supModal" onclick="resetForm()">
        <i class="fas fa-plus me-1"></i>Add Supervisor
      </button>
    </div>
  </div>
  <div class="table-responsive">
    <table class="table table-hover mb-0" data-table>
      <thead>
        <tr><th>#</th><th>Full Name</th><th>Staff No</th><th>Email</th><th>Phone</th><th>Status</th><th>Action</th></tr>
      </thead>
      <tbody>
      <?php foreach($supervisors as $i => $s): ?>
      <tr>
        <td><?= $i+1 ?></td>
        <td class="fw-semibold"><?= esc($s['full_name']) ?></td>
        <td class="text-primary fw-bold"><?= esc($s['staff_no'] ?? '--') ?></td>
        <td><?= esc($s['email']) ?></td>
        <td><?= esc($s['phone'] ?? '--') ?></td>
        <td><span class="badge <?= $s['status'] ? 'badge-active' : 'badge-inactive' ?>"><?= $s['status'] ? 'Active' : 'Inactive' ?></span></td>
        <td>
          <button class="btn btn-sm btn-outline-primary me-1" onclick="editSup(<?= htmlspecialchars(json_encode($s)) ?>)"><i class="fas fa-edit"></i></button>
          <button class="btn btn-sm <?= $s['status'] ? 'btn-outline-warning' : 'btn-outline-success' ?>" onclick="toggleSup(<?= $s['id'] ?>,<?= $s['status'] ?>)">
            <i class="fas fa-<?= $s['status'] ? 'ban' : 'check' ?>"></i>
          </button>
        </td>
      </tr>
      <?php endforeach ?>
      <?php if(empty($supervisors)): ?>
      <tr><td colspan="7" class="text-center text-muted py-4"><i class="fas fa-user-check fa-2x mb-2 d-block"></i>No supervisors yet.</td></tr>
      <?php endif ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="supModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
  <div class="modal-header">
    <h5 class="modal-title"><i class="fas fa-user-check me-2"></i>Supervisor Details</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
  </div>
  <form id="supForm"><?= csrf_field() ?><input type="hidden" name="id" id="supId">
    <div class="modal-body">
      <div class="mb-3">
        <label class="form-label fw-semibold">Full Name *</label>
        <input type="text" class="form-control" name="full_name" id="supName" required>
      </div>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label fw-semibold">Staff Number / Reg No *</label>
          <input type="text" class="form-control" name="staff_no" id="supStaff" required placeholder="e.g. STAFF/001">
          <div class="form-text">Must be unique across all supervisors.</div>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label fw-semibold">Phone</label>
          <input type="text" class="form-control" name="phone" id="supPhone">
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label fw-semibold">Email *</label>
        <input type="email" class="form-control" name="email" id="supEmail" required>
        <div class="form-text">Must be unique across all supervisors.</div>
      </div>
      <div class="alert alert-info py-2" style="font-size:.82rem" id="supPwdHint">
        <i class="fas fa-info-circle me-1"></i>Default password: <strong>Sup@12345</strong>
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Save</button>
    </div>
  </form>
</div></div></div>

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
  <div class="modal-header">
    <h5 class="modal-title"><i class="fas fa-file-csv me-2"></i>Import Supervisors (CSV)</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
  </div>
  <form id="importForm" enctype="multipart/form-data"><?= csrf_field() ?>
    <div class="modal-body">
      <div class="mb-3">
        <a href="/admin/users/supervisors/download-template" class="btn btn-outline-primary btn-sm">
          <i class="fas fa-download me-1"></i>Download CSV Template
        </a>
      </div>
      <div class="alert alert-info py-2" style="font-size:.82rem">
        <i class="fas fa-info-circle me-1"></i>
        CSV columns: <strong>full_name, staff_no, email, phone</strong><br>
        <strong>staff_no</strong> and <strong>email</strong> must be unique. Duplicate rows will be skipped with errors returned in a downloadable CSV.
      </div>
      <div class="mb-3">
        <label class="form-label fw-semibold">CSV File *</label>
        <input type="file" class="form-control" name="import_file" accept=".csv" required>
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      <button type="submit" class="btn btn-success"><i class="fas fa-upload me-1"></i>Import</button>
    </div>
  </form>
</div></div></div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
function resetForm() {
    $('#supId,#supName,#supStaff,#supPhone,#supEmail').val('');
    $('#supPwdHint').show();
    // Staff no required on add
    $('#supStaff').prop('required', true);
}

function editSup(s) {
    $('#supId').val(s.id);
    $('#supName').val(s.full_name);
    $('#supStaff').val(s.staff_no || '');
    $('#supPhone').val(s.phone || '');
    $('#supEmail').val(s.email);
    $('#supPwdHint').hide();
    new bootstrap.Modal('#supModal').show();
}

function toggleSup(id, s) {
    confirmAction(s ? 'Deactivate this supervisor?' : 'Activate this supervisor?', '/admin/users/supervisors/toggle/' + id, {}, () => location.reload());
}

$('#supForm').on('submit', function(e) {
    e.preventDefault();
    var d = {};
    $(this).serializeArray().forEach(f => d[f.name] = f.value);
    ajaxPost('/admin/users/supervisors/save', d, () => {
        bootstrap.Modal.getInstance('#supModal').hide();
        location.reload();
    });
});

$('#importForm').on('submit', function(e) {
    e.preventDefault();
    var fd = new FormData(this);
    fd.append('<?= csrf_token() ?>', CSRF);
    showLoader();
    $.ajax({
        url: '/admin/users/supervisors/import',
        type: 'POST',
        data: fd,
        processData: false,
        contentType: false,
        timeout: 120000,
        success: function(r) {
            if (r.csrf_hash) CSRF = r.csrf_hash;
            hideLoader();
            // Auto-download error CSV
            if (r.data && r.data.error_csv) {
                var blob = new Blob([r.data.error_csv], {type: 'text/csv'});
                var url  = URL.createObjectURL(blob);
                var a    = document.createElement('a');
                a.href = url; a.download = 'supervisor_import_errors.csv'; a.click();
                URL.revokeObjectURL(url);
            }
            var msg = r.message;
            if (r.data && r.data.error_count > 0)
                msg += '\n\n' + r.data.error_count + ' row(s) failed — downloading supervisor_import_errors.csv';
            Swal.fire({
                icon:  r.data && r.data.created > 0 ? 'success' : 'error',
                title: r.data && r.data.created > 0 ? 'Import Complete' : 'Import Failed',
                text:  msg
            });
            if (r.data && r.data.created > 0) {
                bootstrap.Modal.getInstance('#importModal').hide();
                setTimeout(() => location.reload(), 2500);
            }
        },
        error: function(xhr, status) {
            hideLoader();
            var msg = 'Upload failed.';
            if (status === 'timeout') msg = 'Upload timed out. Try a smaller file.';
            else if (xhr.status === 413) msg = 'File too large.';
            else if (xhr.status === 419) msg = 'Session expired. Refresh the page and try again.';
            Swal.fire({icon: 'error', title: 'Upload Error', text: msg});
        }
    });
});
</script>
<?= $this->endSection() ?>