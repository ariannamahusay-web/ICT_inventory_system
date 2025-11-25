<?php
$pageTitle = 'Reports';
include 'header.php';
include 'db_connect.php';

// 🔹 Summary counts
$totalQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM equipment");
$totalItems = mysqli_fetch_assoc($totalQuery)['total'];

$offcQuery = mysqli_query($conn, "SELECT COUNT(DISTINCT office) AS offc FROM equipment");
$offices = mysqli_fetch_assoc($offcQuery)['offc'];

$costQuery = mysqli_query($conn, "SELECT SUM(acquisition_cost) AS total_cost FROM equipment");
$totalcost = number_format(mysqli_fetch_assoc($costQuery)['total_cost'] ?? 0, 2);

// 🔹 Filters
$office = $_GET['office'] ?? '';
$brand = $_GET['brand'] ?? '';
$status = $_GET['status'] ?? '';
$date_sort = $_GET['date_sort'] ?? 'desc';

// 🔹 Main query with filters
$query = "SELECT * FROM equipment WHERE 1=1";

if (!empty($office)) {
  $query .= " AND office='" . mysqli_real_escape_string($conn, $office) . "'";
}

if (!empty($brand)) {
  $query .= " AND brand='" . mysqli_real_escape_string($conn, $brand) . "'";
}

if (!empty($status)) {
  $query .= " AND status='" . mysqli_real_escape_string($conn, $status) . "'";
}

$query .= " ORDER BY acquisition_date " . ($date_sort === 'asc' ? 'ASC' : 'DESC');
$result = mysqli_query($conn, $query);

// 🔹 Data for charts
$deptChartData = mysqli_query($conn, "SELECT office, COUNT(*) AS count FROM equipment GROUP BY office");
?>

