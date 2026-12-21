<?php
session_start();
error_reporting(0);
include('../includes/config.php');
if(strlen($_SESSION['admin_login'])==0){
    header('location:index.php');
    exit;
}

// Add Patient from Admin
if(isset($_POST['add'])){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $contact=$_POST['contact'];
    $gender=$_POST['gender'];
    $age=$_POST['age'];
    $address=$_POST['address'];
    
    // Check email
    $check="SELECT id FROM patients WHERE patientEmail=:email";
    $chkquery=$dbh->prepare($check);
    $chkquery->bindParam(':email',$email,PDO::PARAM_STR);
    $chkquery->execute();
    if($chkquery->rowCount()>0){
        $error="Patient email already exists!";
    } else {
        $sql="INSERT INTO patients(patientName,patientEmail,password,patientContact,patientGender,patientAge,patientAddress) VALUES(:name,:email,:password,:contact,:gender,:age,:address)";
        $query=$dbh->prepare($sql);
        $query->bindParam(':name',$name,PDO::PARAM_STR);
        $query->bindParam(':email',$email,PDO::PARAM_STR);
        $query->bindParam(':password',$password,PDO::PARAM_STR);
        $query->bindParam(':contact',$contact,PDO::PARAM_STR);
        $query->bindParam(':gender',$gender,PDO::PARAM_STR);
        $query->bindParam(':age',$age,PDO::PARAM_INT);
        $query->bindParam(':address',$address,PDO::PARAM_STR);
        $query->execute();
        $success="Patient added successfully!";
    }
}

// Delete Patient
if(isset($_GET['del'])){
    $pid=$_GET['del'];
    $sql="DELETE FROM patients WHERE id=:pid";
    $query=$dbh->prepare($sql);
    $query->bindParam(':pid',$pid,PDO::PARAM_INT);
    $query->execute();
    $success="Patient deleted successfully!";
}

// Fetch all patients
$sql="SELECT * FROM patients ORDER BY creationDate DESC";
$query=$dbh->prepare($sql);
$query->execute();
$patients=$query->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Patients | Admin Portal</title>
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
                <a href="manage-patients.php" class="active"><i class="fa-solid fa-users"></i> Manage Patients</a>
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
                    <h1>Manage Patients</h1>
                    <p class="breadcrumb"><a href="dashboard.php">Dashboard</a> / Manage Patients</p>
                </div>
            </div>

            <?php if(isset($success)){ ?>
                <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?php echo $success; ?></div>
            <?php } ?>
            <?php if(isset($error)){ ?>
                <div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation"></i> <?php echo $error; ?></div>
            <?php } ?>

            <!-- Add Patient Form -->
            <div class="form-card">
                <h3><i class="fa-solid fa-user-plus"></i> Add New Patient</h3>
                <form method="post">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Patient Name</label>
                            <input type="text" name="name" required>
                        </div>
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" name="email" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Contact Number</label>
                            <input type="tel" name="contact" required>
                        </div>
                        <div class="form-group">
                            <label>Gender</label>
                            <select name="gender" required>
                                <option value="">Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Age</label>
                            <input type="number" name="age" required>
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Address</label>
                        <textarea name="address" required></textarea>
                    </div>
                    <button type="submit" name="add" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add Patient</button>
                </form>
            </div>

            <!-- Patient List -->
            <div class="data-table-wrapper">
                <div class="data-table-header">
                    <h3><i class="fa-solid fa-users"></i> Patient List (<?php echo count($patients); ?>)</h3>
                </div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Contact</th>
                            <th>Gender</th>
                            <th>Age</th>
                            <th>Registered On</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $cnt=1;
                        if(count($patients)>0){
                            foreach($patients as $pat){ ?>
                        <tr>
                            <td><?php echo $cnt++; ?></td>
                            <td><?php echo htmlentities($pat->patientName); ?></td>
                            <td><?php echo htmlentities($pat->patientEmail); ?></td>
                            <td><?php echo htmlentities($pat->patientContact); ?></td>
                            <td><?php echo htmlentities($pat->patientGender); ?></td>
                            <td><?php echo htmlentities($pat->patientAge); ?></td>
                            <td><?php echo date('d M Y', strtotime($pat->creationDate)); ?></td>
                            <td>
                                <div class="action-btns">
                                    <a href="edit-patient.php?id=<?php echo $pat->id; ?>" class="btn btn-primary btn-sm" title="Edit/View"><i class="fa-solid fa-pen-to-square"></i></a>
                                    <a href="manage-patients.php?del=<?php echo $pat->id; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this patient? All related records will be removed.')" title="Delete"><i class="fa-solid fa-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                        <?php } } else { ?>
                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <i class="fa-solid fa-users"></i>
                                    <h4>No patients registered</h4>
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
