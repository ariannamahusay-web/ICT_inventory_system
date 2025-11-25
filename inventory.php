<?php
$pageTitle = 'Inventory';
include 'header.php';
include 'db_connect.php';

// 🔹 Initialize filters
$brand = $_GET['brand'] ?? '';
$office = $_GET['office'] ?? '';
$status = $_GET['status'] ?? '';
$date_sort = $_GET['date_sort'] ?? 'desc';

// 🔹 Build SQL safely
$sql = "SELECT * FROM equipment WHERE 1";
if ($brand) $sql .= " AND brand = '$brand'";
if ($office) $sql .= " AND office = '$office'";
if ($status) $sql .= " AND status = '$status'";
$sql .= " ORDER BY acquisition_date " . ($date_sort === 'asc' ? 'ASC' : 'DESC');

$result = $conn->query($sql);
?>

<!-- ✅ SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if (isset($_GET['deleted'])): ?>
<script>
Swal.fire({
  icon: 'success',
  title: 'Deleted!',
  text: 'The item has been successfully removed.',
  showConfirmButton: false,
  timer: 1500
});
</script>
<?php endif; ?>

<?php if (isset($_GET['transferred'])): ?>
<script>
Swal.fire({
  icon: 'success',
  title: 'Equipment Transferred!',
  text: 'The item has been successfully transferred to a new office.',
  showConfirmButton: false,
  timer: 1800
});
</script>
<?php endif; ?>

<div class="container mt-4">
  <div class="card shadow-sm p-4">
    <h6 class="fw-semibold mb-3 text-secondary">
      <i class="bi bi-funnel me-1"></i> Filters
    </h6>

    <form method="GET" class="row g-3 align-items-end" id="filterForm">
      <!-- Brand Filter -->
      <div class="col-md-3">
        <label class="form-label fw-semibold">Brand</label>
        <select name="brand" class="form-select auto-submit">
          <option value="">All Brands</option>
          <?php
          $brands = $conn->query("SELECT DISTINCT brand FROM equipment ORDER BY brand ASC");
          while ($b = $brands->fetch_assoc()) {
            $selected = ($b['brand'] == $brand) ? 'selected' : '';
            echo "<option value='{$b['brand']}' $selected>{$b['brand']}</option>";
          }
          ?>
        </select>
      </div>

      <!-- Office Filter -->
      <div class="col-md-3">
        <label class="form-label fw-semibold">Office</label>
        <select name="office" class="form-select auto-submit">
          <option value="">All Offices</option>
          <?php
          $offices = $conn->query("SELECT DISTINCT office FROM equipment ORDER BY office ASC");
          while ($o = $offices->fetch_assoc()) {
            $selected = ($o['office'] == $office) ? 'selected' : '';
            echo "<option value='{$o['office']}' $selected>{$o['office']}</option>";
          }
          ?>
        </select>
      </div>

      <!-- Status Filter -->
      <div class="col-md-3">
        <label class="form-label fw-semibold">Status</label>
        <select name="status" class="form-select auto-submit">
          <option value="">All Status</option>

          <?php
          $statuses = $conn->query("SELECT DISTINCT status FROM equipment ORDER BY status ASC");
          while ($s = $statuses->fetch_assoc()) {
            $selected = ($s['status'] == $status) ? 'selected' : '';
            echo "<option value='{$s['status']}' $selected>{$s['status']}</option>";
          }
          ?>
        </select>
      </div>

      <!-- Sort by Date -->
      <div class="col-md-3">
        <label class="form-label fw-semibold">Sort by Date</label>
        <select name="date_sort" class="form-select auto-submit">
          <option value="desc" <?= $date_sort === 'desc' ? 'selected' : '' ?>>Newest to Oldest</option>
          <option value="asc" <?= $date_sort === 'asc' ? 'selected' : '' ?>>Oldest to Newest</option>
        </select>
      </div>
    </form>
  </div>
</div>

