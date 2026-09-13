<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/coordinator_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>

<!-- Summary -->
<div class="row g-3 mb-4">
  <?php
  $pending  = count(array_filter($requests, fn($r) => $r['status'] === 'Pending'));
  $approved = count(array_filter($requests, fn($r) => $r['status'] === 'Approved'));
  $rejected = count(array_filter($requests, fn($r) => $r['status'] === 'Rejected'));
  foreach([
    ['Total Requests','inbox',count($requests),'#dbeafe','#1e40af'],
    ['Pending','clock',$pending,'#fef3c7','#92400e'],
    ['Approved','check-circle',$approved,'#d1fae5','#065f46'],
    ['Rejected','times-circle',$rejected,'#fee2e2','#991b1b'],
  ] as $c): ?>
  <div class="col-6 col-md-3">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:<?= $c[3] ?>;color:<?= $c[4] ?>"><i class="fas fa-<?= $c[1] ?>"></i></div>
      <div><div class="stat-number"><?= $c[2] ?></div><p class="stat-label"><?= $c[0] ?></p></div>
    </div>
  </div>
  <?php endforeach ?>
</div>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span><i class="fas fa-inbox me-2"></i>Organization Requests</span>
    <a href="/coordinator/organizations" class="btn btn-outline-primary btn-sm"><i class="fas fa-building me-1"></i>All Organizations</a>
  </div>
  <div class="table-responsive">
    <table class="table table-hover mb-0" data-table>
      <thead>
        <tr><th>#</th><th>Student</th><th>Matric No</th><th>Organization</th><th>Contact</th><th>Location</th><th>Status</th><th>Submitted</th><th>Action</th></tr>
      </thead>
      <tbody>
      <?php foreach($requests as $i => $r): ?>
      <tr>
        <td><?= $i+1 ?></td>
        <td class="fw-semibold"><?= esc($r['surname'].' '.$r['first_name']) ?></td>
        <td class="text-primary"><?= esc($r['matric_no']) ?></td>
        <td><?= esc($r['organization_name']) ?></td>
        <td style="font-size:.83rem"><?= esc($r['contact_person']??'--') ?></td>
        <td>
          <?php if($r['latitude'] && $r['longitude']): ?>
          <span class="badge badge-approved" style="font-size:.72rem"><i class="fas fa-map-marker-alt me-1"></i>Set</span>
          <?php else: ?>
          <span class="badge badge-inactive" style="font-size:.72rem">Not Set</span>
          <?php endif ?>
        </td>
        <td><span class="badge badge-<?= strtolower($r['status']) ?>"><?= $r['status'] ?></span></td>
        <td style="font-size:.82rem"><?= formatDate($r['created_at']) ?></td>
        <td>
          <div class="d-flex gap-1">
            <!-- View details button always shown -->
            <button class="btn btn-sm btn-outline-info" onclick="viewRequest(<?= $r['id'] ?>)" title="View Details"><i class="fas fa-eye"></i></button>
            <?php if($r['status'] === 'Pending'): ?>
            <button class="btn btn-sm btn-success" onclick="approveReq(<?= $r['id'] ?>)" title="Approve"><i class="fas fa-check"></i></button>
            <button class="btn btn-sm btn-danger"  onclick="rejectReq(<?= $r['id'] ?>)"  title="Reject"><i class="fas fa-times"></i></button>
            <?php else: ?>
            <span class="text-muted" style="font-size:.79rem;line-height:2"><?= $r['remarks'] ? esc(mb_strimwidth($r['remarks'],0,30,'...')) : 'Processed' ?></span>
            <?php endif ?>
          </div>
        </td>
      </tr>
      <?php endforeach ?>
      <?php if(empty($requests)): ?>
      <tr><td colspan="9" class="text-center text-muted py-4"><i class="fas fa-inbox fa-2x mb-2 d-block"></i>No organization requests yet.</td></tr>
      <?php endif ?>
      </tbody>
    </table>
  </div>
</div>

<!-- VIEW MODAL -->
<div class="modal fade" id="viewModal" tabindex="-1"><div class="modal-dialog modal-lg"><div class="modal-content">
  <div class="modal-header">
    <h5 class="modal-title"><i class="fas fa-building me-2"></i>Organization Request Details</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
  </div>
  <div class="modal-body" id="viewModalBody">
    <div class="text-center py-4"><div class="spinner-border text-primary"></div></div>
  </div>
  <div class="modal-footer" id="viewModalFooter">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
  </div>
</div></div></div>

