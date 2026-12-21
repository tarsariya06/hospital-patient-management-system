<?php
session_start();
error_reporting(0);
include('../includes/config.php');
if($_SESSION['doctor_login']!=''){
    $_SESSION['doctor_login']='';
}
if(isset($_POST['login'])){
    $email=$_POST['email'];
    $password=$_POST['password'];
    $sql="SELECT * FROM doctors WHERE docEmail=:email and password=:password";
    $query=$dbh->prepare($sql);
    $query->bindParam(':email',$email,PDO::PARAM_STR);
    $query->bindParam(':password',$password,PDO::PARAM_STR);
    $query->execute();
    $results=$query->fetchAll(PDO::FETCH_OBJ);
    if($query->rowCount()>0){
        foreach($results as $result){
            $_SESSION['doctor_id']=$result->id;
            $_SESSION['doctor_login']=$result->docEmail;
            $_SESSION['doctor_name']=$result->doctorName;
            echo "<script type='text/javascript'>document.location='dashboard.php';</script>";
        }
    } else {
        $error="Invalid Email or Password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Portal | MediPulse Hospital</title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="../docs_assets/medipulse_primary_logo.jpg" type="image/jpeg">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="logo">
            <img src="../docs_assets/medipulse_primary_logo.jpg" alt="MediPulse Logo" class="auth-logo-img">
            <h1>MediPulse Hospital</h1>
            <p>Doctor Portal</p>
        </div>

        <?php if(isset($error)){ ?>
            <div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation"></i> <?php echo $error; ?></div>
        <?php } ?>

        <form method="post">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" required>
            </div>
            <button type="submit" name="login" class="btn-login">Sign In</button>
        </form>

        <div class="login-links">
            <a href="../index.php"><i class="fa-solid fa-user"></i> Patient Login</a>
            <a href="../admin/index.php"><i class="fa-solid fa-user-shield"></i> Admin Login</a>
        </div>
    </div>
    <script src="../assets/js/main.js"></script>
</body>
</html>
