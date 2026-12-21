<?php
session_start();
error_reporting(0);
include('../includes/config.php');
if(strlen($_SESSION['admin_login'])==0){
    header('location:index.php');
    exit;
}

// Delete record
if(isset($_GET['del'])){
    $rid=intval($_GET['del']);
    $sql="DELETE FROM medical_records WHERE id=:rid";
    $query=$dbh->prepare($sql);
    $query->bindParam(':rid',$rid,PDO::PARAM_INT);
    $query->execute();
    
    // Also delete prescriptions linked
    $sqlP="DELETE FROM prescriptions WHERE recordId=:rid";
    $qp=$dbh->prepare($sqlP);
    $qp->bindParam(':rid',$rid,PDO::PARAM_INT);
    $qp->execute();
    
    $success="Medical record and prescriptions deleted!";
}

// Fetch all medical records
$sql="SELECT mr.*, p.patientName, p.patientContact, p.patientGender, p.patientAge, d.doctorName, d.specialization FROM medical_records mr JOIN patients p ON mr.patientId=p.id JOIN doctors d ON mr.doctorId=d.id ORDER BY mr.creationDate DESC";
$query=$dbh->prepare($sql);
$query->execute();
$records=$query->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical Records & Prescriptions | Admin Portal</title>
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
                <a href="medical-records.php" class="active"><i class="fa-solid fa-file-medical"></i> Medical Records</a>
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
                    <h1>Medical Records & Prescriptions</h1>
                    <p class="breadcrumb"><a href="dashboard.php">Dashboard</a> / Medical Records</p>
                </div>
            </div>

            <?php if(isset($success)){ ?>
                <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?php echo $success; ?></div>
            <?php } ?>

            <?php if(count($records)>0){ 
                foreach($records as $rec){ ?>
            <div class="detail-card">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
                    <h4 style="margin-bottom:0;"><i class="fa-solid fa-notes-medical"></i> Record #<?php echo $rec->id; ?> - <?php echo date('d M Y', strtotime($rec->creationDate)); ?></h4>
                    <a href="medical-records.php?del=<?php echo $rec->id; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this medical record and all related prescriptions?')"><i class="fa-solid fa-trash"></i> Delete Record</a>
                </div>
                
                <div class="detail-row">
                    <div class="detail-label">Patient</div>
                    <div class="detail-value"><strong><?php echo htmlentities($rec->patientName); ?></strong> (<?php echo htmlentities($rec->patientGender); ?>, Age: <?php echo htmlentities($rec->patientAge); ?>, Contact: <?php echo htmlentities($rec->patientContact); ?>)</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Attending Doctor</div>
                    <div class="detail-value">Dr. <?php echo htmlentities($rec->doctorName); ?> (<?php echo htmlentities($rec->specialization); ?>)</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Symptoms</div>
                    <div class="detail-value"><?php echo nl2br(htmlentities($rec->symptoms)); ?></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Diagnosis</div>
                    <div class="detail-value"><?php echo nl2br(htmlentities($rec->diagnosis)); ?></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Treatment</div>
                    <div class="detail-value"><?php echo nl2br(htmlentities($rec->treatment)); ?></div>
                </div>
                <?php if($rec->notes){ ?>
                <div class="detail-row">
                    <div class="detail-label">Doctor Notes</div>
                    <div class="detail-value"><?php echo nl2br(htmlentities($rec->notes)); ?></div>
                </div>
                <?php } ?>

                <?php
                // Prescriptions
                $sqlP="SELECT * FROM prescriptions WHERE recordId=:rid";
                $qp=$dbh->prepare($sqlP);
                $qp->bindParam(':rid',$rec->id,PDO::PARAM_INT);
                $qp->execute();
                $prescriptions=$qp->fetchAll(PDO::FETCH_OBJ);
                if(count($prescriptions)>0){ ?>
                <div style="margin-top:15px;padding-top:15px;border-top:1px solid var(--border-color);">
                    <h4 style="font-size:14px;margin-bottom:10px;"><i class="fa-solid fa-prescription"></i> Prescribed Medicines</h4>
                    <table class="data-table" style="font-size:13px;">
                        <thead>
                            <tr>
                                <th>Medicine</th>
                                <th>Dosage</th>
                                <th>Duration</th>
                                <th>Instructions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($prescriptions as $p){ ?>
                            <tr>
                                <td><strong><?php echo htmlentities($p->medicineName); ?></strong></td>
                                <td><?php echo htmlentities($p->dosage); ?></td>
                                <td><?php echo htmlentities($p->duration); ?></td>
                                <td><?php echo htmlentities($p->instructions); ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
                <?php } ?>
            </div>
            <?php } } else { ?>
            <div class="data-table-wrapper">
                <div class="empty-state">
                    <i class="fa-solid fa-file-medical"></i>
                    <h4>No medical records created yet</h4>
                </div>
            </div>
            <?php } ?>
        </main>
    </div>
    <script src="../assets/js/main.js"></script>
</body>
</html>