<!-- REJECT MODAL -->
<div class="modal fade" id="rejectModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title text-danger"><i class="fas fa-times-circle me-2"></i>Reject Request</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body">
    <input type="hidden" id="rejectReqId">
    <div class="mb-3">
      <label class="form-label fw-semibold">Reason for Rejection <span class="text-danger">*</span></label>
      <textarea class="form-control" id="rejectRemarks" rows="3" placeholder="Provide a clear reason so the student knows what to correct..."></textarea>
    </div>
  </div>
  <div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
    <button type="button" class="btn btn-danger" onclick="doReject()"><i class="fas fa-times me-1"></i>Reject Request</button>
  </div>
</div></div></div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
var viewMap = null;
var currentViewId = null;

function viewRequest(id) {
    currentViewId = id;
    $('#viewModalBody').html('<div class="text-center py-4"><div class="spinner-border text-primary"></div></div>');
    $('#viewModalFooter').html('<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>');
    new bootstrap.Modal('#viewModal').show();

    $.get('/coordinator/organizations/requests/view/'+id, function(r) {
        if (!r.status) { $('#viewModalBody').html('<div class="alert alert-danger">'+r.message+'</div>'); return; }
        var d = r.data;
        var statusColor = {Pending:'#f59e0b', Approved:'#22c55e', Rejected:'#dc2626'}[d.status] || '#64748b';
        var statusBg    = {Pending:'#fef3c7', Approved:'#d1fae5', Rejected:'#fee2e2'}[d.status] || '#f1f5f9';

        var html = '<div class="row g-3">'

        // Student Info
        + '<div class="col-md-6">'
        + '<div class="p-3 bg-light rounded h-100">'
        + '<h6 class="fw-bold text-primary mb-3"><i class="fas fa-user-graduate me-2"></i>Student Information</h6>'
        + '<div class="mb-2"><small class="text-muted d-block" style="font-size:.72rem;text-transform:uppercase">Full Name</small><div class="fw-semibold">'+escHtml(d.surname+' '+d.first_name)+'</div></div>'
        + '<div class="mb-2"><small class="text-muted d-block" style="font-size:.72rem;text-transform:uppercase">Matric No</small><div class="fw-semibold text-primary">'+escHtml(d.matric_no)+'</div></div>'
        + '<div class="mb-2"><small class="text-muted d-block" style="font-size:.72rem;text-transform:uppercase">Department</small><div>'+escHtml(d.department_name||'--')+'</div></div>'
        + '<div class="mb-2"><small class="text-muted d-block" style="font-size:.72rem;text-transform:uppercase">Level</small><div>'+escHtml(d.level_name||'--')+'</div></div>'
        + (d.student_email ? '<div class="mb-2"><small class="text-muted d-block" style="font-size:.72rem;text-transform:uppercase">Email</small><div>'+escHtml(d.student_email)+'</div></div>' : '')
        + '</div></div>'

        // Organization Info
        + '<div class="col-md-6">'
        + '<div class="p-3 bg-light rounded h-100">'
        + '<h6 class="fw-bold text-primary mb-3"><i class="fas fa-building me-2"></i>Organization Details</h6>'
        + '<div class="mb-2"><small class="text-muted d-block" style="font-size:.72rem;text-transform:uppercase">Organization Name</small><div class="fw-semibold">'+escHtml(d.organization_name)+'</div></div>'
        + (d.contact_person ? '<div class="mb-2"><small class="text-muted d-block" style="font-size:.72rem;text-transform:uppercase">Contact Person</small><div>'+escHtml(d.contact_person)+'</div></div>' : '')
        + (d.phone  ? '<div class="mb-2"><small class="text-muted d-block" style="font-size:.72rem;text-transform:uppercase">Phone</small><div>'+escHtml(d.phone)+'</div></div>' : '')
        + (d.email  ? '<div class="mb-2"><small class="text-muted d-block" style="font-size:.72rem;text-transform:uppercase">Email</small><div>'+escHtml(d.email)+'</div></div>' : '')
        + (d.address? '<div class="mb-2"><small class="text-muted d-block" style="font-size:.72rem;text-transform:uppercase">Address</small><div>'+escHtml(d.address)+'</div></div>' : '')
        + '</div></div>'

        // Status + Submitted
        + '<div class="col-12">'
        + '<div class="d-flex align-items-center gap-3 p-3 rounded" style="background:'+statusBg+';border-left:4px solid '+statusColor+'">'
        + '<div><small class="text-muted d-block" style="font-size:.72rem;text-transform:uppercase">Status</small><span class="badge" style="background:'+statusColor+';font-size:.82rem">'+d.status+'</span></div>'
        + '<div><small class="text-muted d-block" style="font-size:.72rem;text-transform:uppercase">Submitted</small><div style="font-size:.85rem">'+escHtml(d.created_at)+'</div></div>'
        + (d.remarks ? '<div><small class="text-muted d-block" style="font-size:.72rem;text-transform:uppercase">Remarks</small><div style="font-size:.85rem;color:#dc2626">'+escHtml(d.remarks)+'</div></div>' : '')
        + '</div></div>';

        // Map if coordinates available
        if (d.latitude && d.longitude) {
            html += '<div class="col-12">'
            + '<div class="fw-semibold mb-2" style="font-size:.85rem"><i class="fas fa-map-marker-alt text-danger me-1"></i>Organization Location</div>'
            + '<div id="viewRequestMap" style="height:250px;border-radius:8px;border:1px solid #e2e8f0"></div>'
            + '</div>';
        } else {
            html += '<div class="col-12"><div class="p-2 rounded text-center text-muted" style="background:#f8fafc;border:1px solid #e2e8f0;font-size:.83rem"><i class="fas fa-map-marker-alt me-1"></i>No location coordinates provided</div></div>';
        }

        html += '</div>';
        $('#viewModalBody').html(html);

        // Show approve/reject buttons if pending
        if (d.status === 'Pending') {
            $('#viewModalFooter').html(
                '<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>'
                + '<button type="button" class="btn btn-danger" onclick="bootstrap.Modal.getInstance(\'#viewModal\').hide();rejectReq('+d.id+')"><i class="fas fa-times me-1"></i>Reject</button>'
                + '<button type="button" class="btn btn-success" onclick="approveFromView('+d.id+')"><i class="fas fa-check me-1"></i>Approve</button>'
            );
        }

        // Init map if coordinates exist
        if (d.latitude && d.longitude) {
            setTimeout(function() {
                if (viewMap) { viewMap.remove(); viewMap = null; }
                var la = parseFloat(d.latitude), ln = parseFloat(d.longitude);
                viewMap = L.map('viewRequestMap').setView([la,ln], 16);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {maxZoom:19, attribution:'© OpenStreetMap'}).addTo(viewMap);
                var icon = L.icon({
                    iconUrl:'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-red.png',
                    shadowUrl:'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
                    iconSize:[25,41], iconAnchor:[12,41]
                });
                L.marker([la,ln], {icon:icon}).addTo(viewMap)
                    .bindPopup('<strong>'+escHtml(d.organization_name)+'</strong>'+(d.address?'<br>'+escHtml(d.address):''))
                    .openPopup();
                viewMap.invalidateSize();
            }, 300);
        }

    }, 'json').fail(function() {
        $('#viewModalBody').html('<div class="alert alert-danger">Failed to load request details.</div>');
    });
}

