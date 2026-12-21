<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['patient_login'])==0){
    header('location:index.php');
    exit;
}

$pid=$_SESSION['patient_id'];

// Book appointment
if(isset($_POST['book'])){
    $docid=$_POST['doctor'];
    $date=$_POST['date'];
    $time=$_POST['time'];
    $tomorrow = date('Y-m-d', strtotime('+1 day'));
    if(strtotime($date) < strtotime($tomorrow)){
        $error = "Appointments cannot be booked for today or past dates. Please select a date from tomorrow onwards.";
    } else {
        $sql="INSERT INTO appointments(doctorId,patientId,appointmentDate,appointmentTime) VALUES(:docid,:pid,:date,:time)";
        $query=$dbh->prepare($sql);
        $query->bindParam(':docid',$docid,PDO::PARAM_INT);
        $query->bindParam(':pid',$pid,PDO::PARAM_INT);
        $query->bindParam(':date',$date,PDO::PARAM_STR);
        $query->bindParam(':time',$time,PDO::PARAM_STR);
        $query->execute();
        $success="Appointment booked successfully! Waiting for doctor's confirmation.";
    }
}

// Get patient info
$sql="SELECT * FROM patients WHERE id=:pid";
$query=$dbh->prepare($sql);
$query->bindParam(':pid',$pid,PDO::PARAM_INT);
$query->execute();
$patient=$query->fetch(PDO::FETCH_OBJ);

// Get all doctors
$sql2="SELECT * FROM doctors ORDER BY doctorName ASC";
$query2=$dbh->prepare($sql2);
$query2->execute();
$doctors=$query2->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment | Patient Portal</title>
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
                <a href="book-appointment.php" class="active"><i class="fa-solid fa-calendar-plus"></i> Book Appointment</a>
                <a href="my-appointments.php"><i class="fa-solid fa-calendar-check"></i> My Appointments</a>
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
                    <h1>Book Appointment</h1>
                    <p class="breadcrumb"><a href="dashboard.php">Dashboard</a> / Book Appointment</p>
                </div>
            </div>

            <?php if(isset($error)){ ?>
                <div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation"></i> <?php echo $error; ?></div>
            <?php } ?>
            <?php if(isset($success)){ ?>
                <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?php echo $success; ?></div>
            <?php } ?>

            <!-- Book Form -->
            <div class="form-card">
                <h3><i class="fa-solid fa-calendar-plus"></i> Schedule an Appointment</h3>
                <form method="post">
                    <div class="form-group">
                        <label>Select Doctor</label>
                        <select name="doctor" required>
                            <option value="">-- Choose a Doctor --</option>
                            <?php foreach($doctors as $doc){ ?>
                            <option value="<?php echo $doc->id; ?>">Dr. <?php echo htmlentities($doc->doctorName); ?> (<?php echo htmlentities($doc->specialization); ?>)</option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Appointment Date</label>
                            <input type="date" name="date" required min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
                        </div>
                        <div class="form-group">
                            <label>Appointment Time</label>
                            <input type="time" name="time" required>
                        </div>
                    </div>
                    <button type="submit" name="book" class="btn btn-primary"><i class="fa-solid fa-check"></i> Book Appointment</button>
                </form>
            </div>

            <!-- Doctor List -->
            <div class="data-table-wrapper">
                <div class="data-table-header">
                    <h3><i class="fa-solid fa-user-doctor"></i> Available Doctors</h3>
                </div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Doctor Name</th>
                            <th>Specialization</th>
                            <th>Email</th>
                            <th>Contact</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $cnt=1;
                        if(count($doctors)>0){
                            foreach($doctors as $doc){ ?>
                        <tr>
                            <td><?php echo $cnt++; ?></td>
                            <td>Dr. <?php echo htmlentities($doc->doctorName); ?></td>
                            <td><?php echo htmlentities($doc->specialization); ?></td>
                            <td><?php echo htmlentities($doc->docEmail); ?></td>
                            <td><?php echo htmlentities($doc->contactNo); ?></td>
                        </tr>
                        <?php } } else { ?>
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <i class="fa-solid fa-user-doctor"></i>
                                    <h4>No doctors available</h4>
                                    <p>Please check back later</p>
                                </div>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
    <script src="assets/js/main.js?v=<?php echo time(); ?>"></script>
</body>
</html>
