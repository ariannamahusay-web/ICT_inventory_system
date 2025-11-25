<?php 
session_start();
if (!isset($_SESSION['admin_user'])) {
  header("Location: login.php");
  exit();
}

$pageTitle = 'Dashboard';
include 'header.php'; 
include 'db_connect.php'; 

// ✅ TOTAL ITEMS
$totalQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM equipment");
$totalItems = mysqli_fetch_assoc($totalQuery)['total'];

// ✅ DEPARTMENTS COUNT
$deptQuery = mysqli_query($conn, "SELECT COUNT(DISTINCT office) AS dept FROM equipment");
$departments = mysqli_fetch_assoc($deptQuery)['dept'];

// ✅ WORKING ITEMS
$workingQuery = mysqli_query($conn, "SELECT COUNT(*) AS count FROM equipment WHERE status='WORKING'");
$working = mysqli_fetch_assoc($workingQuery)['count'];

// ✅ DAMAGED ITEMS
$damagedQuery = mysqli_query($conn, "SELECT COUNT(*) AS count FROM equipment WHERE status='DAMAGED'");
$damaged = mysqli_fetch_assoc($damagedQuery)['count'];

// ✅ CHART DATA: Items per Department
$deptChartQuery = mysqli_query($conn, "
  SELECT office, COUNT(*) AS total
  FROM equipment
  GROUP BY office
  ORDER BY office ASC
");
$deptLabels = [];
$deptValues = [];
while ($row = mysqli_fetch_assoc($deptChartQuery)) {
  $deptLabels[] = $row['office'];
  $deptValues[] = $row['total'];
}

// ✅ RECENT ITEMS
$recentQuery = mysqli_query($conn, "SELECT * FROM equipment ORDER BY acquisition_date DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body { background-color: #f8f9fa; }
    .navbar-brand { font-weight: bold; color: #008979 !important; }
    .card-stat { border-left: 5px solid #008979; border-radius: 10px; transition: 0.3s ease; }
    .card-stat:hover { transform: translateY(-3px); box-shadow: 0 4px 10px rgba(0, 137, 121, 0.3); }
    .thead-green { background-color: #008979; color: white; }
    .status-text.working { color: green; font-weight: 600; }
    .status-text.damaged { color: red; font-weight: 600; }
    .text-font {font-weight: 600;}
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
</head>

<body>
<div class="container-fluid px-4">

  <!-- 📦 SUMMARY CARDS -->
  <div class="row g-3 mb-4 text-center">
    <div class="col-md-3">
      <div class="card card-stat shadow-sm">
        <div class="card-body">
          <h6 class="text-font">Total Items</h6>
          <h3 class="fw-bold text-success"><?= $totalItems ?></h3>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card card-stat shadow-sm">
        <div class="card-body">
          <h6 class="text-font">Departments</h6>
          <h3 class="fw-bold text-warning"><?= $departments ?></h3>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card card-stat shadow-sm">
        <div class="card-body">
          <h6 class="text-font">Working</h6>
          <h3 class="fw-bold text-primary"><?= $working ?></h3>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card card-stat shadow-sm">
        <div class="card-body">
          <h6 class="text-font">Damaged</h6>
          <h3 class="fw-bold text-danger"><?= $damaged ?></h3>
        </div>
      </div>
    </div>
  </div>

  <!-- 📈 CHART SECTION -->
  <div class="row mb-4">
    <div class="col-lg-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <h6 class="fw-semibold text-secondary mb-3">Item Status Overview</h6>
          <canvas id="statusChart" height="180"></canvas>
        </div>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <h6 class="fw-semibold text-secondary mb-3">Items by Department</h6>
          <canvas id="deptChart" height="180"></canvas>
        </div>
      </div>
    </div>
  </div>

  <!-- 📋 RECENT INVENTORY TABLE -->
  <div class="card shadow-sm mb-5">
    <div class="card-body">
      <h6 class="fw-semibold text-secondary mb-3">Recently Added Equipment</h6>
      <div class="table-responsive">
        <table class="table table-hover align-middle">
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
            </tr>
          </thead>
          <tbody>
            <?php 
            $i = 1;
            while ($row = mysqli_fetch_assoc($recentQuery)) {
              $statusClass = strtolower($row['status']);
              echo "<tr>
                      <td class='text-center'>{$i}</td>
                      <td>" . htmlspecialchars($row['serial_no']) . "</td>
                      <td>" . htmlspecialchars($row['item_name']) . "</td>
                      <td>" . htmlspecialchars($row['model']) . "</td>
                      <td>" . htmlspecialchars($row['brand']) . "</td>
                      <td>" . htmlspecialchars($row['office']) . "</td>
                      <td class='text-center'><span class='status-text {$statusClass}'>" . htmlspecialchars($row['status']) . "</span></td>
                      <td class='text-end'>₱" . number_format($row['acquisition_cost'], 2) . "</td>
                      <td class='text-center'>" . htmlspecialchars($row['acquisition_date']) . "</td>
                    </tr>";
              $i++;
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- 📊 Chart.js -->
<script>
const working = <?= $working ?>;
const damaged = <?= $damaged ?>;
const deptLabels = <?= json_encode($deptLabels) ?>;
const deptValues = <?= json_encode($deptValues) ?>;

// 📊 Item Status Overview (Doughnut Chart)
new Chart(document.getElementById('statusChart'), {
  type: 'doughnut',
  data: {
    labels: ['Working', 'Damaged'],
    datasets: [{
      data: [working, damaged],
      backgroundColor: ['#008979', '#dc3545'],
    }]
  },
  options: {
    plugins: { legend: { position: 'bottom' } }
  }
});

// 📊 Items by Department (Bar Chart)
new Chart(document.getElementById('deptChart'), {
  type: 'bar',
  data: {
    labels: deptLabels,
    datasets: [{
      label: 'No. of Items',
      data: deptValues,
      backgroundColor: '#008979'
    }]
  },
  options: {
    scales: { y: { beginAtZero: true } },
    plugins: { legend: { display: false } }
  }
});

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php include 'footer.php'; ?>
