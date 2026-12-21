<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['patient_login'])==0){
    header('location:index.php');
    exit;
}

$pid=$_SESSION['patient_id'];

// Cancel appointment
if(isset($_GET['cancel'])){
    $aid=$_GET['cancel'];
    $sql="UPDATE appointments SET appointmentStatus='Cancelled' WHERE id=:aid AND patientId=:pid AND appointmentStatus='Pending'";
    $query=$dbh->prepare($sql);
    $query->bindParam(':aid',$aid,PDO::PARAM_INT);
    $query->bindParam(':pid',$pid,PDO::PARAM_INT);
    $query->execute();
    $success="Appointment cancelled successfully!";
}

// Get patient info
$sql="SELECT * FROM patients WHERE id=:pid";
$query=$dbh->prepare($sql);
$query->bindParam(':pid',$pid,PDO::PARAM_INT);
$query->execute();
$patient=$query->fetch(PDO::FETCH_OBJ);

// Filter
$statusFilter = isset($_GET['status']) ? $_GET['status'] : '';

// Get appointments
$sql2="SELECT a.*, d.doctorName, d.specialization FROM appointments a JOIN doctors d ON a.doctorId=d.id WHERE a.patientId=:pid";
if($statusFilter!=''){
    $sql2.=" AND a.appointmentStatus=:status";
}
$sql2.=" ORDER BY a.creationDate DESC";
$query2=$dbh->prepare($sql2);
$query2->bindParam(':pid',$pid,PDO::PARAM_INT);
if($statusFilter!=''){
    $query2->bindParam(':status',$statusFilter,PDO::PARAM_STR);
}
$query2->execute();
$appointments=$query2->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments | Patient Portal</title>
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
                <a href="my-appointments.php" class="active"><i class="fa-solid fa-calendar-check"></i> My Appointments</a>
                <div class="nav-label">Health</div>
                <a href="medical-history.php"><i class="fa-solid fa-file-medical"></i> Medical Records</a>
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
                    <h1>My Appointments</h1>
                    <p class="breadcrumb"><a href="dashboard.php">Dashboard</a> / My Appointments</p>
                </div>
                <div class="top-bar-actions">
                    <a href="book-appointment.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> New Appointment</a>
                </div>
            </div>

            <?php if(isset($success)){ ?>
                <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?php echo $success; ?></div>
            <?php } ?>

            <!-- Filter -->
            <div class="form-card" style="padding:15px 20px;margin-bottom:20px;">
                <form method="get" style="display:flex;align-items:center;gap:12px;">
                    <label style="font-size:13px;font-weight:600;color:var(--text-secondary);white-space:nowrap;">Filter by Status:</label>
                    <select name="status" style="width:200px;padding:8px 12px;background:var(--bg-dark);border:1px solid var(--border-color);border-radius:var(--radius-sm);color:var(--text-primary);font-size:13px;font-family:'Inter',sans-serif;outline:none;">
                        <option value="">All</option>
                        <option value="Pending" <?php if($statusFilter=='Pending') echo 'selected'; ?>>Pending</option>
                        <option value="Accepted" <?php if($statusFilter=='Accepted') echo 'selected'; ?>>Accepted</option>
                        <option value="Rejected" <?php if($statusFilter=='Rejected') echo 'selected'; ?>>Rejected</option>
                        <option value="Completed" <?php if($statusFilter=='Completed') echo 'selected'; ?>>Completed</option>
                        <option value="Cancelled" <?php if($statusFilter=='Cancelled') echo 'selected'; ?>>Cancelled</option>
                    </select>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter"></i> Filter</button>
                </form>
            </div>

            <!-- Appointments Table -->
            <div class="data-table-wrapper">
                <div class="data-table-header">
                    <h3><i class="fa-solid fa-calendar-check"></i> Appointments (<?php echo count($appointments); ?>)</h3>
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
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $cnt=1;
                        if(count($appointments)>0){
                            foreach($appointments as $row){ ?>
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
                            <td>
                                <?php if($status=='Pending'){ ?>
                                <a href="my-appointments.php?cancel=<?php echo $row->id; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Cancel this appointment?')"><i class="fa-solid fa-xmark"></i> Cancel</a>
                                <?php } else { echo '-'; } ?>
                            </td>
                        </tr>
                        <?php } } else { ?>
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="fa-solid fa-calendar-xmark"></i>
                                    <h4>No appointments found</h4>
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
