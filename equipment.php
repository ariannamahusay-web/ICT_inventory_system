<?php if (isset($_GET['transferred'])): ?>
<script>
Swal.fire({
  icon: 'success',
  title: 'Equipment Transferred!',
  text: 'The item has been successfully transferred to a new office.',
  showConfirmButton: false,
  timer: 1800,
  timerProgressBar: true
});
</script>
<?php endif; ?>

<?php  
$pageTitle = 'List of Equipment'; 
include 'header.php';
?>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if (isset($_GET['success'])): ?>
<script>
Swal.fire({
  icon: 'success',
  title: 'Item Added Successfully!',
  text: 'Your new equipment has been saved in the system.',
  showConfirmButton: false,
  timer: 1800,
  timerProgressBar: true
});
</script>
<?php endif; ?>

<!-- 🔘 Add Item Button -->
<div class="d-flex justify-content-end align-items-center mb-3">
  <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#addItemModal">
    <i class="bi bi-plus-circle me-1"></i> Add Item
  </button>
</div>

<!-- 🟢 Add Item Modal -->
<div class="modal fade" id="addItemModal" tabindex="-1" aria-labelledby="addItemModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="addItemModalLabel">Add New Item</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form id="addItemForm" method="POST" action="add_item.php">
        <div class="modal-body">
          <div class="row gy-3">
            <div class="col-12">
              <label for="serial_no" class="form-label fw-semibold">Serial No.</label>
              <input type="text" id="serial_no" name="serial_no" class="form-control" required>
            </div>

            <div class="col-12">
              <label for="item_name" class="form-label fw-semibold">Item Name</label>
              <select id="item_name" name="item_name" class="form-select" required>
                <option value="">Select Item</option>
                <option>SYSTEM UNIT</option>
                <option>LAPTOP</option>
                <option>MONITOR</option>
                <option>AVR</option>
                <option>KEYBOARD</option>
                <option>MOUSE</option>
                <option value="OTHER">Other</option>
              </select>

              <!-- Hidden input for other item -->
              <input type="text" id="other_item_name" name="other_item_name" class="form-control mt-2" placeholder="Enter new item name" style="display:none;">
            </div>

            <script>
            $(document).ready(function(){
              $('#item_name').on('change', function(){
                if($(this).val() === 'OTHER'){
                  $('#other_item_name').show().attr('required', true);
                } else {
                  $('#other_item_name').hide().attr('required', false);
                }
              });
            });
            </script>


            <div class="col-12">
              <label for="model" class="form-label fw-semibold">Model</label>
              <input type="text" id="model" name="model" class="form-control" required>
            </div>

            <div class="col-12">
              <label for="brand" class="form-label fw-semibold">Brand</label>
              <select id="brand" name="brand" class="form-select" required>
                <option value="">Select Brand</option>
                <option>DELL</option>
                <option>ACER</option>
                <option>HP</option>
                <option>LENOVO</option>
                <option>ASUS</option>
                <option>APPLE</option>
                <option value="OTHER">Other</option>
              </select>

               <input type="text" id="other_brand" name="other_brand" class="form-control mt-2" placeholder="Enter new brand" style="display:none;">
            </div>

            <script>
            $(document).ready(function(){
              $('#item_name').on('change', function(){
                if($(this).val() === 'OTHER'){
                  $('#other_brand').show().attr('required', true);
                } else {
                  $('#other_brand').hide().attr('required', false);
                }
              });
            });
            </script>

            <div class="col-12">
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

            <div class="col-12">
              <label for="edit_status" class="form-label fw-semibold">Status</label>
              <select id="edit_status" name="status" class="form-select" required>
                <option value="">Select Status</option>
                <option>WORKING</option>
                
              </select>
            </div>

            <div class="col-12">
              <label for="acquisition_cost" class="form-label fw-semibold">Acquisition Cost (₱)</label>
              <input type="number" id="acquisition_cost" name="acquisition_cost" class="form-control" min="0" required>
            </div>

            <div class="col-12">
              <label for="acquisition_date" class="form-label fw-semibold">Acquisition Date</label>
              <input type="date" id="acquisition_date" name="acquisition_date" class="form-control" required>
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-success px-4">
            <i class="bi bi-save me-1"></i> Save
          </button>
          <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">
            <i class="bi bi-x-circle me-1"></i> Cancel
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- 🟢 Transfer Item Modal -->
<div class="modal fade" id="transferItemModal" tabindex="-1" aria-labelledby="transferItemModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content shadow-lg border-0 rounded-3">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title fw-semibold" id="transferItemModalLabel">
          <i class="bi bi-arrow-left-right me-2"></i> Transfer Equipment
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form id="transferForm" method="POST" action="transfer_item.php">
        <div class="modal-body">
          <input type="hidden" id="transfer_id" name="id">
          <input type="hidden" id="current_office" name="current_office">

          <div class="mb-3">
            <label class="form-label fw-semibold text-secondary">Serial No.</label>
            <input type="text" id="transfer_serial" class="form-control bg-light" readonly>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold text-secondary">Item Name</label>
            <input type="text" id="transfer_item" class="form-control bg-light" readonly>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold text-secondary">Transfer To</label>
            <select id="new_office" name="new_office" class="form-select border-success" required>
              <option value="">Select New Office</option>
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
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-success px-4 fw-semibold">
            <i class="bi bi-arrow-repeat me-1"></i> Confirm Transfer
          </button>
          <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">
            <i class="bi bi-x-circle me-1"></i> Cancel
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- 📋 EQUIPMENT TABLE -->
<div class="table-responsive">
  <div class="card shadow-sm">
    <div class="card-body">
      <table id="equipmentTable" class="table table-hover align-middle">
        <thead class="thead-green text-center align-middle">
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
          include 'db_connect.php';
          $result = mysqli_query($conn, "SELECT * FROM equipment");
          $no = 1;
          while ($row = mysqli_fetch_assoc($result)) {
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
                <button class='btn btn-success btn-sm transfer-btn'
                  data-id='{$row['id']}'
                  data-serial='{$row['serial_no']}'
                  data-item='{$row['item_name']}'
                  data-office='{$row['office']}'
                  data-bs-toggle='modal' data-bs-target='#transferItemModal'>
                  <i class='bi bi-arrow-left-right'></i> Transfer
                </button>
              </td>
            </tr>";
            $no++;
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<style>
  .navbar-brand { font-weight: bold; color: #008979 !important; }
  .thead-green { background-color: #008979; color: white; }
  .status-text.working { color: green; font-weight: 600; }
  .status-text.damaged { color: red; font-weight: 600; }
</style>

<script>
$(document).ready(function () {
  $('#equipmentTable').DataTable({
    orderCellsTop: true,
    fixedHeader: true
  });

  $(document).on('click', '.transfer-btn', function () {
    const id = $(this).data('id');
    const serial = $(this).data('serial');
    const item = $(this).data('item');
    const office = $(this).data('office');

    $('#transfer_id').val(id);
    $('#transfer_serial').val(serial);
    $('#transfer_item').val(item);
    $('#current_office').val(office);

    const officeSelect = $('#new_office');
    officeSelect.find('option').prop('disabled', false);
    officeSelect.find(`option:contains(${office})`).prop('disabled', true);
    officeSelect.val('');
  });
});

</script>
<script>
$(document).ready(function() {
  // 🔹 Confirm transfer before submitting
  $('#transferForm').on('submit', function(e) {
    e.preventDefault(); // stop normal form submission

    Swal.fire({
      title: 'Confirm Transfer?',
      text: 'Are you sure you want to transfer this equipment to a new office?',
      icon: 'question',
      showCancelButton: true,
      confirmButtonColor: '#198754',
      cancelButtonColor: '#6c757d',
      confirmButtonText: 'Yes, transfer it!',
      cancelButtonText: 'Cancel'
    }).then((result) => {
      if (result.isConfirmed) {
        // Proceed with form submission
        this.submit();
      }
    });
  });
});
</script>


<?php include 'footer.php'; ?>
