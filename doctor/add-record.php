<?php
session_start();
error_reporting(0);
include('../includes/config.php');
if(strlen($_SESSION['doctor_login'])==0){
    header('location:index.php');
    exit;
}

$did=$_SESSION['doctor_id'];

// Add medical record and prescription
if(isset($_POST['addrecord'])){
    $patientId=$_POST['patient'];
    $appointmentId=$_POST['appointment'];
    $symptoms=$_POST['symptoms'];
    $diagnosis=$_POST['diagnosis'];
    $treatment=$_POST['treatment'];
    $notes=$_POST['notes'];
    
    // Insert medical record
    $sql="INSERT INTO medical_records(patientId,doctorId,appointmentId,symptoms,diagnosis,treatment,notes) VALUES(:pid,:did,:aid,:symptoms,:diagnosis,:treatment,:notes)";
    $query=$dbh->prepare($sql);
    $query->bindParam(':pid',$patientId,PDO::PARAM_INT);
    $query->bindParam(':did',$did,PDO::PARAM_INT);
    $query->bindParam(':aid',$appointmentId,PDO::PARAM_INT);
    $query->bindParam(':symptoms',$symptoms,PDO::PARAM_STR);
    $query->bindParam(':diagnosis',$diagnosis,PDO::PARAM_STR);
    $query->bindParam(':treatment',$treatment,PDO::PARAM_STR);
    $query->bindParam(':notes',$notes,PDO::PARAM_STR);
    $query->execute();
    $recordId=$dbh->lastInsertId();
    
    // Insert prescriptions
    if(isset($_POST['medicine'])){
        $medicines=$_POST['medicine'];
        $dosages=$_POST['dosage'];
        $durations=$_POST['duration'];
        $instructions=$_POST['instructions'];
        for($i=0;$i<count($medicines);$i++){
            if(!empty($medicines[$i])){
                $sql2="INSERT INTO prescriptions(recordId,patientId,doctorId,medicineName,dosage,duration,instructions) VALUES(:rid,:pid,:did,:med,:dos,:dur,:ins)";
                $query2=$dbh->prepare($sql2);
                $query2->bindParam(':rid',$recordId,PDO::PARAM_INT);
                $query2->bindParam(':pid',$patientId,PDO::PARAM_INT);
                $query2->bindParam(':did',$did,PDO::PARAM_INT);
                $query2->bindParam(':med',$medicines[$i],PDO::PARAM_STR);
                $query2->bindParam(':dos',$dosages[$i],PDO::PARAM_STR);
                $query2->bindParam(':dur',$durations[$i],PDO::PARAM_STR);
                $query2->bindParam(':ins',$instructions[$i],PDO::PARAM_STR);
                $query2->execute();
            }
        }
    }
    
    $success="Medical record and prescriptions added successfully!";
}

// Get doctor info
$sql="SELECT * FROM doctors WHERE id=:did";
$query=$dbh->prepare($sql);
$query->bindParam(':did',$did,PDO::PARAM_INT);
$query->execute();
$doctor=$query->fetch(PDO::FETCH_OBJ);

// Get patients for dropdown
$sql3="SELECT DISTINCT p.id, p.patientName FROM patients p JOIN appointments a ON p.id=a.patientId WHERE a.doctorId=:did ORDER BY p.patientName ASC";
$query3=$dbh->prepare($sql3);
$query3->bindParam(':did',$did,PDO::PARAM_INT);
$query3->execute();
$patients=$query3->fetchAll(PDO::FETCH_OBJ);