function approveFromView(id) {
    Swal.fire({
        title: 'Approve Request?',
        text: 'This will approve the organization request and create the organization record.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#16a34a',
        confirmButtonText: 'Yes, Approve'
    }).then(function(result) {
        if (!result.isConfirmed) return;
        ajaxPost('/coordinator/organizations/requests/approve/'+id, {}, function() {
            bootstrap.Modal.getInstance('#viewModal').hide();
            location.reload();
        });
    });
}

function approveReq(id) {
    Swal.fire({
        title: 'Approve this request?',
        text: 'This will create the organization and notify the student.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#16a34a',
        confirmButtonText: 'Yes, Approve'
    }).then(function(result) {
        if (!result.isConfirmed) return;
        ajaxPost('/coordinator/organizations/requests/approve/'+id, {}, function() {
            location.reload();
        });
    });
}

function rejectReq(id) {
    $('#rejectReqId').val(id);
    $('#rejectRemarks').val('');
    new bootstrap.Modal('#rejectModal').show();
}

function doReject() {
    var id      = $('#rejectReqId').val();
    var remarks = $('#rejectRemarks').val().trim();
    if (!remarks) { Swal.fire({icon:'warning',title:'Required',text:'Please provide a reason for rejection.'}); return; }
    ajaxPost('/coordinator/organizations/requests/reject/'+id, {remarks:remarks}, function() {
        bootstrap.Modal.getInstance('#rejectModal').hide();
        location.reload();
    });
}

function escHtml(str) {
    if (!str) return '--';
    return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

// Clean up map when modal closes
$('#viewModal').on('hidden.bs.modal', function() {
    if (viewMap) { viewMap.remove(); viewMap = null; }
});
</script>
<?= $this->endSection() ?>