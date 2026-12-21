<?php
session_start();
error_reporting(0);
include('../includes/config.php');
if(strlen($_SESSION['doctor_login'])==0){
    header('location:index.php');
    exit;
}

$did=$_SESSION['doctor_id'];

// Get doctor info
$sql="SELECT * FROM doctors WHERE id=:did";
$query=$dbh->prepare($sql);
$query->bindParam(':did',$did,PDO::PARAM_INT);
$query->execute();
$doctor=$query->fetch(PDO::FETCH_OBJ);

// Get unique patients for this doctor
$sql2="SELECT DISTINCT p.* FROM patients p JOIN appointments a ON p.id=a.patientId WHERE a.doctorId=:did ORDER BY p.patientName ASC";
$query2=$dbh->prepare($sql2);
$query2->bindParam(':did',$did,PDO::PARAM_INT);
$query2->execute();
$patients=$query2->fetchAll(PDO::FETCH_OBJ);

// View patient details
$viewPatient = null;
if(isset($_GET['view'])){
    $vpid=$_GET['view'];
    $sql3="SELECT * FROM patients WHERE id=:vpid";
    $query3=$dbh->prepare($sql3);
    $query3->bindParam(':vpid',$vpid,PDO::PARAM_INT);
    $query3->execute();
    $viewPatient=$query3->fetch(PDO::FETCH_OBJ);
    
    // Get medical records for this patient by this doctor
    $sql4="SELECT * FROM medical_records WHERE patientId=:vpid AND doctorId=:did ORDER BY creationDate DESC";
    $query4=$dbh->prepare($sql4);
    $query4->bindParam(':vpid',$vpid,PDO::PARAM_INT);
    $query4->bindParam(':did',$did,PDO::PARAM_INT);
    $query4->execute();
    $patientRecords=$query4->fetchAll(PDO::FETCH_OBJ);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Patients | Doctor Portal</title>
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
                <a href="profile.php"><i class="fa-solid fa-user-doctor"></i> My Profile</a>
                <div class="nav-label">Patients</div>
                <a href="appointments.php"><i class="fa-solid fa-calendar-check"></i> Appointments</a>
                <a href="patients.php" class="active"><i class="fa-solid fa-users"></i> My Patients</a>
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
                    <h1><?php echo $viewPatient ? 'Patient Details' : 'My Patients'; ?></h1>
                    <p class="breadcrumb"><a href="dashboard.php">Dashboard</a> / <?php echo $viewPatient ? '<a href="patients.php">Patients</a> / Details' : 'Patients'; ?></p>
                </div>
            </div>

            <?php if($viewPatient){ ?>
            <!-- Patient Details View -->
            <div class="detail-card">
                <h4><i class="fa-solid fa-user"></i> Patient Information</h4>
                <div class="detail-row"><div class="detail-label">Name</div><div class="detail-value"><?php echo htmlentities($viewPatient->patientName); ?></div></div>
                <div class="detail-row"><div class="detail-label">Email</div><div class="detail-value"><?php echo htmlentities($viewPatient->patientEmail); ?></div></div>
                <div class="detail-row"><div class="detail-label">Contact</div><div class="detail-value"><?php echo htmlentities($viewPatient->patientContact); ?></div></div>
                <div class="detail-row"><div class="detail-label">Gender</div><div class="detail-value"><?php echo htmlentities($viewPatient->patientGender); ?></div></div>
                <div class="detail-row"><div class="detail-label">Age</div><div class="detail-value"><?php echo htmlentities($viewPatient->patientAge); ?></div></div>
                <div class="detail-row"><div class="detail-label">Address</div><div class="detail-value"><?php echo htmlentities($viewPatient->patientAddress); ?></div></div>
            </div>

            <!-- Medical History -->
            <h3 style="margin-bottom:15px;font-size:16px;"><i class="fa-solid fa-notes-medical"></i> Medical History (by you)</h3>
            <?php if(count($patientRecords)>0){ foreach($patientRecords as $rec){ ?>
            <div class="detail-card">
                <h4><i class="fa-solid fa-file-medical"></i> <?php echo date('d M Y', strtotime($rec->creationDate)); ?></h4>
                <div class="detail-row"><div class="detail-label">Symptoms</div><div class="detail-value"><?php echo nl2br(htmlentities($rec->symptoms)); ?></div></div>
                <div class="detail-row"><div class="detail-label">Diagnosis</div><div class="detail-value"><?php echo nl2br(htmlentities($rec->diagnosis)); ?></div></div>
                <div class="detail-row"><div class="detail-label">Treatment</div><div class="detail-value"><?php echo nl2br(htmlentities($rec->treatment)); ?></div></div>
                <?php if($rec->notes){ ?>
                <div class="detail-row"><div class="detail-label">Notes</div><div class="detail-value"><?php echo nl2br(htmlentities($rec->notes)); ?></div></div>
                <?php } ?>
            </div>
            <?php } } else { ?>
            <div class="data-table-wrapper">
                <div class="empty-state"><i class="fa-solid fa-file-medical"></i><h4>No records found for this patient</h4></div>
            </div>
            <?php } ?>

            <a href="add-record.php?pid=<?php echo $viewPatient->id; ?>" class="btn btn-primary" style="margin-top:10px;"><i class="fa-solid fa-plus"></i> Add Medical Record</a>

            <?php } else { ?>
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
                            <td>
                                <div class="action-btns">
                                    <a href="patients.php?view=<?php echo $pat->id; ?>" class="btn btn-primary btn-sm" title="View"><i class="fa-solid fa-eye"></i></a>
                                    <a href="add-record.php?pid=<?php echo $pat->id; ?>" class="btn btn-warning btn-sm" title="Add Record"><i class="fa-solid fa-notes-medical"></i></a>
                                </div>
                            </td>
                        </tr>
                        <?php } } else { ?>
                        <tr>
                            <td colspan="7">
                                <div class="empty-state"><i class="fa-solid fa-users"></i><h4>No patients yet</h4></div>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <?php } ?>
        </main>
    </div>
    <script src="../assets/js/main.js"></script>
</body>
</html>