// Pre-fill patient and appointment if coming from appointments page
$prefillPid = isset($_GET['pid']) ? $_GET['pid'] : '';
$prefillAid = isset($_GET['aid']) ? $_GET['aid'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Medical Record | Doctor Portal</title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="../docs_assets/medipulse_primary_logo.jpg" type="image/jpeg">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
    <style>
        .prescription-row {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 2fr auto;
            gap: 10px;
            align-items: end;
            margin-bottom: 10px;
            padding: 15px;
            background: #f8fafc;
            border-radius: var(--radius-sm);
            border: 1px solid var(--border-color);
        }
        .prescription-row .form-group { margin-bottom: 0; }
        .prescription-row .form-group label { font-size: 11px; }
        .prescription-row .form-group input { font-size: 13px; padding: 8px 10px; }
        .remove-pres {
            width: 36px; height: 36px;
            display: flex; align-items: center; justify-content: center;
            background: rgba(255,107,107,0.15); color: var(--danger);
            border: 1px solid rgba(255,107,107,0.3); border-radius: var(--radius-sm);
            cursor: pointer; font-size: 14px; transition: var(--transition);
        }
        .remove-pres:hover { background: rgba(255,107,107,0.3); }
    </style>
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
                <a href="patients.php"><i class="fa-solid fa-users"></i> My Patients</a>
                <div class="nav-label">Medical</div>
                <a href="add-record.php" class="active"><i class="fa-solid fa-file-medical"></i> Add Record</a>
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
                    <h1>Add Medical Record</h1>
                    <p class="breadcrumb"><a href="dashboard.php">Dashboard</a> / Add Record</p>
                </div>
            </div>

            <?php if(isset($success)){ ?>
                <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?php echo $success; ?></div>
            <?php } ?>

            <form method="post">
                <!-- Medical Record -->
                <div class="form-card">
                    <h3><i class="fa-solid fa-notes-medical"></i> Medical Record</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Select Patient</label>
                            <select name="patient" required>
                                <option value="">-- Select Patient --</option>
                                <?php foreach($patients as $pat){ ?>
                                <option value="<?php echo $pat->id; ?>" <?php if($prefillPid==$pat->id) echo 'selected'; ?>><?php echo htmlentities($pat->patientName); ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Appointment ID (optional)</label>
                            <input type="number" name="appointment" value="<?php echo $prefillAid; ?>" placeholder="Auto-linked if from appointment">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Symptoms</label>
                        <textarea name="symptoms" placeholder="Describe patient symptoms..." required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Diagnosis</label>
                        <textarea name="diagnosis" placeholder="Enter diagnosis..." required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Treatment</label>
                        <textarea name="treatment" placeholder="Prescribed treatment plan..." required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Doctor Notes (Optional)</label>
                        <textarea name="notes" placeholder="Additional notes..."></textarea>
                    </div>
                </div>

                <!-- Prescriptions -->
                <div class="form-card">
                    <h3><i class="fa-solid fa-prescription"></i> Prescriptions</h3>
                    <div id="prescriptionList">
                        <div class="prescription-row">
                            <div class="form-group">
                                <label>Medicine Name</label>
                                <input type="text" name="medicine[]" placeholder="Medicine name">
                            </div>
                            <div class="form-group">
                                <label>Dosage</label>
                                <input type="text" name="dosage[]" placeholder="e.g. 500mg">
                            </div>
                            <div class="form-group">
                                <label>Duration</label>
                                <input type="text" name="duration[]" placeholder="e.g. 7 days">
                            </div>
                            <div class="form-group">
                                <label>Instructions</label>
                                <input type="text" name="instructions[]" placeholder="e.g. After meals">
                            </div>
                            <button type="button" class="remove-pres" onclick="this.parentElement.remove()" title="Remove"><i class="fa-solid fa-trash"></i></button>
                        </div>
                    </div>
                    <button type="button" class="btn btn-success btn-sm" onclick="addPrescription()" style="margin-top:10px;">
                        <i class="fa-solid fa-plus"></i> Add Medicine
                    </button>
                </div>

                <button type="submit" name="addrecord" class="btn btn-primary" style="margin-bottom:30px;">
                    <i class="fa-solid fa-save"></i> Save Record & Prescriptions
                </button>
            </form>
        </main>
    </div>

    <script src="../assets/js/main.js"></script>
</body>
</html>
