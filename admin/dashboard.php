<?php
session_start();
error_reporting(0);
include('../includes/config.php');
if(strlen($_SESSION['admin_login'])==0){
    header('location:index.php');
    exit;
}

// Count doctors
$sql1="SELECT id FROM doctors";
$query1=$dbh->prepare($sql1);
$query1->execute();
$totalDoctors=$query1->rowCount();

// Count patients
$sql2="SELECT id FROM patients";
$query2=$dbh->prepare($sql2);
$query2->execute();
$totalPatients=$query2->rowCount();

// Count appointments
$sql3="SELECT id FROM appointments";
$query3=$dbh->prepare($sql3);
$query3->execute();
$totalAppointments=$query3->rowCount();

// Pending appointments
$sql4="SELECT id FROM appointments WHERE appointmentStatus='Pending'";
$query4=$dbh->prepare($sql4);
$query4->execute();
$pendingAppointments=$query4->rowCount();

// Recent appointments
$sql5="SELECT a.*, d.doctorName, d.specialization, p.patientName FROM appointments a JOIN doctors d ON a.doctorId=d.id JOIN patients p ON a.patientId=p.id ORDER BY a.creationDate DESC LIMIT 10";
$query5=$dbh->prepare($sql5);
$query5->execute();
$recentAppointments=$query5->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Admin Portal</title>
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
                <a href="dashboard.php" class="active"><i class="fa-solid fa-house"></i> Dashboard</a>
                <div class="nav-label">Management</div>
                <a href="manage-doctors.php"><i class="fa-solid fa-user-doctor"></i> Manage Doctors</a>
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
                    <h1>Admin Dashboard</h1>
                    <p class="breadcrumb">Welcome back, <strong><?php echo htmlentities($_SESSION['admin_login']); ?></strong></p>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-user-doctor"></i></div>
                    <div class="stat-value"><?php echo $totalDoctors; ?></div>
                    <div class="stat-label">Total Doctors</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
                    <div class="stat-value"><?php echo $totalPatients; ?></div>
                    <div class="stat-label">Total Patients</div>
                </div>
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
                            <th>Doctor</th>
                            <th>Specialization</th>
                            <th>Date</th>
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
                            <td>Dr. <?php echo htmlentities($row->doctorName); ?></td>
                            <td><?php echo htmlentities($row->specialization); ?></td>
                            <td><?php echo htmlentities($row->appointmentDate); ?></td>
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
                                <div class="empty-state"><i class="fa-solid fa-calendar-xmark"></i><h4>No appointments yet</h4></div>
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
