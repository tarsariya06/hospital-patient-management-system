<?php
session_start();
error_reporting(0);
include('../includes/config.php');
if($_SESSION['admin_login']!=''){
    $_SESSION['admin_login']='';
}
if(isset($_POST['login'])){
    $username=$_POST['username'];
    $password=$_POST['password'];
    $sql="SELECT * FROM admin WHERE username=:username and password=:password";
    $query=$dbh->prepare($sql);
    $query->bindParam(':username',$username,PDO::PARAM_STR);
    $query->bindParam(':password',$password,PDO::PARAM_STR);
    $query->execute();
    $results=$query->fetchAll(PDO::FETCH_OBJ);
    if($query->rowCount()>0){
        foreach($results as $result){
            $_SESSION['admin_id']=$result->id;
            $_SESSION['admin_login']=$result->username;
            echo "<script type='text/javascript'>document.location='dashboard.php';</script>";
        }
    } else {
        $error="Invalid Username or Password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal | MediPulse Hospital</title>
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
            <p>Admin Portal</p>
        </div>

        <?php if(isset($error)){ ?>
            <div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation"></i> <?php echo $error; ?></div>
        <?php } ?>

        <form method="post">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Enter admin username" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter password" required>
            </div>
            <button type="submit" name="login" class="btn-login">Sign In</button>
        </form>

        <div class="login-links">
            <a href="../index.php"><i class="fa-solid fa-user"></i> Patient Login</a>
            <a href="../doctor/index.php"><i class="fa-solid fa-user-doctor"></i> Doctor Login</a>
        </div>
    </div>
    <script src="../assets/js/main.js"></script>
</body>
</html>
