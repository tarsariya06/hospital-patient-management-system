<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['patient_login'])==0){
    header('location:index.php');
    exit;
}

$pid=$_SESSION['patient_id'];

// Get patient info
$sql="SELECT * FROM patients WHERE id=:pid";
$query=$dbh->prepare($sql);
$query->bindParam(':pid',$pid,PDO::PARAM_INT);
$query->execute();
$patient=$query->fetch(PDO::FETCH_OBJ);

// Get medical records
$sql2="SELECT mr.*, d.doctorName, d.specialization FROM medical_records mr JOIN doctors d ON mr.doctorId=d.id WHERE mr.patientId=:pid ORDER BY mr.creationDate DESC";
$query2=$dbh->prepare($sql2);
$query2->bindParam(':pid',$pid,PDO::PARAM_INT);
$query2->execute();
$records=$query2->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical Records | Patient Portal</title>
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
                <a href="profile.php"><i class="fa-solid fa-user"></i> My Profile</a>
                <div class="nav-label">Appointments</div>
                <a href="book-appointment.php"><i class="fa-solid fa-calendar-plus"></i> Book Appointment</a>
                <a href="my-appointments.php"><i class="fa-solid fa-calendar-check"></i> My Appointments</a>
                <div class="nav-label">Health</div>
                <a href="medical-history.php" class="active"><i class="fa-solid fa-file-medical"></i> Medical Records</a>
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
                    <h1>Medical Records</h1>
                    <p class="breadcrumb"><a href="dashboard.php">Dashboard</a> / Medical Records</p>
                </div>
            </div>

            <?php if(count($records)>0){ 
                foreach($records as $rec){ ?>
            <div class="detail-card">
                <h4><i class="fa-solid fa-notes-medical"></i> Record - <?php echo date('d M Y', strtotime($rec->creationDate)); ?></h4>
                <div class="detail-row">
                    <div class="detail-label">Doctor</div>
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
                // Get prescriptions for this record
                $sql3="SELECT * FROM prescriptions WHERE recordId=:rid";
                $query3=$dbh->prepare($sql3);
                $query3->bindParam(':rid',$rec->id,PDO::PARAM_INT);
                $query3->execute();
                $prescriptions=$query3->fetchAll(PDO::FETCH_OBJ);
                if(count($prescriptions)>0){ ?>
                <div style="margin-top:15px;padding-top:15px;border-top:1px solid var(--border-color);">
                    <h4 style="font-size:14px;margin-bottom:10px;"><i class="fa-solid fa-prescription"></i> Prescriptions</h4>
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
                            <?php foreach($prescriptions as $pres){ ?>
                            <tr>
                                <td><?php echo htmlentities($pres->medicineName); ?></td>
                                <td><?php echo htmlentities($pres->dosage); ?></td>
                                <td><?php echo htmlentities($pres->duration); ?></td>
                                <td><?php echo htmlentities($pres->instructions); ?></td>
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
                    <h4>No medical records found</h4>
                    <p>Your medical records will appear here after doctor consultations</p>
                </div>
            </div>
            <?php } ?>
        </main>
    </div>
    <script src="assets/js/main.js"></script>
</body>
</html>
