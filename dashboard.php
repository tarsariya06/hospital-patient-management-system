<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['patient_login'])==0){
    header('location:index.php');
    exit;
}

// Get patient info
$pid=$_SESSION['patient_id'];
$sql="SELECT * FROM patients WHERE id=:pid";
$query=$dbh->prepare($sql);
$query->bindParam(':pid',$pid,PDO::PARAM_INT);
$query->execute();
$patient=$query->fetch(PDO::FETCH_OBJ);

// Count appointments
$sql2="SELECT id FROM appointments WHERE patientId=:pid";
$query2=$dbh->prepare($sql2);
$query2->bindParam(':pid',$pid,PDO::PARAM_INT);
$query2->execute();
$totalAppointments=$query2->rowCount();

// Count pending
$sql3="SELECT id FROM appointments WHERE patientId=:pid AND appointmentStatus='Pending'";
$query3=$dbh->prepare($sql3);
$query3->bindParam(':pid',$pid,PDO::PARAM_INT);
$query3->execute();
$pendingAppointments=$query3->rowCount();

// Count accepted
$sql4="SELECT id FROM appointments WHERE patientId=:pid AND appointmentStatus='Accepted'";
$query4=$dbh->prepare($sql4);
$query4->bindParam(':pid',$pid,PDO::PARAM_INT);
$query4->execute();
$acceptedAppointments=$query4->rowCount();

// Count medical records
$sql5="SELECT id FROM medical_records WHERE patientId=:pid";
$query5=$dbh->prepare($sql5);
$query5->bindParam(':pid',$pid,PDO::PARAM_INT);
$query5->execute();
$totalRecords=$query5->rowCount();

// Recent appointments
$sql6="SELECT a.*, d.doctorName, d.specialization FROM appointments a JOIN doctors d ON a.doctorId=d.id WHERE a.patientId=:pid ORDER BY a.creationDate DESC LIMIT 5";
$query6=$dbh->prepare($sql6);
$query6->bindParam(':pid',$pid,PDO::PARAM_INT);
$query6->execute();
$recentAppointments=$query6->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Patient Portal</title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="docs_assets/medipulse_primary_logo.jpg" type="image/jpeg">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="dashboard-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <img src="docs_assets/medipulse_primary_logo.jpg" alt="MediPulse Logo" class="sidebar-logo-img">
                <div>
                    <h2>MediPulse</h2>
                    <span>Patient Panel</span>
                </div>
            </div>
            <nav class="sidebar-nav">
                <div class="nav-label">Main</div>
                <a href="dashboard.php" class="active"><i class="fa-solid fa-house"></i> Dashboard</a>
                <a href="profile.php"><i class="fa-solid fa-user"></i> My Profile</a>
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
                    <div class="user-details">
                        <h4><?php echo htmlentities($patient->patientName); ?></h4>
                        <p>Patient</p>
                    </div>
                </div>
                <a href="logout.php" style="display:flex;align-items:center;gap:8px;padding:10px 12px;margin-top:8px;color:var(--danger);font-size:13px;font-weight:500;"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="top-bar">
                <div>
                    <h1>Dashboard</h1>
                    <p class="breadcrumb">Welcome back, <strong><?php echo htmlentities($patient->patientName); ?></strong></p>
                </div>
            </div>

            <!-- Stats -->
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
                    <div class="stat-icon"><i class="fa-solid fa-check-circle"></i></div>
                    <div class="stat-value"><?php echo $acceptedAppointments; ?></div>
                    <div class="stat-label">Accepted Appointments</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-file-medical"></i></div>
                    <div class="stat-value"><?php echo $totalRecords; ?></div>
                    <div class="stat-label">Medical Records</div>
                </div>
            </div>

            <!-- Recent Appointments Table -->
            <div class="data-table-wrapper">
                <div class="data-table-header">
                    <h3><i class="fa-solid fa-clock-rotate-left"></i> Recent Appointments</h3>
                    <a href="my-appointments.php" class="btn btn-primary btn-sm">View All</a>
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
                        if(count($recentAppointments)>0){
                            foreach($recentAppointments as $row){ ?>
                        <tr>
                            <td><?php echo $cnt++; ?></td>
                            <td><?php echo htmlentities($row->doctorName); ?></td>
                            <td><?php echo htmlentities($row->specialization); ?></td>
                            <td><?php echo htmlentities($row->appointmentDate); ?></td>
                            <td><?php echo htmlentities($row->appointmentTime); ?></td>
                            <td>
                                <?php 
                                $status = $row->appointmentStatus;
                                $badgeClass = 'badge-pending';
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
                                <div class="empty-state">
                                    <i class="fa-solid fa-calendar-xmark"></i>
                                    <h4>No appointments yet</h4>
                                    <p>Book your first appointment with a doctor</p>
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
