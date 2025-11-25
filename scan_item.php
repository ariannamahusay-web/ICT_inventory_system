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

<div class="container my-5 d-flex flex-column align-items-center">

  <!-- 🔹 QR Scanner Card -->
  <div class="card shadow-lg border-0 mb-5" style="max-width: 850px; width: 100%;">
    <div class="card-header bg-gradient text-white text-center fw-semibold py-3" style="background: linear-gradient(135deg, #008979, #00a18d);">
      <i class="bi bi-qr-code-scan me-2"></i> QR Code Scanner
    </div>
    <div class="card-body text-center position-relative bg-light p-4 rounded-bottom">

      <!-- ✅ QR Scanner View -->
      <div id="reader" class="mx-auto scanner-container"></div>

      <!-- 🔹 Animated Line Overlay -->
      <div class="scanner-overlay">
        <div class="scanner-line"></div>
      </div>

      <p class="text-secondary mt-4 small fst-italic">
        📷 Align the QR code within the frame to scan automatically.
      </p>
    </div>
  </div>

  <!-- 🔹 Scan Result Form Card -->
  <div class="card shadow-lg border-0" style="max-width: 850px; width: 100%;">
    <div class="card-header bg-gradient text-white fw-semibold py-3" style="background: linear-gradient(135deg, #008979, #00a18d);">
      <i class="bi bi-info-circle me-2"></i> Scanned Item Details
    </div>

    <form method="POST" action="save_scan.php" class="p-4 bg-white">

      <div class="row g-3">
        <div class="col-12">
          <label for="serial_no" class="form-label fw-semibold text-muted">Serial No.</label>
          <input type="text" id="serial_no" name="serial_no" class="form-control shadow-sm" readonly required>
        </div>

        <div class="col-12">
          <label for="item_name" class="form-label fw-semibold text-muted">Item Name</label>
          <input type="text" id="item_name" name="item_name" class="form-control shadow-sm" readonly required>
        </div>

        <div class="col-12">
          <label for="model" class="form-label fw-semibold text-muted">Model</label>
          <input type="text" id="model" name="model" class="form-control shadow-sm" readonly required>
        </div>

        <div class="col-12">
          <label for="brand" class="form-label fw-semibold text-muted">Brand</label>
          <input type="text" id="brand" name="brand" class="form-control shadow-sm" readonly required>
        </div>

        <div class="col-12">
          <label for="office" class="form-label fw-semibold text-muted">Office/Department</label>
          <input type="text" id="office" name="office" class="form-control shadow-sm" readonly required>
        </div>

        <div class="col-12">
          <label for="status" class="form-label fw-semibold text-muted">Status</label>
          <input type="text" id="status" name="status" class="form-control shadow-sm" readonly required>
        </div>

        <div class="col-12">
          <label for="acquisition_cost" class="form-label fw-semibold text-muted">Acquisition Cost (₱)</label>
          <input type="number" id="acquisition_cost" name="acquisition_cost" class="form-control shadow-sm" readonly required>
        </div>

        <div class="col-12">
          <label for="acquisition_date" class="form-label fw-semibold text-muted">Acquisition Date</label>
          <input type="date" id="acquisition_date" name="acquisition_date" class="form-control shadow-sm" readonly required>
        </div>
      </div>

      <div class="d-grid mt-4">
        <button type="submit" class="btn btn-success fw-semibold py-3 shadow-sm rounded-pill" style="background: linear-gradient(135deg, #008979, #00a18d); border: none;">
          <i class="bi bi-save me-2"></i> Save to Database
        </button>
      </div>

    </form>
  </div>

</div>

<script>
function onScanSuccess(decodedText, decodedResult) {
  console.log(`Scanned: ${decodedText}`);
  document.getElementById('serial_no').value = decodedText;

  fetch('fetch_item.php?serial_no=' + decodedText)
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        document.getElementById('item_name').value = data.item_name || '';
        document.getElementById('model').value = data.model || '';
        document.getElementById('brand').value = data.brand || '';
        document.getElementById('office').value = data.office || '';
        document.getElementById('status').value = data.status || '';
        document.getElementById('acquisition_cost').value = data.cost || '';
        document.getElementById('acquisition_date').value = data.date || '';

        Swal.fire({
          icon: 'success',
          title: 'Item Found!',
          text: 'Item details automatically filled.',
          timer: 1200,
          showConfirmButton: false
        });
      } else {
        Swal.fire({
          icon: 'warning',
          title: 'Item Not Found!',
          text: 'You can manually enter details.',
          timer: 1800,
          showConfirmButton: false
        });

        document.querySelector('form').reset();
        document.getElementById('serial_no').value = decodedText;
      }
    })
    .catch(error => console.error('Fetch error:', error));
}

let html5QrcodeScanner = new Html5QrcodeScanner(
  "reader",
  { fps: 10, qrbox: { width: 260, height: 260 } },
  false
);
html5QrcodeScanner.render(onScanSuccess);
</script>

<style>

/* Card Styling */
.card {
  border-radius: 16px;
  overflow: hidden;
}
.card-header {
  font-size: 1.1rem;
  letter-spacing: 0.3px;
  border-top-left-radius: 16px !important;
  border-top-right-radius: 16px !important;
}
.card-body {
  background-color: #ffffff;
}

/* Buttons */
.btn-success {
  transition: all 0.3s ease-in-out;
}
.btn-success:hover {
  transform: translateY(-2px);
  box-shadow: 0 5px 10px rgba(0, 137, 121, 0.3);
}

/* Form Elements */
.form-control {
  border-radius: 5px;
  border: 1px solid #dce3e6;
  transition: box-shadow 0.3s;
}
.form-control:focus {
  box-shadow: 0 0 0 0.2rem rgba(0, 137, 121, 0.25);
  border-color: #008979;
}

/* Scanner container */
.scanner-container {
  width: 100%;
  max-width: 320px;
  margin: 0 auto;
  position: relative;
  border-radius: 10px;
  overflow: hidden;
}

/* Scanner overlay */
.scanner-overlay {
  position: absolute;
  top: 50%;
  left: 50%;
  width: 260px;
  height: 260px;
  transform: translate(-50%, -50%);
  border: 2px solid rgba(0, 137, 121, 0.7);
  border-radius: 12px;
  box-shadow: 0 0 10px rgba(0,0,0,0.15);
  pointer-events: none;
  overflow: hidden;
}

/* Moving line */
.scanner-line {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 2px;
  background-color: red;
  animation: scanLine 2s linear infinite;
  box-shadow: 0 0 10px red;
}

@keyframes scanLine {
  0% { top: 0; }
  50% { top: 100%; }
  100% { top: 0; }
}

@media (max-width: 768px) {
  .scanner-overlay { width: 220px; height: 220px; }
}
@media (max-width: 576px) {
  .scanner-overlay { width: 200px; height: 200px; }
}

.navbar-brand { font-weight: bold; color: #008979 !important; }
</style>

<?php include 'footer.php'; ?>
