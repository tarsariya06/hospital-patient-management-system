<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['patient_login'])==0){
    header('location:index.php');
    exit;
}

$pid=$_SESSION['patient_id'];

// Update profile
if(isset($_POST['update'])){
    $name=$_POST['name'];
    $contact=$_POST['contact'];
    $gender=$_POST['gender'];
    $address=$_POST['address'];
    $age=$_POST['age'];
    $sql="UPDATE patients SET patientName=:name,patientContact=:contact,patientGender=:gender,patientAddress=:address,patientAge=:age WHERE id=:pid";
    $query=$dbh->prepare($sql);
    $query->bindParam(':name',$name,PDO::PARAM_STR);
    $query->bindParam(':contact',$contact,PDO::PARAM_STR);
    $query->bindParam(':gender',$gender,PDO::PARAM_STR);
    $query->bindParam(':address',$address,PDO::PARAM_STR);
    $query->bindParam(':age',$age,PDO::PARAM_INT);
    $query->bindParam(':pid',$pid,PDO::PARAM_INT);
    $query->execute();
    $_SESSION['patient_name']=$name;
    $success="Profile Updated Successfully!";
}

// Change password
if(isset($_POST['changepassword'])){
    $oldpass=$_POST['oldpassword'];
    $newpass=$_POST['newpassword'];
    $sql="SELECT id FROM patients WHERE id=:pid AND password=:oldpass";
    $query=$dbh->prepare($sql);
    $query->bindParam(':pid',$pid,PDO::PARAM_INT);
    $query->bindParam(':oldpass',$oldpass,PDO::PARAM_STR);
    $query->execute();
    if($query->rowCount()>0){
        $sql2="UPDATE patients SET password=:newpass WHERE id=:pid";
        $query2=$dbh->prepare($sql2);
        $query2->bindParam(':newpass',$newpass,PDO::PARAM_STR);
        $query2->bindParam(':pid',$pid,PDO::PARAM_INT);
        $query2->execute();
        $success="Password Changed Successfully!";
    } else {
        $error="Old password is incorrect!";
    }
}

// Get patient info
$sql="SELECT * FROM patients WHERE id=:pid";
$query=$dbh->prepare($sql);
$query->bindParam(':pid',$pid,PDO::PARAM_INT);
$query->execute();
$patient=$query->fetch(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | Patient Portal</title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="docs_assets/medipulse_primary_logo.jpg" type="image/jpeg">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="dashboard-wrapper">
        <aside class="sidebar">
            <div class="sidebar-header">
                <img src="docs_assets/medipulse_primary_logo.jpg" alt="MediPulse Logo" class="sidebar-logo-img">
                <div><h2>MediPulse</h2><span>Patient Panel</span></div>
            </div>
            <nav class="sidebar-nav">
                <div class="nav-label">Main</div>
                <a href="dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a>
                <a href="profile.php" class="active"><i class="fa-solid fa-user"></i> My Profile</a>
                <div class="nav-label">Appointments</div>
                <a href="book-appointment.php"><i class="fa-solid fa-calendar-plus"></i> Book Appointment</a>
                <a href="my-appointments.php"><i class="fa-solid fa-calendar-check"></i> My Appointments</a>
                <div class="nav-label">Health</div>
                <a href="medical-history.php"><i class="fa-solid fa-file-medical"></i> Medical Records</a>
                <a href="prescriptions.php"><i class="fa-solid fa-prescription"></i> Prescriptions</a>
            </nav>
            <div class="sidebar-footer">
                <div class="user-info">
                    <div class="user-avatar"><?php echo strtoupper(substr($patient->patientName,0,1)); ?></div>
                    <div class="user-details"><h4><?php echo htmlentities($patient->patientName); ?></h4><p>Patient</p></div>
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

            <!-- Profile Info Form -->
            <div class="form-card">
                <h3><i class="fa-solid fa-user-pen"></i> Edit Profile</h3>
                <form method="post">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" name="name" value="<?php echo htmlentities($patient->patientName); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Email (Cannot Change)</label>
                            <input type="email" value="<?php echo htmlentities($patient->patientEmail); ?>" disabled>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Contact Number</label>
                            <input type="tel" name="contact" value="<?php echo htmlentities($patient->patientContact); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Gender</label>
                            <select name="gender" required>
                                <option value="Male" <?php if($patient->patientGender=='Male') echo 'selected'; ?>>Male</option>
                                <option value="Female" <?php if($patient->patientGender=='Female') echo 'selected'; ?>>Female</option>
                                <option value="Other" <?php if($patient->patientGender=='Other') echo 'selected'; ?>>Other</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Age</label>
                            <input type="number" name="age" value="<?php echo htmlentities($patient->patientAge); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Address</label>
                            <input type="text" name="address" value="<?php echo htmlentities($patient->patientAddress); ?>" required>
                        </div>
                    </div>
                    <button type="submit" name="update" class="btn btn-primary"><i class="fa-solid fa-save"></i> Update Profile</button>
                </form>
            </div>

            <!-- Change Password -->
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
    <script src="assets/js/main.js"></script>
</body>
</html>
