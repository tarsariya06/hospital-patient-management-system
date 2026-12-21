<?php
session_start();
error_reporting(0);
include('../includes/config.php');
if(strlen($_SESSION['admin_login'])==0){
    header('location:index.php');
    exit;
}

// Accept / Reject / Complete / Delete
if(isset($_GET['accept'])){
    $aid=intval($_GET['accept']);
    $sql="UPDATE appointments SET appointmentStatus='Accepted' WHERE id=:aid";
    $query=$dbh->prepare($sql);
    $query->bindParam(':aid',$aid,PDO::PARAM_INT);
    $query->execute();
    $success="Appointment marked as Accepted!";
}
if(isset($_GET['reject'])){
    $aid=intval($_GET['reject']);
    $sql="UPDATE appointments SET appointmentStatus='Rejected' WHERE id=:aid";
    $query=$dbh->prepare($sql);
    $query->bindParam(':aid',$aid,PDO::PARAM_INT);
    $query->execute();
    $success="Appointment marked as Rejected!";
}
if(isset($_GET['complete'])){
    $aid=intval($_GET['complete']);
    $sql="UPDATE appointments SET appointmentStatus='Completed' WHERE id=:aid";
    $query=$dbh->prepare($sql);
    $query->bindParam(':aid',$aid,PDO::PARAM_INT);
    $query->execute();
    $success="Appointment marked as Completed!";
}
if(isset($_GET['del'])){
    $aid=intval($_GET['del']);
    $sql="DELETE FROM appointments WHERE id=:aid";
    $query=$dbh->prepare($sql);
    $query->bindParam(':aid',$aid,PDO::PARAM_INT);
    $query->execute();
    $success="Appointment deleted successfully!";
}

// Filter
$statusFilter = isset($_GET['status']) ? $_GET['status'] : '';

// Query
$sql="SELECT a.*, p.patientName, p.patientContact, d.doctorName, d.specialization FROM appointments a JOIN patients p ON a.patientId=p.id JOIN doctors d ON a.doctorId=d.id";
if($statusFilter!=''){
    $sql.=" WHERE a.appointmentStatus=:status";
}
$sql.=" ORDER BY a.creationDate DESC";
$query=$dbh->prepare($sql);
if($statusFilter!=''){
    $query->bindParam(':status',$statusFilter,PDO::PARAM_STR);
}
$query->execute();
$appointments=$query->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Management | Admin Portal</title>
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
                <a href="appointments.php" class="active"><i class="fa-solid fa-calendar-check"></i> Appointments</a>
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
                    <h1>Appointment Management</h1>
                    <p class="breadcrumb"><a href="dashboard.php">Dashboard</a> / Appointments</p>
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
                        <option value="">All Statuses</option>
                        <option value="Pending" <?php if($statusFilter=='Pending') echo 'selected'; ?>>Pending</option>
                        <option value="Accepted" <?php if($statusFilter=='Accepted') echo 'selected'; ?>>Accepted</option>
                        <option value="Rejected" <?php if($statusFilter=='Rejected') echo 'selected'; ?>>Rejected</option>
                        <option value="Completed" <?php if($statusFilter=='Completed') echo 'selected'; ?>>Completed</option>
                        <option value="Cancelled" <?php if($statusFilter=='Cancelled') echo 'selected'; ?>>Cancelled</option>
                    </select>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter"></i> Filter</button>
                    <?php if($statusFilter!=''){ ?>
                    <a href="appointments.php" class="btn btn-danger btn-sm">Clear Filter</a>
                    <?php } ?>
                </form>
            </div>

            <div class="data-table-wrapper">
                <div class="data-table-header">
                    <h3><i class="fa-solid fa-calendar-check"></i> All Appointments (<?php echo count($appointments); ?>)</h3>
                </div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Patient</th>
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
                            <td><?php echo htmlentities($row->patientName); ?></td>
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
                                <div class="action-btns">
                                    <?php if($status=='Pending'){ ?>
                                    <a href="appointments.php?accept=<?php echo $row->id; ?>" class="btn btn-success btn-sm" title="Accept"><i class="fa-solid fa-check"></i></a>
                                    <a href="appointments.php?reject=<?php echo $row->id; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Reject this appointment?')" title="Reject"><i class="fa-solid fa-xmark"></i></a>
                                    <?php } elseif($status=='Accepted'){ ?>
                                    <a href="appointments.php?complete=<?php echo $row->id; ?>" class="btn btn-primary btn-sm" title="Mark Completed"><i class="fa-solid fa-check-double"></i></a>
                                    <?php } ?>
                                    <a href="appointments.php?del=<?php echo $row->id; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this record entirely?')" title="Delete"><i class="fa-solid fa-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                        <?php } } else { ?>
                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <i class="fa-solid fa-calendar-xmark"></i>
                                    <h4>No appointments found</h4>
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
