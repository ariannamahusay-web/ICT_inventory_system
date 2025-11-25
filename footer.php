</div>
	  
	  
		<footer class="footer footer-black  footer-white ">
			<div class="container-fluid">
				<div class="row">
					<nav class="footer-nav">
						<ul>
							<li><a href="https://www.creative-tim.com" target="_blank">About</a></li>
							<li><a href="https://www.creative-tim.com/blog" target="_blank">Contact</a></li>
						</ul>
					</nav>
				
					<div class="credits ml-auto">
						<span class="copyright">
							ICT INVENTORY SYSTEM CPSU-MOISES PADILLA CAMPUS
						</span>
					</div>
				</div>
			</div>
		</footer>
    </div>
 </div>
 
 
 
  
	<script src="assets/js/core/bootstrap.min.js"></script>
	<script src="assets/js/plugins/chartjs.min.js"></script>
	<script src="assets/js/jquery.dataTables.min.js"></script>
	<script src="assets/js/dataTables.bootstrap5.min.js"></script>

	<script>
  // Sidebar toggle for mobile
  const sidebar = document.querySelector('.sidebar');
  const toggleBtn = document.querySelector('.navbar-toggle button, .navbar-toggler');
  const overlay = document.createElement('div');
  overlay.classList.add('sidebar-overlay');
  document.body.appendChild(overlay);

  document.querySelectorAll('.navbar-toggle, .navbar-toggler').forEach(btn => {
    btn.addEventListener('click', () => {
      sidebar.classList.toggle('show');
      overlay.classList.toggle('active');
    });
  });

  overlay.addEventListener('click', () => {
    sidebar.classList.remove('show');
    overlay.classList.remove('active');
  });
</script>

<script>
document.addEventListener("DOMContentLoaded", () => {
  const sidebar = document.querySelector('.sidebar');
  const overlay = document.createElement('div');
  overlay.classList.add('sidebar-overlay');
  document.body.appendChild(overlay);

  // detect both types of toggle buttons
  const toggleBtns = document.querySelectorAll('.navbar-toggle button, .navbar-toggler');

  toggleBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      sidebar.classList.toggle('show');
      overlay.classList.toggle('active');
    });
  });

  overlay.addEventListener('click', () => {
    sidebar.classList.remove('show');
    overlay.classList.remove('active');
  });
});
</script>


</body>
</html>
