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

// Count total appointments
$sql2="SELECT id FROM appointments WHERE doctorId=:did";
$query2=$dbh->prepare($sql2);
$query2->bindParam(':did',$did,PDO::PARAM_INT);
$query2->execute();
$totalAppointments=$query2->rowCount();

// Pending
$sql3="SELECT id FROM appointments WHERE doctorId=:did AND appointmentStatus='Pending'";
$query3=$dbh->prepare($sql3);
$query3->bindParam(':did',$did,PDO::PARAM_INT);
$query3->execute();
$pendingAppointments=$query3->rowCount();

// Unique patients
$sql4="SELECT DISTINCT patientId FROM appointments WHERE doctorId=:did";
$query4=$dbh->prepare($sql4);
$query4->bindParam(':did',$did,PDO::PARAM_INT);
$query4->execute();
$totalPatients=$query4->rowCount();

// Medical records count
$sql5="SELECT id FROM medical_records WHERE doctorId=:did";
$query5=$dbh->prepare($sql5);
$query5->bindParam(':did',$did,PDO::PARAM_INT);
$query5->execute();
$totalRecords=$query5->rowCount();

// Recent appointments
$sql6="SELECT a.*, p.patientName, p.patientContact, p.patientGender, p.patientAge FROM appointments a JOIN patients p ON a.patientId=p.id WHERE a.doctorId=:did ORDER BY a.creationDate DESC LIMIT 5";
$query6=$dbh->prepare($sql6);
$query6->bindParam(':did',$did,PDO::PARAM_INT);
$query6->execute();
$recentAppointments=$query6->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Doctor Portal</title>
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
                <a href="dashboard.php" class="active"><i class="fa-solid fa-house"></i> Dashboard</a>
                <a href="profile.php"><i class="fa-solid fa-user-doctor"></i> My Profile</a>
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
                    <h1>Dashboard</h1>
                    <p class="breadcrumb">Welcome back, <strong>Dr. <?php echo htmlentities($doctor->doctorName); ?></strong></p>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-calendar-check"></i></div>
                    <div class="stat-value"><?php echo $totalAppointments; ?></div>
                    <div class="stat-label">Total Appointments</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-clock"></i></div>
                    <div class="stat-value"><?php echo $pendingAppointments; ?></div>
                    <div class="stat-label">Pending Appointments</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
                    <div class="stat-value"><?php echo $totalPatients; ?></div>
                    <div class="stat-label">Total Patients</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-file-medical"></i></div>
                    <div class="stat-value"><?php echo $totalRecords; ?></div>
                    <div class="stat-label">Medical Records</div>
                </div>
            </div>

            <div class="data-table-wrapper">
                <div class="data-table-header">
                    <h3><i class="fa-solid fa-clock-rotate-left"></i> Recent Appointments</h3>
                    <a href="appointments.php" class="btn btn-primary btn-sm">View All</a>
                </div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Patient</th>
                            <th>Gender</th>
                            <th>Age</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $cnt=1;
                        if(count($recentAppointments)>0){
                            foreach($recentAppointments as $row){ ?>
                        <tr>
                            <td><?php echo $cnt++; ?></td>
                            <td><?php echo htmlentities($row->patientName); ?></td>
                            <td><?php echo htmlentities($row->patientGender); ?></td>
                            <td><?php echo htmlentities($row->patientAge); ?></td>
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
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="fa-solid fa-calendar-xmark"></i>
                                    <h4>No appointments yet</h4>
                                    <p>Your appointments will appear here</p>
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
