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

// Get all prescriptions
$sql2="SELECT p.*, d.doctorName, d.specialization FROM prescriptions p JOIN doctors d ON p.doctorId=d.id WHERE p.patientId=:pid ORDER BY p.creationDate DESC";
$query2=$dbh->prepare($sql2);
$query2->bindParam(':pid',$pid,PDO::PARAM_INT);
$query2->execute();
$prescriptions=$query2->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prescriptions | Patient Portal</title>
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
                <a href="medical-history.php"><i class="fa-solid fa-file-medical"></i> Medical Records</a>
                <a href="prescriptions.php" class="active"><i class="fa-solid fa-prescription"></i> Prescriptions</a>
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
                    <h1>My Prescriptions</h1>
                    <p class="breadcrumb"><a href="dashboard.php">Dashboard</a> / Prescriptions</p>
                </div>
            </div>

            <div class="data-table-wrapper">
                <div class="data-table-header">
                    <h3><i class="fa-solid fa-prescription"></i> All Prescriptions (<?php echo count($prescriptions); ?>)</h3>
                </div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Doctor</th>
                            <th>Medicine</th>
                            <th>Dosage</th>
                            <th>Duration</th>
                            <th>Instructions</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $cnt=1;
                        if(count($prescriptions)>0){
                            foreach($prescriptions as $pres){ ?>
                        <tr>
                            <td><?php echo $cnt++; ?></td>
                            <td>Dr. <?php echo htmlentities($pres->doctorName); ?></td>
                            <td><strong><?php echo htmlentities($pres->medicineName); ?></strong></td>
                            <td><?php echo htmlentities($pres->dosage); ?></td>
                            <td><?php echo htmlentities($pres->duration); ?></td>
                            <td><?php echo htmlentities($pres->instructions); ?></td>
                            <td><?php echo date('d M Y', strtotime($pres->creationDate)); ?></td>
                        </tr>
                        <?php } } else { ?>
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="fa-solid fa-prescription"></i>
                                    <h4>No prescriptions found</h4>
                                    <p>Your prescriptions will appear here after consultations</p>
                                </div>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
    <script src="assets/js/main.js"></script>
</body>
</html>
