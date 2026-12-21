<?php
session_start();
error_reporting(0);
include('../includes/config.php');
if(strlen($_SESSION['admin_login'])==0){
    header('location:index.php');
    exit;
}

$did=intval($_GET['id']);

if(isset($_POST['update'])){
    $name=$_POST['name'];
    $spec=$_POST['specialization'];
    $email=$_POST['email'];
    $contact=$_POST['contact'];
    
    $sql="UPDATE doctors SET doctorName=:name, specialization=:spec, docEmail=:email, contactNo=:contact WHERE id=:did";
    $query=$dbh->prepare($sql);
    $query->bindParam(':name',$name,PDO::PARAM_STR);
    $query->bindParam(':spec',$spec,PDO::PARAM_STR);
    $query->bindParam(':email',$email,PDO::PARAM_STR);
    $query->bindParam(':contact',$contact,PDO::PARAM_STR);
    $query->bindParam(':did',$did,PDO::PARAM_INT);
    $query->execute();
    
    // If new password provided
    if(!empty($_POST['password'])){
        $password=$_POST['password'];
        $sqlPass="UPDATE doctors SET password=:password WHERE id=:did";
        $qPass=$dbh->prepare($sqlPass);
        $qPass->bindParam(':password',$password,PDO::PARAM_STR);
        $qPass->bindParam(':did',$did,PDO::PARAM_INT);
        $qPass->execute();
    }
    
    $success="Doctor details updated successfully!";
}

// Fetch doctor data
$sql="SELECT * FROM doctors WHERE id=:did";
$query=$dbh->prepare($sql);
$query->bindParam(':did',$did,PDO::PARAM_INT);
$query->execute();
$doctor=$query->fetch(PDO::FETCH_OBJ);

if(!$doctor){
    header('location:manage-doctors.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Doctor | Admin Portal</title>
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
                <a href="manage-doctors.php" class="active"><i class="fa-solid fa-user-doctor"></i> Manage Doctors</a>
                <a href="manage-patients.php"><i class="fa-solid fa-users"></i> Manage Patients</a>
                <a href="appointments.php"><i class="fa-solid fa-calendar-check"></i> Appointments</a>
                <div class="nav-label">Records</div>
                <a href="medical-records.php"><i class="fa-solid fa-file-medical"></i> Medical Records</a>
                <a href="search.php"><i class="fa-solid fa-search"></i> Search</a>
                <div class="nav-label">Account</div>
                <a href="admin-profile.php"><i class="fa-solid fa-user-shield"></i> Admin Profile</a>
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
                    <h1>Edit Doctor Details</h1>
                    <p class="breadcrumb"><a href="dashboard.php">Dashboard</a> / <a href="manage-doctors.php">Manage Doctors</a> / Edit</p>
                </div>
                <div class="top-bar-actions">
                    <a href="manage-doctors.php" class="btn btn-secondary btn-sm"><i class="fa-solid fa-arrow-left"></i> Back to List</a>
                </div>
            </div>

            <?php if(isset($success)){ ?>
                <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?php echo $success; ?></div>
            <?php } ?>

            <div class="form-card">
                <h3><i class="fa-solid fa-user-pen"></i> Update Doctor Information</h3>
                <form method="post">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Doctor Name</label>
                            <input type="text" name="name" value="<?php echo htmlentities($doctor->doctorName); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Specialization</label>
                            <input type="text" name="specialization" value="<?php echo htmlentities($doctor->specialization); ?>" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" name="email" value="<?php echo htmlentities($doctor->docEmail); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Contact Number</label>
                            <input type="tel" name="contact" value="<?php echo htmlentities($doctor->contactNo); ?>" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>New Password (Leave blank to keep current)</label>
                            <input type="password" name="password" placeholder="Enter new password if changing">
                        </div>
                    </div>
                    <button type="submit" name="update" class="btn btn-primary"><i class="fa-solid fa-save"></i> Save Changes</button>
                    <a href="manage-doctors.php" class="btn btn-danger btn-sm" style="margin-left: 10px;">Cancel</a>
                </form>
            </div>
        </main>
    </div>
    <script src="../assets/js/main.js"></script>
</body>
</html>
