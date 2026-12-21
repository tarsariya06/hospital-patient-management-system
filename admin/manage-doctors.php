<?php
session_start();
error_reporting(0);
include('../includes/config.php');
if(strlen($_SESSION['admin_login'])==0){
    header('location:index.php');
    exit;
}

// Add Doctor
if(isset($_POST['add'])){
    $name=$_POST['name'];
    $spec=$_POST['specialization'];
    $email=$_POST['email'];
    $contact=$_POST['contact'];
    $password=$_POST['password'];
    
    // Check email
    $check="SELECT id FROM doctors WHERE docEmail=:email";
    $chkquery=$dbh->prepare($check);
    $chkquery->bindParam(':email',$email,PDO::PARAM_STR);
    $chkquery->execute();
    if($chkquery->rowCount()>0){
        $error="Email already exists!";
    } else {
        $sql="INSERT INTO doctors(doctorName,specialization,docEmail,contactNo,password) VALUES(:name,:spec,:email,:contact,:password)";
        $query=$dbh->prepare($sql);
        $query->bindParam(':name',$name,PDO::PARAM_STR);
        $query->bindParam(':spec',$spec,PDO::PARAM_STR);
        $query->bindParam(':email',$email,PDO::PARAM_STR);
        $query->bindParam(':contact',$contact,PDO::PARAM_STR);
        $query->bindParam(':password',$password,PDO::PARAM_STR);
        $query->execute();
        $success="Doctor added successfully!";
    }
}

// Delete Doctor
if(isset($_GET['del'])){
    $did=$_GET['del'];
    $sql="DELETE FROM doctors WHERE id=:did";
    $query=$dbh->prepare($sql);
    $query->bindParam(':did',$did,PDO::PARAM_INT);
    $query->execute();
    $success="Doctor deleted successfully!";
}

// Fetch all doctors
$sql="SELECT * FROM doctors ORDER BY creationDate DESC";
$query=$dbh->prepare($sql);
$query->execute();
$doctors=$query->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Doctors | Admin Portal</title>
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
                    <h1>Manage Doctors</h1>
                    <p class="breadcrumb"><a href="dashboard.php">Dashboard</a> / Manage Doctors</p>
                </div>
            </div>

            <?php if(isset($success)){ ?>
                <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?php echo $success; ?></div>
            <?php } ?>
            <?php if(isset($error)){ ?>
                <div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation"></i> <?php echo $error; ?></div>
            <?php } ?>

            <div class="form-card">
                <h3><i class="fa-solid fa-user-plus"></i> Add New Doctor</h3>
                <form method="post">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Doctor Name</label>
                            <input type="text" name="name" required>
                        </div>
                        <div class="form-group">
                            <label>Specialization</label>
                            <input type="text" name="specialization" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label>Contact Number</label>
                            <input type="tel" name="contact" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" required>
                        </div>
                    </div>
                    <button type="submit" name="add" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add Doctor</button>
                </form>
            </div>

            <div class="data-table-wrapper">
                <div class="data-table-header">
                    <h3><i class="fa-solid fa-user-doctor"></i> Doctor List</h3>
                </div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Specialization</th>
                            <th>Email</th>
                            <th>Contact</th>
                            <th>Added On</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $cnt=1;
                        if(count($doctors)>0){
                            foreach($doctors as $doc){ ?>
                        <tr>
                            <td><?php echo $cnt++; ?></td>
                            <td>Dr. <?php echo htmlentities($doc->doctorName); ?></td>
                            <td><?php echo htmlentities($doc->specialization); ?></td>
                            <td><?php echo htmlentities($doc->docEmail); ?></td>
                            <td><?php echo htmlentities($doc->contactNo); ?></td>
                            <td><?php echo date('d M Y', strtotime($doc->creationDate)); ?></td>
                            <td>
                                <div class="action-btns">
                                    <a href="edit-doctor.php?id=<?php echo $doc->id; ?>" class="btn btn-primary btn-sm" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>
                                    <a href="manage-doctors.php?del=<?php echo $doc->id; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this doctor? All their data might be affected.')" title="Delete"><i class="fa-solid fa-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                        <?php } } else { ?>
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="fa-solid fa-user-doctor"></i>
                                    <h4>No doctors found</h4>
                                </div>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
    <script src="../assets/js/main.js"></script>
</body>
</html>
