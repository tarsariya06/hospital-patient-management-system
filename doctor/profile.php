<?php
session_start();
error_reporting(0);
include('../includes/config.php');
if(strlen($_SESSION['doctor_login'])==0){
    header('location:index.php');
    exit;
}

$did=$_SESSION['doctor_id'];

// Update profile
if(isset($_POST['update'])){
    $name=$_POST['name'];
    $specialization=$_POST['specialization'];
    $contact=$_POST['contact'];
    $sql="UPDATE doctors SET doctorName=:name,specialization=:spec,contactNo=:contact WHERE id=:did";
    $query=$dbh->prepare($sql);
    $query->bindParam(':name',$name,PDO::PARAM_STR);
    $query->bindParam(':spec',$specialization,PDO::PARAM_STR);
    $query->bindParam(':contact',$contact,PDO::PARAM_STR);
    $query->bindParam(':did',$did,PDO::PARAM_INT);
    $query->execute();
    $_SESSION['doctor_name']=$name;
    $success="Profile Updated Successfully!";
}

// Change password
if(isset($_POST['changepassword'])){
    $oldpass=$_POST['oldpassword'];
    $newpass=$_POST['newpassword'];
    $sql="SELECT id FROM doctors WHERE id=:did AND password=:oldpass";
    $query=$dbh->prepare($sql);
    $query->bindParam(':did',$did,PDO::PARAM_INT);
    $query->bindParam(':oldpass',$oldpass,PDO::PARAM_STR);
    $query->execute();
    if($query->rowCount()>0){
        $sql2="UPDATE doctors SET password=:newpass WHERE id=:did";
        $query2=$dbh->prepare($sql2);
        $query2->bindParam(':newpass',$newpass,PDO::PARAM_STR);
        $query2->bindParam(':did',$did,PDO::PARAM_INT);
        $query2->execute();
        $success="Password Changed Successfully!";
    } else {
        $error="Old password is incorrect!";
    }
}

// Get doctor info
$sql="SELECT * FROM doctors WHERE id=:did";
$query=$dbh->prepare($sql);
$query->bindParam(':did',$did,PDO::PARAM_INT);
$query->execute();
$doctor=$query->fetch(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | Doctor Portal</title>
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
                <div><h2>MediPulse</h2><span>Doctor Panel</span></div>
            </div>
            <nav class="sidebar-nav">
                <div class="nav-label">Main</div>
                <a href="dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a>
                <a href="profile.php" class="active"><i class="fa-solid fa-user-doctor"></i> My Profile</a>
                <div class="nav-label">Patients</div>
                <a href="appointments.php"><i class="fa-solid fa-calendar-check"></i> Appointments</a>
                <a href="patients.php"><i class="fa-solid fa-users"></i> My Patients</a>
                <div class="nav-label">Medical</div>
                <a href="add-record.php"><i class="fa-solid fa-file-medical"></i> Add Record</a>
            </nav>
            <div class="sidebar-footer">
                <div class="user-info">
                    <div class="user-avatar"><?php echo strtoupper(substr($doctor->doctorName,0,1)); ?></div>
                    <div class="user-details"><h4>Dr. <?php echo htmlentities($doctor->doctorName); ?></h4><p><?php echo htmlentities($doctor->specialization); ?></p></div>
                </div>
                <a href="logout.php" style="display:flex;align-items:center;gap:8px;padding:10px 12px;margin-top:8px;color:var(--danger);font-size:13px;font-weight:500;"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
            </div>
        </aside>

        <main class="main-content">
            <div class="top-bar">
                <div>
                    <h1>My Profile</h1>
                    <p class="breadcrumb"><a href="dashboard.php">Dashboard</a> / Profile</p>
                </div>
            </div>

            <?php if(isset($success)){ ?>
                <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?php echo $success; ?></div>
            <?php } ?>
            <?php if(isset($error)){ ?>
                <div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation"></i> <?php echo $error; ?></div>
            <?php } ?>

            <div class="form-card">
                <h3><i class="fa-solid fa-user-pen"></i> Edit Profile</h3>
                <form method="post">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" name="name" value="<?php echo htmlentities($doctor->doctorName); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Email (Cannot Change)</label>
                            <input type="email" value="<?php echo htmlentities($doctor->docEmail); ?>" disabled>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Specialization</label>
                            <input type="text" name="specialization" value="<?php echo htmlentities($doctor->specialization); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Contact Number</label>
                            <input type="tel" name="contact" value="<?php echo htmlentities($doctor->contactNo); ?>" required>
                        </div>
                    </div>
                    <button type="submit" name="update" class="btn btn-primary"><i class="fa-solid fa-save"></i> Update Profile</button>
                </form>
            </div>

            <div class="form-card">
                <h3><i class="fa-solid fa-lock"></i> Change Password</h3>
                <form method="post">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Old Password</label>
                            <input type="password" name="oldpassword" placeholder="Enter old password" required>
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
