

<!DOCTYPE html>
<html lang="en">
	


<head>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="assets/css/style.css">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="apple-touch-icon" sizes="76x76" href="assets/img/logo.jpg">
	<link rel="icon" type="image/png" href="assets/img/logo.jpg">
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
	<title>
		ICT INVENTORY SYSTEM
	</title>
	<meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0, shrink-to-fit=no' name='viewport' />

	<link href="https://fonts.googleapis.com/css?family=Montserrat:400,700,200" rel="stylesheet" />
	<link href="https://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css" rel="stylesheet">

	<link href="assets/css/bootstrap.min.css" rel="stylesheet" />
	<link href="assets/css/paper-dashboard.css" rel="stylesheet" />
	<link href="assets/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
	<link href="assets/demo/demo.css" rel="stylesheet" />

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


	<link rel="stylesheet" href="assets/fontawesome/css/all.min.css">
	<script src="assets/js/core/jquery.min.js"></script>
	<style> @media (max-width: 768px) {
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
}</style>

</head>

<body class="">
	<div class="wrapper ">
		<div class="sidebar" data-color="success" data-active-color="success">
			<div class="logo text-center">
				<a href="dashboard.php" class="simple-text">
					<div class="logo-image mb-2">
					<img src="assets/img/logo.jpg" class="sidebar-logo" alt="ICT Logo" class="sidebar-logo"
           				width="80" height="80" >
					</div>
					<div class="logo-text">
					<span class="fw-bold d-block">ICT INVENTORY SYSTEM</span>
					<small class="text-muted">MOISES PADILLA CAMPUS</small>
					</div>
				</a>
			</div>

	  
	  


		<div class="sidebar-wrapper">
			<ul class="nav">
         
				<li class="<?php echo ($pageTitle == 'Dashboard') ? 'active' : ''; ?>" >
					<a href="dashboard.php">
						<i class='fab fa-asymmetrik' ></i>
						<p>Dashboard</p>
					</a>
				</li>
				
				
				<li class="<?php echo ($pageTitle == 'List of Equipment')? 'active' : ''; ?>" >
					<a href="equipment.php">
						<i class="fa-solid fa-list"></i>
						<p>List of Equipment</p>
					</a>
				</li>
				
				
				<li class="<?php echo ($pageTitle == 'Inventory')? 'active' : ''; ?>" >
					<a href="inventory.php">
						<i class="fa-solid fa-layer-group"></i>
						<p>Inventory </p>
					</a>
				</li>

				<li class="<?php echo ($pageTitle == 'Reports')? 'active' : ''; ?>" >
					<a href="reports.php">
						<i class="fa-solid fa-chart-line me-2"></i>
						<p>Reports </p>
					</a>
				</li>

				<li class="<?php echo ($pageTitle == 'QR Code Scanner')? 'active' : ''; ?>" >
					<a href="scan_item.php">
						<i class="fa-solid fa-qrcode"></i>
						<p>QR Code Scanner </p>
					</a>
				</li>
				
			</ul>
		</div>
    </div>
	
	
	
    <div class="main-panel">

      <nav class="navbar navbar-expand-lg navbar-absolute fixed-top navbar-transparent">
			<div class="container-fluid">
          
				<div class="navbar-wrapper">
					<div class="navbar-toggle">
						<button type="button" class="navbar-toggler">
							<span class="navbar-toggler-bar bar1"></span>
							<span class="navbar-toggler-bar bar2"></span>
							<span class="navbar-toggler-bar bar3"></span>
							<span class="navbar-toggler-bar bar4"></span>
						</button>
					</div>
					<a class="navbar-brand" href="javascript:;"><?php echo $pageTitle;?></a>
				</div>
		  
		  
				<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navigation" aria-controls="navigation-index" aria-expanded="false" aria-label="Toggle navigation">
					<span class="navbar-toggler-bar navbar-kebab"></span>
					<span class="navbar-toggler-bar navbar-kebab"></span>
					<span class="navbar-toggler-bar navbar-kebab"></span>
					<span class="navbar-toggler-bar navbar-kebab"></span>
				</button>
				
				<div class="collapse navbar-collapse justify-content-end" id="navigation">
					<ul class="navbar-nav">
						
					
						<li class="nav-item" title='Logout'>
							<a class="nav-link btn-rotate" href="logout.php">
								<i class="fa-solid fa-right-from-bracket"></i>Logout
							</a>
						</li>

					</ul>
				</div>
			</div>
		</nav>
	  

		<div class="content">