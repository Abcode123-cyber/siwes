<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/admin_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span><i class="fas fa-building me-2"></i>Organizations</span>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#orgModal" onclick="resetOrgForm()">
      <i class="fas fa-plus me-1"></i>Add Organization
    </button>
  </div>
  <div class="table-responsive">
    <table class="table table-hover mb-0" data-table>
      <thead><tr><th>#</th><th>Organization Name</th><th>Department</th><th>Contact</th><th>Email</th><th>Phone</th><th>Location</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
      <?php foreach($organizations as $i=>$o): ?>
      <tr>
        <td><?= $i+1 ?></td>
        <td class="fw-semibold"><?= esc($o['organization_name']) ?></td>
        <td><?= esc($o['department_name']??'--') ?></td>
        <td><?= esc($o['contact_person']??'--') ?></td>
        <td><?= esc($o['email']??'--') ?></td>
        <td><?= esc($o['phone']??'--') ?></td>
        <td>
          <?php if(!empty($o['latitude']) && !empty($o['longitude'])): ?>
          <span class="badge badge-approved"><i class="fas fa-map-marker-alt me-1"></i>Set</span>
          <?php else: ?>
          <span class="badge badge-inactive">Not Set</span>
          <?php endif ?>
        </td>
        <td><span class="badge <?= $o['status']?'badge-active':'badge-inactive' ?>"><?= $o['status']?'Active':'Inactive' ?></span></td>
        <td><button class="btn btn-sm btn-outline-primary" onclick="editOrgForm(<?= htmlspecialchars(json_encode($o)) ?>)"><i class="fas fa-edit"></i></button></td>
      </tr>
      <?php endforeach ?>
      <?php if(empty($organizations)): ?>
      <tr><td colspan="9" class="text-center text-muted py-4"><i class="fas fa-building fa-2x mb-2 d-block"></i>No organizations yet.</td></tr>
      <?php endif ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Organization Modal -->
<div class="modal fade" id="orgModal" tabindex="-1"><div class="modal-dialog modal-xl"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title"><i class="fas fa-building me-2"></i>Organization Details</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <form id="orgForm"><?= csrf_field() ?><input type="hidden" name="id" id="orgId">
    <div class="modal-body">
      <div class="row">
        <div class="col-md-8 mb-3">
          <label class="form-label fw-semibold">Organization Name *</label>
          <input type="text" class="form-control" name="organization_name" id="orgName" required>
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label fw-semibold">Department</label>
          <select class="form-select select2" name="department_id" id="orgDept">
            <option value="">Select Department</option>
            <?php foreach($departments as $d): ?>
            <option value="<?= $d['id'] ?>"><?= esc($d['name']) ?></option>
            <?php endforeach ?>
          </select>
        </div>
        <div class="col-md-5 mb-3">
          <label class="form-label fw-semibold">Contact Person</label>
          <input type="text" class="form-control" name="contact_person" id="orgContact">
        </div>
        <div class="col-md-3 mb-3">
          <label class="form-label fw-semibold">Phone</label>
          <input type="text" class="form-control" name="phone" id="orgPhone">
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label fw-semibold">Email</label>
          <input type="email" class="form-control" name="email" id="orgEmail">
        </div>
        <div class="col-12 mb-3">
          <label class="form-label fw-semibold">Address</label>
          <textarea class="form-control" name="address" id="orgAddress" rows="2" placeholder="Organization address"></textarea>
        </div>
      </div>

      <label class="form-label fw-semibold">Location on Map</label>
      <?= view('partials/map_picker', ['mapPickerId' => 'org', 'mapHeight' => '300px']) ?>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      <button type="submit" class="btn btn-primary" id="saveOrgBtn"><i class="fas fa-save me-1"></i>Save Organization</button>
    </div>
  </form>
</div></div></div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
$('#orgModal').on('shown.bs.modal', function() {
    if (window['mapInit_org']) {
        window['mapInit_org']($('#orgLat').val(), $('#orgLng').val());
    }
    if ($('#orgLat').val() && $('#orgLng').val()) {
        mapReverseGeocode_org(parseFloat($('#orgLat').val()), parseFloat($('#orgLng').val()));
    }
});

$('#orgModal').on('hidden.bs.modal', function() {
    mapResetLinkPanel_org();
});

function resetOrgForm() {
    $('#orgId,#orgName,#orgContact,#orgPhone,#orgEmail,#orgAddress,#orgLat,#orgLng').val('');
    $('#orgDept').val('').trigger('change');
    $('#orgMapAddress').text('Click map or search to set location');
    $('#orgMapSearch').val('');
    $('#saveOrgBtn').html('<i class="fas fa-save me-1"></i>Save Organization');
    mapDisableGenLink_org();
    mapResetLinkPanel_org();
}

function editOrgForm(o) {
    $('#orgId').val(o.id);
    $('#orgName').val(o.organization_name);
    $('#orgDept').val(o.department_id||'').trigger('change');
    $('#orgContact').val(o.contact_person||'');
    $('#orgPhone').val(o.phone||'');
    $('#orgEmail').val(o.email||'');
    $('#orgAddress').val(o.address||'');
    $('#orgLat').val(o.latitude||'');
    $('#orgLng').val(o.longitude||'');
    $('#orgMapSearch').val('');
    $('#saveOrgBtn').html('<i class="fas fa-save me-1"></i>Save Organization');
    mapEnableGenLink_org();
    mapResetLinkPanel_org();
    new bootstrap.Modal('#orgModal').show();
}

$('#orgForm').on('submit', function(e) {
    e.preventDefault();
    var d = {}; $(this).serializeArray().forEach(f => d[f.name] = f.value);
    ajaxPost('/admin/siwes/organizations/save', d, function(r) {
        if (r.data && r.data.id) {
            $('#orgId').val(r.data.id);
            mapEnableGenLink_org();
            $('#saveOrgBtn').html('<i class="fas fa-check me-1"></i>Saved — Update or Generate Link');
        } else {
            mapResetLinkPanel_org();
            bootstrap.Modal.getInstance('#orgModal').hide();
            location.reload();
        }
    });
});
</script>
<?= $this->endSection() ?>