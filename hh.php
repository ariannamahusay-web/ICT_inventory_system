<?php 
session_start();
include 'db_connect.php';
$pageTitle = 'QR Code Scanner';
include 'header.php';
?>

<!-- ✅ SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- ✅ QR Scanner Library -->
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

<?php if (isset($_GET['success'])): ?>
<script>
Swal.fire({
  icon: 'success',
  title: 'Scanned Item Saved!',
  showConfirmButton: false,
  timer: 1500
});
</script>
<?php endif; ?>

<div class="container my-4 d-flex flex-column align-items-center">

  <!-- 🔹 QR Scanner Card -->
  <div class="card shadow border-0 mb-4" style="max-width: 800px; width: 100%;">
    <div class="card-header bg-success text-white text-center fw-semibold py-2">
      <i class="bi bi-qr-code-scan me-1"></i> QR Code Scanner
    </div>
    <div class="card-body text-center p-3">
      <div id="reader" class="mx-auto" style="width:100%; max-width:320px;"></div>
      <p class="text-muted mt-3 small">📷 Please allow camera access to scan QR codes.</p>
    </div>
  </div>

  <!-- 🔹 Scan Result Form Card -->
  <div class="card shadow border-0 mb-4" style="max-width: 800px; width: 100%;">
    <div class="card-header bg-success text-white fw-semibold py-2">
      <i class="bi bi-info-circle me-1"></i> Scanned Item Details
    </div>
    <form method="POST" action="save_scan.php" class="p-3">

      <div class="mb-2">
        <label for="serial_no" class="form-label fw-semibold">Serial No.</label>
        <input type="text" id="serial_no" name="serial_no" class="form-control" readonly required>
      </div>

      <div class="mb-2">
        <label for="item_name" class="form-label fw-semibold">Item Name</label>
        <input type="text" id="item_name" name="item_name" class="form-control" readonly required>
      </div>

      <div class="mb-2">
        <label for="model" class="form-label fw-semibold">Model</label>
        <input type="text" id="model" name="model" class="form-control" required>
      </div>

      <div class="mb-2">
        <label for="brand" class="form-label fw-semibold">Brand</label>
        <select id="brand" name="brand" class="form-select" required>
          <option value="">Select Brand</option>
          <option>DELL</option>
          <option>ACER</option>
          <option>HP</option>
          <option>LENOVO</option>
          <option>ASUS</option>
          <option>APPLE</option>
        </select>
      </div>

      <div class="mb-2">
        <label for="office" class="form-label fw-semibold">Office/Department</label>
        <select id="office" name="office" class="form-select" required>
          <option value="">Select Office</option>
          <option>ADMIN</option>
          <option>LAB 1</option>
          <option>LAB 2</option>
          <option>CLINIC</option>
          <option>LIBRARY</option>
          <option>REGISTRAR</option>
          <option>HR</option>
          <option>CONFERENCE</option>
          <option>CCS FACULTY</option>
          <option>CASHIER</option>
          <option>SECURITY</option>
        </select>
      </div>

      <div class="mb-2">
        <label for="status" class="form-label fw-semibold">Status</label>
        <select name="status" id="status" class="form-select" required>
          <option value="Available">Available</option>
          <option value="Damaged">Damaged</option>
        </select>
      </div>

      <div class="mb-2">
        <label for="acquisition_cost" class="form-label fw-semibold">Acquisition Cost (₱)</label>
        <input type="number" id="acquisition_cost" name="acquisition_cost" class="form-control" min="0" required>
      </div>

      <div class="mb-3">
        <label for="acquisition_date" class="form-label fw-semibold">Acquisition Date</label>
        <input type="date" id="acquisition_date" name="acquisition_date" class="form-control" required>
      </div>

      <div class="d-grid mt-3">
        <button type="submit" class="btn btn-success fw-semibold py-2">
          <i class="bi bi-save me-1"></i> Save to Database
        </button>
      </div>

    </form>
  </div>

</div>

<script>
// ✅ QR Code Scanning Function
function onScanSuccess(decodedText, decodedResult) {
  console.log(`Scanned: ${decodedText}`);
  document.getElementById('serial_no').value = decodedText;

  fetch('fetch_item.php?serial_no=' + decodedText)
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        document.getElementById('item_name').value = data.item_name;
      } else {
        Swal.fire({
          icon: 'warning',
          title: 'Item not found!',
          text: 'You can manually add details.',
          timer: 1800,
          showConfirmButton: false
        });
      }
    });
}

let html5QrcodeScanner = new Html5QrcodeScanner(
  "reader",
  { fps: 10, qrbox: { width: 250, height: 250 } },
  false
);
html5QrcodeScanner.render(onScanSuccess);
</script>

<style>
body {
  background-color: #f8f9fa;
  overflow-x: hidden;
}
.navbar-brand {
  font-weight: bold;
  color: #008979 !important;
}
.card {
  border-radius: 12px;
}
.card-header {
  border-top-left-radius: 12px !important;
  border-top-right-radius: 12px !important;
}
.btn-success {
  background-color: #008979;
  border: none;
}
.btn-success:hover {
  background-color: #007465;
}
.form-control, .form-select {
  font-size: 0.95rem;
  padding: 8px 10px;
}
#reader {
  width: 100%;
  max-width: 320px;
  margin: 0 auto;
}
@media (max-width: 768px) {
  .container {
    padding: 0 10px;
  }
  #reader {
    max-width: 280px;
  }
}
@media (max-width: 576px) {
  #reader {
    max-width: 240px;
  }
}
</style>

<?php include 'footer.php'; ?>