<!-- ✅ Table -->
<div class="container mt-4">
  <div class="card shadow-sm">
    <div class="card-body">
      <table class="table table-hover align-middle">
        <thead class="thead-green text-center">
          <tr>
            <th>No.</th>
            <th>Serial No.</th>
            <th>Item Name</th>
            <th>Model</th>
            <th>Brand</th>
            <th>Office</th>
            <th>Status</th>
            <th>Acquisition Cost</th>
            <th>Acquisition Date</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
              echo "
              <tr>
                <td>{$no}</td>
                <td>{$row['serial_no']}</td>
                <td>{$row['item_name']}</td>
                <td>{$row['model']}</td>
                <td>{$row['brand']}</td>
                <td>{$row['office']}</td>
                <td class='text-center'>
                  <span class='status-text " . strtolower($row['status']) . "'>{$row['status']}</span>
                </td>
                <td>₱" . number_format($row['acquisition_cost'], 2) . "</td>
                <td>{$row['acquisition_date']}</td>
                <td class='text-center'>
                  <div class='d-flex justify-content-center gap-2'>
                    <button class='btn btn-success btn-sm edit-btn' data-id='{$row['id']}'>
                      <i class='bi bi-pencil-square'></i> Edit
                    </button>
                    <button class='btn btn-danger btn-sm delete-btn' data-id='{$row['id']}'>
                      <i class='bi bi-trash'></i> Delete
                    </button>
                  </div>
                </td>
              </tr>";
              $no++;
            }
          } else {
            echo "<tr><td colspan='10' class='text-center text-muted'>No records found.</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- ✅ Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content shadow-lg border-0 rounded-3">
      <div class="modal-header bg-success text-white py-3 px-4 rounded-top">
        <h5 class="modal-title fw-bold">
          <i class="bi bi-pencil-square me-2"></i> Edit Equipment Details
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <form id="editForm">
        <div class="modal-body px-4 py-4">
          <input type="hidden" name="id" id="edit-id">

          <div class="row g-3">
            <div class="col-12">
              <label class="form-label fw-semibold">Serial No.</label>
              <input type="text" class="form-control" name="serial_no" id="edit-serial" required>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold">Item Name</label>
              <input type="text" class="form-control" name="item_name" id="edit-name" required>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold">Model</label>
              <input type="text" class="form-control" name="model" id="edit-model" required>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold">Brand</label>
              <input type="text" class="form-control" name="brand" id="edit-brand" required>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold">Office</label>
              <input type="text" class="form-control" name="office" id="edit-office" required>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold">Status</label>
              <select class="form-select" name="status" id="edit-status" required>
                <option>Select Option</option>
                <option value="WORKING">WORKING</option>
                <option value="DAMAGED">DAMAGED</option>
                
              </select>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold">Acquisition Cost</label>
              <input type="number" step="0.01" class="form-control" name="acquisition_cost" id="edit-cost" required>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold">Acquisition Date</label>
              <input type="date" class="form-control" name="acquisition_date" id="edit-date" required>
            </div>
          </div>
        </div>

        <div class="modal-footer border-0 px-4 pb-4 pt-2 d-flex justify-content-end">
          <button type="submit" class="btn btn-success px-4">
            <i class="bi bi-save2 me-1"></i> Save Changes
          </button>
          <button type="button" class="btn btn-outline-secondary px-4" data-dismiss="modal">
            <i class="bi bi-x-circle me-1"></i> Cancel
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ✅ Scripts -->
<script>
document.querySelectorAll('.auto-submit').forEach(select => {
  select.addEventListener('change', () => document.getElementById('filterForm').submit());
});

// Delete Confirmation
document.querySelectorAll('.delete-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    const id = btn.getAttribute('data-id');
    Swal.fire({
      title: 'Are you sure?',
      text: 'This item will be permanently deleted!',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: 'Yes, delete it!'
    }).then(result => {
      if (result.isConfirmed) window.location.href = 'delete_item.php?id=' + id;
    });
  });
});

// Edit Modal
document.querySelectorAll('.edit-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    const id = btn.dataset.id;
    fetch('get_item.php?id=' + id)
      .then(res => res.json())
      .then(data => {
        if (!data.id) {
          Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to load item data!' });
          return;
        }
        document.getElementById('edit-id').value = data.id;
        document.getElementById('edit-serial').value = data.serial_no;
        document.getElementById('edit-name').value = data.item_name;
        document.getElementById('edit-model').value = data.model;
        document.getElementById('edit-brand').value = data.brand;
        document.getElementById('edit-office').value = data.office;
        document.getElementById('edit-status').value = data.status;
        document.getElementById('edit-cost').value = data.acquisition_cost;
        document.getElementById('edit-date').value = data.acquisition_date;

        new bootstrap.Modal(document.getElementById('editModal')).show();
        
      })
      .catch(() => Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to connect to server!' }));
  });
});

// Save Changes Confirmation
document.getElementById('editForm').addEventListener('submit', e => {
  e.preventDefault();
  Swal.fire({
    title: 'Save Changes?',
    text: 'Do you want to update this item?',
    icon: 'question',
    showCancelButton: true,
    confirmButtonColor: '#198754',
    cancelButtonColor: '#6c757d',
    confirmButtonText: 'Yes, save it!'
  }).then(result => {
    if (result.isConfirmed) {
      fetch('update_item.php', { method: 'POST', body: new FormData(e.target) })
        .then(() => Swal.fire({
          icon: 'success',
          title: 'Updated!',
          text: 'Item details have been updated successfully.',
          showConfirmButton: false,
          timer: 1500
        }).then(() => location.reload()));
    }
  });
});
</script>

<style>
.thead-green { background: #008979; color: #fff; }
.status-text.working { color: green;font-weight:600; }
.status-text.damaged { color: red; font-weight:600;}
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php include 'footer.php'; ?>