<div class="container-fluid px-4 mt-4">

  <!-- 🔘 SUMMARY CARDS -->
  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="card card-stat shadow-sm">
        <div class="card-body text-center py-3">
          <h6 class="text-font">Total Equipment</h6>
          <h3 class="fw-bold text-success"><?= $totalItems ?></h3>
        </div>
      </div>
    </div>
    <div class="col-md-4">
    <div class="card card-stat shadow-sm">
        <div class="card-body text-center py-3">
          <h6 class="text-font">Total Offices</h6>
          <h3 class="fw-bold text-success"><?= $offices ?></h3>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card card-stat shadow-sm">
        <div class="card-body text-center py-3">
          <h6 class="text-font">Total Cost</h6>
          <h3 class="fw-bold text-success">₱<?= $totalcost ?></h3>
        </div>
      </div>
    </div>
  </div>

  <!-- 🔎 FILTERS -->
  <div class="container mt-4">
    <div class="card shadow-sm p-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-semibold text-secondary mb-0">
          <i class="bi bi-funnel me-1"></i> Filters Reports
        </h6>
        <a href="export_report.php" class="btn btn-success btn-sm">
          <i class="bi bi-file-earmark-arrow-down me-1"></i> Export CSV
        </a>
      </div>


      <form method="GET" class="row g-3 align-items-end">

        <div class="col-md-3">
          <label class="form-label fw-semibold">Brand</label>
          <select name="brand" class="form-select" onchange="this.form.submit()">
            <option value="">All Brands</option>
            <?php
            $brandRes = mysqli_query($conn, "SELECT DISTINCT brand FROM equipment ORDER BY brand ASC");
            while ($b = mysqli_fetch_assoc($brandRes)) {
              $selected = ($b['brand'] == $brand) ? 'selected' : '';
              echo "<option value='{$b['brand']}' $selected>{$b['brand']}</option>";
            }
            ?>
          </select>
        </div>

        <div class="col-md-3">
          <label class="form-label fw-semibold">Office</label>
          <select name="office" class="form-select" onchange="this.form.submit()">
            <option value="">All Offices</option>
            <?php
            $officeRes = mysqli_query($conn, "SELECT DISTINCT office FROM equipment ORDER BY office ASC");
            while ($o = mysqli_fetch_assoc($officeRes)) {
              $selected = ($o['office'] == $office) ? 'selected' : '';
              echo "<option value='{$o['office']}' $selected>{$o['office']}</option>";
            }
            ?>
          </select>
        </div>

        <div class="col-md-3">
          <label class="form-label fw-semibold">Status</label>
          <select name="status" class="form-select" onchange="this.form.submit()">
            <option value="">All Status</option>
            <?php
            $statusRes = mysqli_query($conn, "SELECT DISTINCT status FROM equipment ORDER BY status ASC");
            while ($s = mysqli_fetch_assoc($statusRes)) {
              $selected = ($s['status'] == $status) ? 'selected' : '';
              echo "<option value='{$s['status']}' $selected>{$s['status']}</option>";
            }
            ?>
          </select>
        </div>

        <div class="col-md-3">
          <label class="form-label fw-semibold">Sort by Date</label>
          <select name="date_sort" class="form-select" onchange="this.form.submit()">
            <option value="desc" <?= $date_sort === 'desc' ? 'selected' : '' ?>>Newest to Oldest</option>
            <option value="asc" <?= $date_sort === 'asc' ? 'selected' : '' ?>>Oldest to Newest</option>
          </select>
        </div>

      </form>
    </div>
  </div>

  <!-- 📋 REPORT TABLE -->
  <div class="card shadow-sm mb-4 border-0 mt-4">
    <div class="card-body">
      <h6 class="fw-semibold text-secondary mb-3">Equipment Details</h6>
      <div class="table-responsive">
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
            </tr>
          </thead>
          <tbody>
            <?php
            $i = 1;
            if (mysqli_num_rows($result) > 0) {
              while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td class='text-center'>{$i}</td>
                        <td>{$row['serial_no']}</td>
                        <td>{$row['item_name']}</td>
                        <td>{$row['model']}</td>
                        <td>{$row['brand']}</td>
                        <td>{$row['office']}</td>
                        <td class='text-center'>
                          <span class='status-text " . strtolower($row['status']) . "'>{$row['status']}</span>
                        </td>
                        <td class='text-end'>₱" . number_format($row['acquisition_cost'], 2) . "</td>
                        <td class='text-center'>{$row['acquisition_date']}</td>
                      </tr>";
                $i++;
              }
            } else {
              echo "<tr><td colspan='9' class='text-center text-muted py-3'>No records found.</td></tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- 📈 CHART -->
  <div class="card shadow-sm border-0 mb-5">
    <div class="card-body">
      <h6 class="fw-semibold mb-3 text-secondary">Equipment per Office</h6>
      <canvas id="deptChart" height="120"></canvas>
    </div>
  </div>
</div>

<!-- 📊 Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('deptChart').getContext('2d');
const deptLabels = [
  <?php
    mysqli_data_seek($deptChartData, 0);
    while ($d = mysqli_fetch_assoc($deptChartData)) echo "'{$d['office']}',";
  ?>
];
const deptValues = [
  <?php
    mysqli_data_seek($deptChartData, 0);
    while ($d = mysqli_fetch_assoc($deptChartData)) echo "{$d['count']},";
  ?>
];

new Chart(ctx, {
  type: 'bar',
  data: {
    labels: deptLabels,
    datasets: [{
      label: 'No. of Equipment',
      data: deptValues,
      backgroundColor: '#008979aa',
      borderColor: '#008979',
      borderWidth: 1.5,
      borderRadius: 4,
    }]
  },
  options: {
    scales: {
      y: { beginAtZero: true, ticks: { stepSize: 1 } }
    },
    plugins: {
      legend: { display: false },
      tooltip: {
        backgroundColor: '#008979',
        titleColor: '#fff',
        bodyColor: '#fff'
      }
    }
  }
});
</script>

<style>
  .navbar-brand { font-weight: bold; color: #008979 !important; }
  .card-stat { border-left: 6px solid #008979; }
  .thead-green { background-color: #008979; color: #fff; }
  .form-label { font-size: 0.9rem; }
  .status-text.working { color: green; font-weight: 600; }
  .status-text.damaged { color: red; font-weight: 600; }
  .text-font { font-weight: 600; }
</style>

<?php include 'footer.php'; ?>
