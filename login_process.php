<?php
session_start();
include 'db_connect.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = md5(trim($_POST['password']));

    $query = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $_SESSION['username'] = $username; //
        echo "<script>
                alert('Login successful!');
                window.location.href='dashboard.php'; // redirect to dashboard
              </script>";
    } else {
        echo "<script>
                alert('Invalid username or password! Please try again.');
                window.location.href='login.php';
              </script>";
    }
}
?>
<?php if (isset($_GET['logout']) && $_GET['logout'] === 'success'): ?>
  <div class="alert alert-success text-center" role="alert">
    ✅ You have been logged out successfully.
  </div>
<?php endif; ?>

