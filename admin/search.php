<?php
session_start();
error_reporting(0);
include('../includes/config.php');
if(strlen($_SESSION['admin_login'])==0){
    header('location:index.php');
    exit;
}

$searchQuery = isset($_GET['q']) ? trim($_GET['q']) : '';
$patientResults = [];
$doctorResults = [];

if($searchQuery != ''){
    $param = "%$searchQuery%";
    
    // Search Patients
    $sqlP = "SELECT * FROM patients WHERE patientName LIKE :p1 OR patientEmail LIKE :p2 OR patientContact LIKE :p3";
    $qp = $dbh->prepare($sqlP);
    $qp->bindParam(':p1', $param, PDO::PARAM_STR);
    $qp->bindParam(':p2', $param, PDO::PARAM_STR);
    $qp->bindParam(':p3', $param, PDO::PARAM_STR);
    $qp->execute();
    $patientResults = $qp->fetchAll(PDO::FETCH_OBJ);
    
    // Search Doctors
    $sqlD = "SELECT * FROM doctors WHERE doctorName LIKE :d1 OR docEmail LIKE :d2 OR specialization LIKE :d3 OR contactNo LIKE :d4";
    $qd = $dbh->prepare($sqlD);
    $qd->bindParam(':d1', $param, PDO::PARAM_STR);
    $qd->bindParam(':d2', $param, PDO::PARAM_STR);
    $qd->bindParam(':d3', $param, PDO::PARAM_STR);
    $qd->bindParam(':d4', $param, PDO::PARAM_STR);
    $qd->execute();
    $doctorResults = $qd->fetchAll(PDO::FETCH_OBJ);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search | Admin Portal</title>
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
                <a href="medical-records.php"><i class="fa-solid fa-file-medical"></i> Medical Records</a>
                <a href="search.php" class="active"><i class="fa-solid fa-search"></i> Search</a>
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
                    <h1>Search Patient / Doctor</h1>
                    <p class="breadcrumb"><a href="dashboard.php">Dashboard</a> / Search</p>
                </div>
            </div>

            <!-- Search Form -->
            <div class="form-card">
                <h3><i class="fa-solid fa-magnifying-glass"></i> Search System Records</h3>
                <form method="get" style="display:flex; gap:15px;">
                    <div class="form-group" style="flex:1; margin-bottom:0;">
                        <input type="text" name="q" value="<?php echo htmlentities($searchQuery); ?>" placeholder="Search by name, email, contact number, or specialization..." required>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-search"></i> Search</button>
                    <?php if($searchQuery!=''){ ?>
                    <a href="search.php" class="btn btn-danger">Clear</a>
                    <?php } ?>
                </form>
            </div>

            <?php if($searchQuery != ''){ ?>
                <!-- Doctor Results -->
                <div class="data-table-wrapper">
                    <div class="data-table-header">
                        <h3><i class="fa-solid fa-user-doctor"></i> Doctors Matching "<?php echo htmlentities($searchQuery); ?>" (<?php echo count($doctorResults); ?>)</h3>
                    </div>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Specialization</th>
                                <th>Email</th>
                                <th>Contact</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(count($doctorResults)>0){ foreach($doctorResults as $doc){ ?>
                            <tr>
                                <td>Dr. <?php echo htmlentities($doc->doctorName); ?></td>
                                <td><?php echo htmlentities($doc->specialization); ?></td>
                                <td><?php echo htmlentities($doc->docEmail); ?></td>
                                <td><?php echo htmlentities($doc->contactNo); ?></td>
                                <td><a href="edit-doctor.php?id=<?php echo $doc->id; ?>" class="btn btn-primary btn-sm"><i class="fa-solid fa-pen-to-square"></i> Edit</a></td>
                            </tr>
                            <?php } } else { ?>
                            <tr><td colspan="5"><div class="empty-state"><h4>No doctors match this query</h4></div></td></tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <!-- Patient Results -->
                <div class="data-table-wrapper">
                    <div class="data-table-header">
                        <h3><i class="fa-solid fa-users"></i> Patients Matching "<?php echo htmlentities($searchQuery); ?>" (<?php echo count($patientResults); ?>)</h3>
                    </div>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Contact</th>
                                <th>Gender</th>
                                <th>Age</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(count($patientResults)>0){ foreach($patientResults as $pat){ ?>
                            <tr>
                                <td><?php echo htmlentities($pat->patientName); ?></td>
                                <td><?php echo htmlentities($pat->patientEmail); ?></td>
                                <td><?php echo htmlentities($pat->patientContact); ?></td>
                                <td><?php echo htmlentities($pat->patientGender); ?></td>
                                <td><?php echo htmlentities($pat->patientAge); ?></td>
                                <td><a href="edit-patient.php?id=<?php echo $pat->id; ?>" class="btn btn-primary btn-sm"><i class="fa-solid fa-eye"></i> View/Edit</a></td>
                            </tr>
                            <?php } } else { ?>
                            <tr><td colspan="6"><div class="empty-state"><h4>No patients match this query</h4></div></td></tr>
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
