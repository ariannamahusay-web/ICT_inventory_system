<?php
session_start();
include 'db_connect.php';


$alert = '';
$redirect = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $username = isset($_POST['username']) ? trim($_POST['username']) : '';
  $password = isset($_POST['password']) ? md5(trim($_POST['password'])) : '';

  if (!empty($username) && !empty($password)) {
    $query = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) == 1) {
      $_SESSION['admin_user'] = $username;

      $alert = "success";
      $redirect = "dashboard.php";
    } else {
      
      $alert = "error";
    }
  } else {
   
    $alert = "warning";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ICT Inventory System - Admin Login</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500&display=swap" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <!-- SweetAlert2 (for professional alerts) -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    body {
      background: linear-gradient(135deg, #004E25, #BBC433);
      font-family: 'Poppins', sans-serif;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0;
    }

    .login-card {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
      padding: 45px 35px;
      width: 100%;
      max-width: 420px;
      transition: transform 0.3s ease;
    }

    .login-card:hover {
      transform: translateY(-5px);
    }

    .brandlogo {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      margin-bottom: 15px;
      box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
    }

    .login-title {
      font-family: 'Inter', sans-serif;
      text-align: center;
      color: #222;
      font-weight: 700;
      font-size: 1.6rem;
      letter-spacing: 0.5px;
      margin-bottom: 25px;
    }

    .form-control {
      height: 45px;
      border-radius: 8px;
    }

    .form-control:focus {
      border-color: #009879;
      box-shadow: 0 0 0 3px rgba(0, 152, 121, 0.15);
    }

    .password-container {
      position: relative;
    }

    .toggle-password {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      color: #555;
      font-size: 16px;
    }

    .btn-login {
      background-color: #009879;
      border: none;
      color: #fff;
      font-weight: 600;
      padding: 10px;
      border-radius: 8px;
      width: 100%;
      transition: background-color 0.3s ease, box-shadow 0.2s ease;
    }

    .btn-login:hover {
      background-color: #007f67;
      box-shadow: 0 4px 10px rgba(0, 152, 121, 0.3);
    }

    .footer-text {
      text-align: center;
      margin-top: 18px;
      font-size: 0.9rem;
      color: #888;
    }

    @media (max-width: 500px) {
      .login-card {
        padding: 30px 20px;
      }

      .login-title {
        font-size: 1.4rem;
      }

      .brandlogo {
        width: 70px;
        height: 70px;
      }
    }
  </style>
</head>

<body>
  <div class="login-card">
    <center>
      <img class="brandlogo" src="assets/img/logo.jpg" alt="ICT Logo">
    </center>

    <h3 class="login-title">ICT INVENTORY SYSTEM</h3>

    <form action="" method="POST">
      <div class="mb-3">
        <input type="text" name="username" class="form-control" placeholder="Username" required />
      </div>

      <div class="mb-3 password-container">
        <input type="password" name="password" id="password" class="form-control" placeholder="Password" required />
        <i class="fa-solid fa-eye toggle-password" id="togglePassword"></i>
      </div>

      <button type="submit" class="btn btn-login">Login</button>

      <p class="footer-text">Authorized ICT Staff Only</p>
    </form>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // 👁️ Toggle show/hide password
    const togglePassword = document.querySelector("#togglePassword");
    const password = document.querySelector("#password");

    togglePassword.addEventListener("click", function () {
      const type = password.getAttribute("type") === "password" ? "text" : "password";
      password.setAttribute("type", type);
      this.classList.toggle("fa-eye");
      this.classList.toggle("fa-eye-slash");
    });

    // ✅ SweetAlert notifications
    <?php if ($alert == "success"): ?>
      Swal.fire({
        icon: 'success',
        title: 'Login Successful!',
        text: 'Welcome back, admin!',
        showConfirmButton: false,
        timer: 1500
      }).then(() => {
        window.location.href = '<?php echo $redirect; ?>';
      });
    <?php elseif ($alert == "error"): ?>
      Swal.fire({
        icon: 'error',
        title: 'Login Failed',
        text: 'Invalid username or password!',
        confirmButtonColor: '#009879'
      });
    <?php elseif ($alert == "warning"): ?>
      Swal.fire({
        icon: 'warning',
        title: 'Missing Fields',
        text: 'Please fill in both username and password.',
        confirmButtonColor: '#009879'
      });
    <?php endif; ?>
  </script>
</body>
</html>
