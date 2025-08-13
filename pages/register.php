<?php
require_once '../inc/dbconfig.php';
include '../inc/env.php';

$errMsg = "";
$msg = "";

if (isset($_POST['register'])) {
    $name = FILTER_INPUT(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS);
    $username = FILTER_INPUT(INPUT_POST, 'username', FILTER_SANITIZE_SPECIAL_CHARS);
    $email = FILTER_INPUT(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $password = FILTER_INPUT(INPUT_POST, 'password', FILTER_SANITIZE_SPECIAL_CHARS);
    $address = FILTER_INPUT(INPUT_POST, 'address', FILTER_SANITIZE_SPECIAL_CHARS);
    $mobile = FILTER_INPUT(INPUT_POST, 'mobile', FILTER_SANITIZE_SPECIAL_CHARS);
    $role = 'employee';
    $password = md5($password);

    if (empty($name) || empty($username) || empty($email) || empty($password) || empty($address) || empty($mobile)) {
        $errMsg = "All fields are required.";
    } else {
        $check = mysqli_query($conn, "SELECT * FROM employee WHERE employee_username = '$username' OR employee_email = '$email'");
        if (mysqli_num_rows($check) > 0) {
            $errMsg = "Username or Email already exists.";
        } else {
            $sql = "INSERT INTO employee (employee_name, employee_password, employee_address, employee_mobile, employee_email, employee_username, role, authorized) VALUES ('$name', '$password', '$address', '$mobile', '$email', '$username', '$role', 'valid')";
            if (mysqli_query($conn, $sql)) {
                $msg = "Account created successfully. You can now <a href='login.php'>login</a>.";
            } else {
                $errMsg = "Registration failed. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | <?php echo $projectName; ?></title>
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/vendors/ti-icons/css/themify-icons.css">
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/vendors/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/style.css">
    <link rel="shortcut icon" href="<?php echo $base_url; ?>assets/images/favicon.png" />
</head>
<body>
<div class="container-scroller">
    <div class="container-fluid page-body-wrapper full-page-wrapper">
        <div class="content-wrapper d-flex align-items-center auth">
            <div class="row flex-grow">
                <div class="col-lg-4 mx-auto">
                    <div class="auth-form-light text-left p-5">
                        <div class="brand-logo">
                            <img src="<?php echo $projectLogo ?>">
                        </div>
                        <h4>Create an Account</h4>
                        <?php if ($errMsg): ?>
                            <div class="alert alert-danger" role="alert"><?php echo $errMsg; ?></div>
                        <?php endif; ?>
                        <?php if ($msg): ?>
                            <div class="alert alert-success" role="alert"><?php echo $msg; ?></div>
                        <?php endif; ?>
                        <form class="pt-3" action="" method="post">
                            <div class="form-group">
                                <input type="text" class="form-control form-control-lg" name="name" placeholder="Full Name" required>
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control form-control-lg" name="username" placeholder="Username" required>
                            </div>
                            <div class="form-group">
                                <input type="email" class="form-control form-control-lg" name="email" placeholder="Email" required>
                            </div>
                            <div class="form-group">
                                <input type="password" class="form-control form-control-lg" name="password" placeholder="Password" required>
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control form-control-lg" name="address" placeholder="Address" required>
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control form-control-lg" name="mobile" placeholder="Mobile" required>
                            </div>
                            <div class="mt-3 d-grid gap-2">
                                <input class="btn btn-block btn-gradient-primary btn-lg font-weight-medium auth-form-btn" name="register" type="submit" value="CREATE ACCOUNT" />
                            </div>
                            <div class="text-center mt-4 font-weight-light"> Already have an account? <a href="login.php" class="text-primary">Login</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="<?php echo $base_url; ?>assets/vendors/js/vendor.bundle.base.js"></script>
<script src="<?php echo $base_url; ?>assets/js/off-canvas.js"></script>
<script src="<?php echo $base_url; ?>assets/js/misc.js"></script>
<script src="<?php echo $base_url; ?>assets/js/settings.js"></script>
<script src="<?php echo $base_url; ?>assets/js/todolist.js"></script>
<script src="<?php echo $base_url; ?>assets/js/jquery.cookie.js"></script>
</body>
</html>
