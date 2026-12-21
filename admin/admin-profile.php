<?php
session_start();
error_reporting(0);
include('../includes/config.php');
if(strlen($_SESSION['admin_login'])==0){
    header('location:index.php');
    exit;
}

$aid = $_SESSION['admin_id'];

// Update Profile
if(isset($_POST['updateprofile'])){
    $username = $_POST['username'];
    $email = $_POST['email'];
    
    $sql = "UPDATE admin SET username=:username, email=:email WHERE id=:aid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':username', $username, PDO::PARAM_STR);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->bindParam(':aid', $aid, PDO::PARAM_INT);
    $query->execute();
    
    $_SESSION['admin_login'] = $username;
    $success = "Profile updated successfully!";
}

// Change Password
if(isset($_POST['changepassword'])){
    $oldpass = $_POST['oldpassword'];
    $newpass = $_POST['newpassword'];
    
    $sql = "SELECT id FROM admin WHERE id=:aid AND password=:oldpass";
    $query = $dbh->prepare($sql);
    $query->bindParam(':aid', $aid, PDO::PARAM_INT);
    $query->bindParam(':oldpass', $oldpass, PDO::PARAM_STR);
    $query->execute();
    
    if($query->rowCount() > 0){
        $sqlU = "UPDATE admin SET password=:newpass WHERE id=:aid";
        $qu = $dbh->prepare($sqlU);
        $qu->bindParam(':newpass', $newpass, PDO::PARAM_STR);
        $qu->bindParam(':aid', $aid, PDO::PARAM_INT);
        $qu->execute();
        $success = "Password changed successfully!";
    } else {
        $error = "Current password is not correct!";
    }
}

// Fetch Admin Data
$sql = "SELECT * FROM admin WHERE id=:aid";
$query = $dbh->prepare($sql);
$query->bindParam(':aid', $aid, PDO::PARAM_INT);
$query->execute();
$admin = $query->fetch(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Profile | Admin Portal</title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="../docs_assets/medipulse_primary_logo.jpg" type="image/jpeg">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="dashboard-wrapper">
        <aside class="sidebar">
            <div class="sidebar-header">
                <img src="../docs_assets/medipulse_primary_logo.jpg" alt="MediPulse Logo" class="sidebar-logo-img">
                <div><h2>MediPulse</h2><span>Admin Panel</span></div>
            </div>
            <nav class="sidebar-nav">
                <div class="nav-label">Main</div>
                <a href="dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a>
                <div class="nav-label">Management</div>
                <a href="manage-doctors.php"><i class="fa-solid fa-user-doctor"></i> Manage Doctors</a>
                <a href="manage-patients.php"><i class="fa-solid fa-users"></i> Manage Patients</a>
                <a href="appointments.php"><i class="fa-solid fa-calendar-check"></i> Appointments</a>
                <div class="nav-label">Records</div>
                <a href="medical-records.php"><i class="fa-solid fa-file-medical"></i> Medical Records</a>
                <a href="search.php"><i class="fa-solid fa-search"></i> Search</a>
                <div class="nav-label">Account</div>
                <a href="admin-profile.php" class="active"><i class="fa-solid fa-user-shield"></i> Admin Profile</a>
            </nav>
            <div class="sidebar-footer">
                <div class="user-info">
                    <div class="user-avatar">A</div>
                    <div class="user-details"><h4><?php echo htmlentities($_SESSION['admin_login']); ?></h4><p>Administrator</p></div>
                </div>
                <a href="logout.php" style="display:flex;align-items:center;gap:8px;padding:10px 12px;margin-top:8px;color:var(--danger);font-size:13px;font-weight:500;"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
            </div>
        </aside>

        <main class="main-content">
            <div class="top-bar">
                <div>
                    <h1>Admin Profile & Security</h1>
                    <p class="breadcrumb"><a href="dashboard.php">Dashboard</a> / Admin Profile</p>
                </div>
            </div>

            <?php if(isset($success)){ ?>
                <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?php echo $success; ?></div>
            <?php } ?>
            <?php if(isset($error)){ ?>
                <div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation"></i> <?php echo $error; ?></div>
            <?php } ?>

            <!-- Profile Info -->
            <div class="form-card">
                <h3><i class="fa-solid fa-user-pen"></i> Update Admin Profile</h3>
                <form method="post">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" value="<?php echo htmlentities($admin->username); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" name="email" value="<?php echo htmlentities($admin->email); ?>" required>
                        </div>
                    </div>
                    <button type="submit" name="updateprofile" class="btn btn-primary"><i class="fa-solid fa-save"></i> Update Profile</button>
                </form>
            </div>

            <!-- Password Change -->
            <div class="form-card">
                <h3><i class="fa-solid fa-lock"></i> Change Password</h3>
                <form method="post">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Current Password</label>
                            <input type="password" name="oldpassword" placeholder="Enter current password" required>
                        </div>
                        <div class="form-group">
                            <label>New Password</label>
                            <input type="password" name="newpassword" placeholder="Enter new password" required>
                        </div>
                    </div>
                    <button type="submit" name="changepassword" class="btn btn-warning"><i class="fa-solid fa-key"></i> Change Password</button>
                </form>
            </div>
        </main>
    </div>
    <script src="../assets/js/main.js"></script>
</body>
</html>
