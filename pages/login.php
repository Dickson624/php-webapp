<?php
require_once '../inc/dbconfig.php';
include '../inc/env.php';
if (!isset($base_url)) { include_once __DIR__ . '/../inc/env.php'; }

session_start();

$errMsg = "";

if (isset($_POST['login'])) {
  $username = FILTER_INPUT(INPUT_POST, 'username', FILTER_SANITIZE_SPECIAL_CHARS);
  $password = FILTER_INPUT(INPUT_POST, 'password', FILTER_SANITIZE_SPECIAL_CHARS);
  $role = FILTER_INPUT(INPUT_POST, 'role', FILTER_SANITIZE_SPECIAL_CHARS);
  $password = md5($password);


  if ($role == 'employee') {

    $query = "SELECT * FROM employee WHERE employee_username = '$username' AND employee_password = '$password'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);


    if (is_array($row) && !empty($row) && isset($row['authorized']) && $row['authorized'] == 'valid') {
      $_SESSION['valid'] = $row['employee_username'];
      $_SESSION['email'] = $row['employee_email'];
      $_SESSION['id'] = $row['employee_id'];
      $_SESSION['role'] = $row['role'];
      $_SESSION['name'] = $row['employee_name'];
      $_SESSION['authorized'] = $row['authorized'];
    } else {
      if (is_array($row) && isset($row['authorized']) && $row['authorized'] == 'invalid') {
        $errMsg = "Your account has been blocked by the administrator. See the administrator for futher details.";
      }
      else{
        $errMsg = "Username or Password is incorrect.";
      }
    }
    session_regenerate_id(true);
    if (isset($_SESSION['valid'])) {
      header("Location: index.php");
      exit;
    }
  } else if ($role == 'admin') {
    $query = "SELECT * FROM admin WHERE username = '$username' AND admin_password = '$password'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);

    if (is_array($row) && !empty($row)) {
      $_SESSION['valid'] = $row['username'];
      $_SESSION['email'] = $row['admin_email'];
      $_SESSION['id'] = $row['admin_id'];
      $_SESSION['role'] = 'admin';
      $_SESSION['name'] = $row['admin_name'];
      $_SESSION['authorized'] = 'valid';
    } else {
      $errMsg = "Username or Password is incorrect.";
    }
    session_regenerate_id(true);
    if (isset($_SESSION['valid'])) {
      header("Location: index.php");
      exit;
    }
  } else {
  }
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title><?php echo $projectName ?></title>
  <!-- plugins:css -->
  <link rel="stylesheet" href="<?php echo $base_url; ?>assets/vendors/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="<?php echo $base_url; ?>assets/vendors/ti-icons/css/themify-icons.css">
  <link rel="stylesheet" href="<?php echo $base_url; ?>assets/vendors/css/vendor.bundle.base.css">
  <link rel="stylesheet" href="<?php echo $base_url; ?>assets/vendors/font-awesome/css/font-awesome.min.css">
  <!-- endinject -->
  <!-- Plugin css for this page -->
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <!-- endinject -->
  <!-- Layout styles -->
  <link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/style.css">
  <!-- End layout styles -->
  <link rel="shortcut icon" href="<?php echo $base_url; ?>assets/images/favicon.png" />
</head>

<body>
  <style>
    body {
      background: #ffcccc url('<?php echo $base_url; ?>assets/images/auth/lockscreen-bg.jpg') no-repeat center center fixed;
      background-size: cover;
    }
    .auth-form-light {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      overflow: hidden;
    }
  </style>
  </style>
  <div class="container-scroller">
    <div class="container-fluid page-body-wrapper full-page-wrapper">
      <div class="content-wrapper d-flex align-items-center auth">
        <div class="row flex-grow">
          <div class="col-lg-5 col-md-7 col-12 mx-auto">
            <div class="auth-form-light text-left p-5" style="max-width:780px;margin:auto;border-radius:10px;box-shadow:0 4px 20px rgba(0,0,0,0.1);">
              <div class="brand-logo">
                <img src="<?php echo $projectLogo ?>">
              </div>
              <h4>Hello! Sign in to continue.</h4>
              <div class="alert alert-danger" <?php echo $errMsg ? "" : 'style="display: none"' ?> role="alert">
                <?php echo $errMsg; ?>
              </div>
              <h6 class="font-weight-light"></h6>
              <form class="pt-3" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
                <div class="form-group position-relative mb-4 animate-fade-in">
                  <input type="text" class="form-control form-control-lg floating-input" id="exampleInputEmail1" name="username" required aria-label="Username" autocomplete="username">
                  <label for="exampleInputEmail1" class="floating-label">Username</label>
                  <div class="input-underline"></div>
                  <div class="invalid-feedback" id="usernameError" style="display:none;">Please enter your username.</div>
                </div>
                <div class="form-group position-relative mb-4 animate-fade-in" style="animation-delay:0.1s;">
                  <input type="password" class="form-control form-control-lg floating-input" id="exampleInputPassword1" name="password" required aria-label="Password" autocomplete="current-password">
                  <label for="exampleInputPassword1" class="floating-label">Password</label>
                  <span id="togglePwd" class="toggle-pwd" aria-label="Show/Hide Password" tabindex="0"><i class="fa fa-eye"></i></span>
                  <div class="input-underline"></div>
                  <div class="invalid-feedback" id="passwordError" style="display:none;">Please enter your password.</div>
                </div>
  <style>
    /* Floating label styles */
    .form-group { position: relative; }
    .floating-label {
      position: absolute;
      left: 18px;
      top: 50%;
      transform: translateY(-50%);
      color: #aaa;
      pointer-events: none;
      transition: 0.2s cubic-bezier(.4,2,.6,1);
      background: #fff;
      padding: 0 4px;
      z-index: 2;
    }
    .floating-input:focus + .floating-label,
    .floating-input.has-value + .floating-label {
      top: -12px;
      left: 12px;
      font-size: 0.85em;
      color: #1976d2;
      background: #fff;
      font-weight: 500;
    }
    .floating-input {
      padding-top: 1.25rem;
      background: transparent;
      border: none;
      border-bottom: 2px solid #e0e0e0;
      border-radius: 0;
      box-shadow: none;
      transition: border-color 0.2s;
      z-index: 3;
    }
    .floating-input:focus {
      border-bottom: 2px solid #1976d2;
      outline: none;
    }
    .input-underline {
      position: absolute;
      left: 0; right: 0; bottom: 0;
      height: 2px;
      background: linear-gradient(90deg,#1976d2,#42a5f5);
      opacity: 0;
      transition: opacity 0.2s;
      z-index: 1;
    }
    .floating-input:focus ~ .input-underline {
      opacity: 1;
    }
    .invalid-feedback {
      color: #d32f2f;
      font-size: 0.9em;
      margin-top: 2px;
      transition: opacity 0.2s;
    }
    .toggle-pwd {
      position: absolute;
      right: 18px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      font-size: 1.2em;
      color: #888;
      z-index: 4;
      transition: color 0.2s;
    }
    .toggle-pwd:focus { color: #1976d2; outline: none; }
    /* Button ripple and hover */
    .auth-form-btn { position: relative; overflow: hidden; transition: box-shadow 0.2s, background 0.2s; }
    .auth-form-btn:focus { box-shadow: 0 0 0 2px #1976d2; }
    .auth-form-btn:hover { background: linear-gradient(90deg,#1976d2,#42a5f5); color: #fff; }
    .ripple {
      position: absolute;
      border-radius: 50%;
      transform: scale(0);
      animation: ripple 0.6s linear;
      background-color: rgba(33,150,243,0.3);
      width: 100px;
      height: 100px;
      pointer-events: none;
      z-index: 10;
    }
    @keyframes ripple {
      to {
        transform: scale(2.5);
        opacity: 0;
      }
    }
    /* Card entrance animation */
    .auth-form-light { opacity: 0; transform: translateY(40px) scale(0.98); transition: all 0.7s cubic-bezier(.4,2,.6,1); }
    .auth-form-light.visible { opacity: 1; transform: translateY(0) scale(1); }
    .animate-fade-in { opacity: 0; transform: translateY(30px); animation: fadeInUp 0.7s forwards; }
    .animate-fade-in[style*="animation-delay"] { animation-delay: 0.1s; }
    @keyframes fadeInUp {
      to { opacity: 1; transform: translateY(0); }
    }
    /* Responsive */
    @media (max-width: 575px) {
      .auth-form-light { padding: 2rem 1rem; }
    }
  </style>
                <div class="form-group">
                  <div class="my-2 d-flex justify-content-around align-items-center">
                    <div class="form-check">
                      <label class="form-check-label">
                        <input type="radio" class="form-check-input" name="role" id="optionsRadios1" value="employee" checked> Employee </label>
                    </div>
                    <div class="form-check">
                      <label class="form-check-label">
                        <input type="radio" class="form-check-input" name="role" id="optionsRadios2" value="admin"> Admin </label>
                    </div>
                  </div>
                </div>
                <div class="mt-3 d-grid gap-2">
                  <input class="btn btn-block btn-gradient-primary btn-lg font-weight-medium auth-form-btn" name="login" type="submit" value="SIGN IN" />
                </div>
                <div class="my-2 d-flex justify-content-between align-items-center">
                  <div class="form-check">
                    <label class="form-check-label text-muted">
                      <input type="checkbox" class="form-check-input" /> Keep me signed in
                    </label>
                  </div>
                  <a href="#" class="auth-link text-primary">Forgot password?</a>
                </div>
                <div class="mb-2 d-grid gap-2">

                </div>
                <div class="text-center mt-4 font-weight-light"> Don't have an account? <a href="register.php" class="text-primary">Create</a>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
      <!-- content-wrapper ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->
  <!-- plugins:js -->
  <script src="<?php echo $base_url; ?>assets/vendors/js/vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- Plugin js for this page -->
  <!-- End plugin js for this page -->
  <!-- inject:js -->
  <script src="<?php echo $base_url; ?>assets/js/off-canvas.js"></script>
  <script src="<?php echo $base_url; ?>assets/js/misc.js"></script>
  <script src="<?php echo $base_url; ?>assets/js/settings.js"></script>
  <script src="<?php echo $base_url; ?>assets/js/todolist.js"></script>
  <script src="<?php echo $base_url; ?>assets/js/jquery.cookie.js"></script>
  <script src="<?php echo $base_url; ?>assets/js/login-modern.js"></script>
  <script>
    // Floating label, validation, show/hide password, and animation JS
    $(function() {
      // Floating label
      $('.floating-input').each(function () {
        var $input = $(this);
        if ($input.val()) $input.addClass('has-value');
        $input.on('focus blur input', function (e) {
          if ($input.val() || e.type === 'focus') {
            $input.addClass('has-value');
          } else {
            $input.removeClass('has-value');
          }
        });
      });
      // Show/hide password
      $('#togglePwd').on('click keypress', function (e) {
        if (e.type === 'click' || e.key === 'Enter' || e.key === ' ') {
          var $pwd = $('#exampleInputPassword1');
          var type = $pwd.attr('type') === 'password' ? 'text' : 'password';
          $pwd.attr('type', type);
          $(this).find('i').toggleClass('fa-eye fa-eye-slash');
        }
      });
      // Card entrance
      setTimeout(function() {
        $('.auth-form-light').addClass('visible');
      }, 100);
      // Button ripple
      $('.auth-form-btn').on('click', function (e) {
        var $btn = $(this);
        var $ripple = $('<span class="ripple"></span>');
        var offset = $btn.offset();
        var x = e.pageX - offset.left;
        var y = e.pageY - offset.top;
        $ripple.css({ left: x, top: y });
        $btn.append($ripple);
        setTimeout(function () { $ripple.remove(); }, 600);
      });
      // Input validation feedback
      $('form').on('submit', function(e) {
        var valid = true;
        if (!$('#exampleInputEmail1').val()) {
          $('#usernameError').fadeIn(150);
          valid = false;
        } else {
          $('#usernameError').fadeOut(100);
        }
        if (!$('#exampleInputPassword1').val()) {
          $('#passwordError').fadeIn(150);
          valid = false;
        } else {
          $('#passwordError').fadeOut(100);
        }
        if (!valid) e.preventDefault();
      });
      // Accessibility: focus on first input
      $('#exampleInputEmail1').focus();
    });
  </script>
  <!-- endinject -->
</body>

</html>