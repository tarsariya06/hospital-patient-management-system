<?php
session_start();
error_reporting(0);
include('../includes/config.php');
if(strlen($_SESSION['admin_login'])==0){
    header('location:index.php');
    exit;
}

$pid=intval($_GET['id']);

if(isset($_POST['update'])){
    $name=$_POST['name'];
    $contact=$_POST['contact'];
    $gender=$_POST['gender'];
    $age=$_POST['age'];
    $address=$_POST['address'];
    
    $sql="UPDATE patients SET patientName=:name, patientContact=:contact, patientGender=:gender, patientAge=:age, patientAddress=:address WHERE id=:pid";
    $query=$dbh->prepare($sql);
    $query->bindParam(':name',$name,PDO::PARAM_STR);
    $query->bindParam(':contact',$contact,PDO::PARAM_STR);
    $query->bindParam(':gender',$gender,PDO::PARAM_STR);
    $query->bindParam(':age',$age,PDO::PARAM_INT);
    $query->bindParam(':address',$address,PDO::PARAM_STR);
    $query->bindParam(':pid',$pid,PDO::PARAM_INT);
    $query->execute();
    
    // Update password if given
    if(!empty($_POST['password'])){
        $password=$_POST['password'];
        $sqlP="UPDATE patients SET password=:password WHERE id=:pid";
        $qp=$dbh->prepare($sqlP);
        $qp->bindParam(':password',$password,PDO::PARAM_STR);
        $qp->bindParam(':pid',$pid,PDO::PARAM_INT);
        $qp->execute();
    }
    
    $success="Patient details updated successfully!";
}

// Fetch patient
$sql="SELECT * FROM patients WHERE id=:pid";
$query=$dbh->prepare($sql);
$query->bindParam(':pid',$pid,PDO::PARAM_INT);
$query->execute();
$patient=$query->fetch(PDO::FETCH_OBJ);

if(!$patient){
    header('location:manage-patients.php');
    exit;
}

// Fetch patient's appointments
$sqlApp="SELECT a.*, d.doctorName, d.specialization FROM appointments a JOIN doctors d ON a.doctorId=d.id WHERE a.patientId=:pid ORDER BY a.creationDate DESC";
$qApp=$dbh->prepare($sqlApp);
$qApp->bindParam(':pid',$pid,PDO::PARAM_INT);
$qApp->execute();
$patientAppointments=$qApp->fetchAll(PDO::FETCH_OBJ);

// Fetch patient's medical records
$sqlMed="SELECT mr.*, d.doctorName, d.specialization FROM medical_records mr JOIN doctors d ON mr.doctorId=d.id WHERE mr.patientId=:pid ORDER BY mr.creationDate DESC";
$qMed=$dbh->prepare($sqlMed);
$qMed->bindParam(':pid',$pid,PDO::PARAM_INT);
$qMed->execute();
$patientRecords=$qMed->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Patient | Admin Portal</title>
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
                    <h1>Edit Patient</h1>
                    <p class="breadcrumb"><a href="dashboard.php">Dashboard</a> / <a href="manage-patients.php">Manage Patients</a> / Edit</p>
                </div>
                <div class="top-bar-actions">
                    <a href="manage-patients.php" class="btn btn-secondary btn-sm"><i class="fa-solid fa-arrow-left"></i> Back to Patients</a>
                </div>
            </div>

            <?php if(isset($success)){ ?>
                <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?php echo $success; ?></div>
            <?php } ?>

            <!-- Patient Edit Form -->
            <div class="form-card">
                <h3><i class="fa-solid fa-user-pen"></i> Update Patient Information</h3>
                <form method="post">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Patient Name</label>
                            <input type="text" name="name" value="<?php echo htmlentities($patient->patientName); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Email Address (Cannot change)</label>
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
                            <label>New Password (Optional)</label>
                            <input type="password" name="password" placeholder="Leave blank to keep same">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Address</label>
                        <textarea name="address" required><?php echo htmlentities($patient->patientAddress); ?></textarea>
                    </div>
                    <button type="submit" name="update" class="btn btn-primary"><i class="fa-solid fa-save"></i> Save Changes</button>
                </form>
            </div>

            <!-- Patient's Appointments -->
            <div class="data-table-wrapper">
                <div class="data-table-header">
                    <h3><i class="fa-solid fa-calendar-check"></i> Patient's Appointments (<?php echo count($patientAppointments); ?>)</h3>
                </div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Doctor</th>
                            <th>Specialization</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $cnt=1;
                        if(count($patientAppointments)>0){
                            foreach($patientAppointments as $row){ ?>
                        <tr>
                            <td><?php echo $cnt++; ?></td>
                            <td>Dr. <?php echo htmlentities($row->doctorName); ?></td>
                            <td><?php echo htmlentities($row->specialization); ?></td>
                            <td><?php echo htmlentities($row->appointmentDate); ?></td>
                            <td><?php echo htmlentities($row->appointmentTime); ?></td>
                            <td>
                                <?php 
                                $status=$row->appointmentStatus;
                                $badgeClass='badge-pending';
                                if($status=='Accepted') $badgeClass='badge-accepted';
                                elseif($status=='Rejected') $badgeClass='badge-rejected';
                                elseif($status=='Completed') $badgeClass='badge-completed';
                                elseif($status=='Cancelled') $badgeClass='badge-cancelled';
                                ?>
                                <span class="badge <?php echo $badgeClass; ?>"><?php echo $status; ?></span>
                            </td>
                        </tr>
                        <?php } } else { ?>
                        <tr>
                            <td colspan="6">
                                <div class="empty-state"><i class="fa-solid fa-calendar-xmark"></i><h4>No appointments booked</h4></div>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

            <!-- Patient's Medical Records -->
            <h3 style="margin-bottom:15px;font-size:16px;"><i class="fa-solid fa-notes-medical"></i> Medical History</h3>
            <?php if(count($patientRecords)>0){ foreach($patientRecords as $rec){ ?>
            <div class="detail-card">
                <h4><i class="fa-solid fa-file-medical"></i> <?php echo date('d M Y', strtotime($rec->creationDate)); ?> - Dr. <?php echo htmlentities($rec->doctorName); ?> (<?php echo htmlentities($rec->specialization); ?>)</h4>
                <div class="detail-row"><div class="detail-label">Symptoms</div><div class="detail-value"><?php echo nl2br(htmlentities($rec->symptoms)); ?></div></div>
                <div class="detail-row"><div class="detail-label">Diagnosis</div><div class="detail-value"><?php echo nl2br(htmlentities($rec->diagnosis)); ?></div></div>
                <div class="detail-row"><div class="detail-label">Treatment</div><div class="detail-value"><?php echo nl2br(htmlentities($rec->treatment)); ?></div></div>
                <?php if($rec->notes){ ?>
                <div class="detail-row"><div class="detail-label">Notes</div><div class="detail-value"><?php echo nl2br(htmlentities($rec->notes)); ?></div></div>
                <?php } ?>
            </div>
            <?php } } else { ?>
            <div class="data-table-wrapper">
                <div class="empty-state"><i class="fa-solid fa-file-medical"></i><h4>No medical records for this patient</h4></div>
            </div>
            <?php } ?>
        </main>
    </div>
    <script src="../assets/js/main.js"></script>
</body>
</html>
