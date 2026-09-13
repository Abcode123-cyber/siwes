<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/admin_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="d-flex align-items-center gap-2 mb-3">
  <a href="/admin/activities" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i>Back</a>
  <h5 class="mb-0 flex-grow-1">Work Categories</h5>
  <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#catModal" onclick="resetForm()"><i class="fas fa-plus me-1"></i>Add Category</button>
</div>
<div class="card">
  <div class="table-responsive">
    <table class="table table-hover mb-0" data-table>
      <thead><tr><th>#</th><th>Category Name</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
      <?php foreach($categories as $i=>$c): ?>
      <tr>
        <td><?= $i+1 ?></td>
        <td class="fw-semibold"><?= esc($c['name']) ?></td>
        <td><span class="badge <?= $c['status']?'badge-active':'badge-inactive' ?>"><?= $c['status']?'Active':'Inactive' ?></span></td>
        <td>
          <button class="btn btn-sm btn-outline-primary me-1" onclick="editCat(<?= htmlspecialchars(json_encode($c)) ?>)"><i class="fas fa-edit"></i></button>
          <button class="btn btn-sm <?= $c['status']?'btn-outline-warning':'btn-outline-success' ?>" onclick="toggleCat(<?= $c['id'] ?>,<?= $c['status'] ?>)"><i class="fas fa-<?= $c['status']?'ban':'check' ?>"></i></button>
        </td>
      </tr>
      <?php endforeach ?>
      </tbody>
    </table>
  </div>
</div>
<div class="modal fade" id="catModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title">Work Category</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <form id="catForm"><?= csrf_field() ?><input type="hidden" name="id" id="catId">
    <div class="modal-body"><label class="form-label fw-semibold">Category Name *</label><input type="text" class="form-control" name="name" id="catName" required></div>
    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Save</button></div>
  </form>
</div></div></div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
function resetForm(){$('#catId,#catName').val('');}
function editCat(c){$('#catId').val(c.id);$('#catName').val(c.name);new bootstrap.Modal('#catModal').show();}
function toggleCat(id,s){confirmAction(s?'Deactivate?':'Activate?','/admin/activities/categories/toggle/'+id,{},()=>location.reload());}
$('#catForm').on('submit',function(e){e.preventDefault();var d={};$(this).serializeArray().forEach(f=>d[f.name]=f.value);ajaxPost('/admin/activities/categories/save',d,()=>{bootstrap.Modal.getInstance('#catModal').hide();location.reload();});});
</script>
<?= $this->endSection() ?>