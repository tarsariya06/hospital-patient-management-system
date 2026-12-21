<?php
session_start();
error_reporting(0);
include('includes/config.php');
include_once('includes/hero-stats.php');

if ($_SESSION['patient_login'] != '') {
    $_SESSION['patient_login'] = '';
}

// Handle Patient Login
if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $sql = "SELECT * FROM patients WHERE patientEmail=:email AND password=:password";
    $query = $dbh->prepare($sql);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->bindParam(':password', $password, PDO::PARAM_STR);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_OBJ);
    if ($query->rowCount() > 0) {
        foreach ($results as $result) {
            $_SESSION['patient_id'] = $result->id;
            $_SESSION['patient_login'] = $result->patientEmail;
            $_SESSION['patient_name'] = $result->patientName;
            echo "<script type='text/javascript'>document.location='dashboard.php';</script>";
            exit;
        }
    } else {
        $error = "Invalid Email or Password. Please try again.";
    }
}

// Handle Patient Signup
if (isset($_POST['signup'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirmPassword = trim($_POST['confirm_password']);
    $contact = trim($_POST['contact']);
    $gender = trim($_POST['gender']);
    $address = trim($_POST['address']);
    $age = intval($_POST['age']);

    // Confirm Password Validation
    if ($password !== $confirmPassword) {
        $error = "Passwords do not match! Please re-enter.";
    } else

    {
    // Check if email already exists
    $check = "SELECT * FROM patients WHERE patientEmail=:email";
    $chkquery = $dbh->prepare($check);
    $chkquery->bindParam(':email', $email, PDO::PARAM_STR);
    $chkquery->execute();
    if ($chkquery->rowCount() > 0) {
        $error = "Email already registered! Please sign in.";
    } else {
        $sql = "INSERT INTO patients(patientName, patientEmail, password, patientContact, patientGender, patientAddress, patientAge) VALUES(:name, :email, :password, :contact, :gender, :address, :age)";
        $query = $dbh->prepare($sql);
        $query->bindParam(':name', $name, PDO::PARAM_STR);
        $query->bindParam(':email', $email, PDO::PARAM_STR);
        $query->bindParam(':password', $password, PDO::PARAM_STR);
        $query->bindParam(':contact', $contact, PDO::PARAM_STR);
        $query->bindParam(':gender', $gender, PDO::PARAM_STR);
        $query->bindParam(':address', $address, PDO::PARAM_STR);
        $query->bindParam(':age', $age, PDO::PARAM_INT);
        $query->execute();
        $lastInsertId = $dbh->lastInsertId();
        if ($lastInsertId) {
            $success = "Account created successfully! You can now sign in.";
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
  }
}

// Fetch Specialist Doctors from DB for preview
$docSql = "SELECT * FROM doctors ORDER BY id DESC LIMIT 4";
$docQuery = $dbh->prepare($docSql);
$docQuery->execute();
$doctorsList = $docQuery->fetchAll(PDO::FETCH_OBJ);

// Fetch real-time hospital statistics for hero section
$heroStats = getHeroStats($dbh);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediPulse Hospital | Advanced Patient Care & Management System</title>
    <meta name="description" content="Welcome to MediPulse Hospital Management System. Book appointments, access medical records, e-prescriptions, and connect with specialist doctors 24/7.">
    <!-- Google Fonts Preconnect -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome Icons (Multiple CDNs for 100% Reliability) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.1/css/all.min.css">
    <!-- Favicon -->
    <link rel="shortcut icon" href="docs_assets/medipulse_primary_logo.jpg" type="image/jpeg">
    <!-- Main Design System CSS with Cache-Busting Version Query -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body class="home-page">

    <!-- ==================== 1. TOP ANNOUNCEMENT BAR ==================== -->
    <div class="top-bar-announcement">
        <div class="container-boxed">
            <div class="top-bar-content">
                <div class="top-bar-left">
                    <span class="emergency-pill"><i class="fa-solid fa-truck-medical"></i> 24/7 Emergency: +91 98765 43210</span>
                
                </div>
                <div class="top-bar-right">
                    <span class="top-item"><i class="fa-solid fa-envelope"></i> helpdesk@hospitalms.com</span>
                    <span class="top-item"><i class="fa-solid fa-location-dot"></i> Sector 14, Health City</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== 2. MAIN HEADER (NAVBAR) ==================== -->
    <header class="site-header">
        <div class="container-boxed">
            <nav class="navbar">
                <!-- Brand Logo -->
                <a href="index.php" class="nav-brand">
                    <img src="docs_assets/medipulse_primary_logo.jpg" alt="MediPulse Logo" class="brand-logo-img">
                    <div class="brand-text">
                        <h2>MediPulse</h2>
                        <span>Hospital Care</span>
                    </div>
                </a>

                <!-- Navigation Links -->
                <ul class="nav-menu" id="navMenu">
                    <li><a href="#home" class="nav-link active">Home</a></li>
                    <li><a href="#about" class="nav-link">About Us</a></li>
                    <li><a href="#services" class="nav-link">Departments</a></li>
                    <li><a href="#doctors" class="nav-link">Our Doctors</a></li>
                    <li><a href="#features" class="nav-link">Features</a></li>
                    <li><a href="#portal-section" class="nav-link">Patient Portal</a></li>
                    <li><a href="#contact" class="nav-link">Contact</a></li>
                </ul>

                <!-- Header Actions & Auth -->
                <div class="nav-actions">
                    <!-- Role Portal Selector Dropdown -->
                    <div class="portal-dropdown">
                        <button type="button" class="portal-dropdown-btn">
                            <i class="fa-solid fa-user-gear"></i> Staff Portals <i class="fa-solid fa-chevron-down" style="font-size:10px;"></i>
                        </button>
                        <div class="portal-dropdown-menu">
                            <a href="doctor/index.php" class="portal-dropdown-item">
                                <i class="fa-solid fa-user-doctor"></i> Doctor Login
                            </a>
                            <a href="admin/index.php" class="portal-dropdown-item">
                                <i class="fa-solid fa-user-shield"></i> Admin Login
                            </a>
                        </div>
                    </div>

                    <!-- Open Patient Auth Modal / Scroll to Form -->
                    <button type="button" class="btn-header-login" onclick="openAuthModal('login')">
                        <i class="fa-solid fa-right-to-bracket"></i> Sign In / Register
                    </button>

                    <!-- Mobile Menu Button -->
                    <button type="button" class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Toggle navigation">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                </div>
            </nav>
        </div>
    </header>

    <!-- ==================== 3. HERO SECTION ==================== -->
    <section class="hero-section" id="home">
        <div class="container-boxed">
            <div class="hero-grid">
                <!-- Hero Left Content -->
                <div class="hero-content">
                    <div class="hero-badge">
                        <i class="fa-solid fa-shield-heart"></i> Accredited Healthcare Center
                    </div>
                    <h1 class="hero-title">
                        Excellence in Healthcare, <br>
                        <span class="text-gradient">Compassion in Every Touch.</span>
                    </h1>
                    <p class="hero-description">
                        Seamlessly book doctor appointments, view real-time medical diagnoses, access digital prescriptions, and connect with certified specialists in a state-of-the-art digital medical portal.
                    </p>

                    <div class="hero-cta-group">
                        <button type="button" class="btn-hero-primary" onclick="openAuthModal('signup')">
                            <i class="fa-solid fa-calendar-check"></i> Book Appointment
                        </button>
                        <a href="#services" class="btn-hero-secondary">
                            <i class="fa-solid fa-stethoscope"></i> Our Services
                        </a>
                    </div>

                    <!-- Quick Stats (Real-Time Database Metrics) -->
                    <div class="hero-stats" id="heroStats" data-endpoint="api/hero-stats.php">
                        <div class="stat-item">
                            <h3 id="statDoctorsCount" data-stat="doctors"><?php echo number_format($heroStats['doctors']); ?></h3>
                            <p>Specialist Doctors</p>
                        </div>
                        <div class="stat-item">
                            <h3 id="statPatientsCount" data-stat="patients"><?php echo number_format($heroStats['patients']); ?></h3>
                            <p>Registered Patients</p>
                        </div>
                        <div class="stat-item">
                            <h3 id="statAppointmentsCount" data-stat="appointments"><?php echo number_format($heroStats['appointments']); ?></h3>
                            <p>Total Appointments</p>
                        </div>
                    </div>
                </div>

                <!-- Hero Right Content: In-Page Patient Portal Card -->
                <div class="hero-visual-wrapper" id="portal-section">
                    <div class="hero-card-glow"></div>
                    <div class="hero-auth-card" id="loginBox">
                        
                        <div class="auth-badge-header">
                            <img src="docs_assets/medipulse_primary_logo.jpg" alt="MediPulse Logo" class="portal-badge-logo">
                            <h3>Patient Access Portal</h3>
                            <p>Sign in to your account or register as a new patient</p>
                        </div>

                        <!-- Error and Success Notifications -->
                        <?php if (isset($error)) { ?>
                            <div class="alert alert-danger" style="margin-bottom:18px;">
                                <i class="fa-solid fa-circle-exclamation"></i> <?php echo $error; ?>
                            </div>
                        <?php } ?>
                        <?php if (isset($success)) { ?>
                            <div class="alert alert-success" style="margin-bottom:18px;">
                                <i class="fa-solid fa-circle-check"></i> <?php echo $success; ?>
                            </div>
                        <?php } ?>

                        <!-- Interactive Auth Tabs Switcher -->
                        <div class="auth-tabs">
                            <button type="button" class="auth-tab-btn active" id="heroLoginTab" onclick="switchAuthTab('login', 'hero')">
                                <i class="fa-solid fa-arrow-right-to-bracket"></i> Sign In
                            </button>
                            <button type="button" class="auth-tab-btn" id="heroSignupTab" onclick="switchAuthTab('signup', 'hero')">
                                <i class="fa-solid fa-user-plus"></i> New Register
                            </button>
                        </div>

                        <!-- 1. Patient Login Form -->
                        <form id="heroLoginForm" method="post" action="index.php" style="display:block;">
                            <div class="form-group">
                                <label><i class="fa-regular fa-envelope"></i> Email Address</label>
                                <input type="email" name="email" placeholder="patient@example.com" required>
                            </div>
                            <div class="form-group">
                                <label><i class="fa-solid fa-lock"></i> Password</label>
                                <input type="password" name="password" placeholder="Enter your password" required>
                            </div>
                            <button type="submit" name="login" class="btn-login" style="margin-top:10px;">
                                <i class="fa-solid fa-arrow-right-to-bracket"></i> Sign In to Dashboard
                            </button>
                            <div class="login-footer">
                                Don't have an account? <a href="javascript:void(0)" onclick="switchAuthTab('signup', 'hero')">Register here</a>
                            </div>
                        </form>

                        <!-- 2. Patient Signup Form -->
                        <form id="heroSignupForm" method="post" action="index.php" style="display:none;">
                            <div class="form-group">
                                <label><i class="fa-regular fa-user"></i> Full Name</label>
                                <input type="text" name="name" placeholder="patient_name" required>
                            </div>
                            <div class="form-group">
                                <label><i class="fa-regular fa-envelope"></i> Email Address</label>
                                <input type="email" name="email" placeholder="patient@example.com" required>
                            </div>
                            <div class="form-group">
                                <label><i class="fa-solid fa-lock"></i> Password</label>
                                <input type="password" name="password" id="heroRegPassword" placeholder="Create a strong password" required>
                            </div>
                            <div class="form-group">
                                <label><i class="fa-solid fa-lock"></i> Confirm Password</label>
                                <input type="password" name="confirm_password" id="heroRegConfirmPassword" placeholder="Re-enter your password" required>
                                <small id="heroPasswordError" style="color:#ef4444; font-size:12px; display:none;"><i class="fa-solid fa-circle-exclamation"></i> Passwords do not match!</small>
                            </div>
                            <div class="form-group">
                                <label><i class="fa-solid fa-phone"></i> Contact Number</label>
                                <input type="tel" name="contact" placeholder="e.g. +91 1234567890" required>
                            </div>
                            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px;">
                                <div class="form-group">
                                    <label><i class="fa-solid fa-venus-mars"></i> Gender</label>
                                    <select name="gender" required>
                                        <option value="">Select</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label><i class="fa-regular fa-calendar"></i> Age</label>
                                    <input type="number" name="age" min="1" max="120" placeholder="Age" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label><i class="fa-solid fa-location-dot"></i> Residential Address</label>
                                <input type="text" name="address" placeholder="City, State, Country" required>
                            </div>
                            <button type="submit" name="signup" class="btn-login" style="margin-top:10px;">
                                <i class="fa-solid fa-user-check"></i> Complete Registration
                            </button>
                            <div class="login-footer">
                                Already registered? <a href="javascript:void(0)" onclick="switchAuthTab('login', 'hero')">Sign In</a>
                            </div>
                        </form>

                        <!-- Staff Login Shortcuts -->
                        <div class="login-links" style="margin-top:20px; padding-top:15px; border-top:1px solid var(--border-color);">
                            <a href="doctor/index.php"><i class="fa-solid fa-user-doctor"></i> Doctor Login</a>
                            <a href="admin/index.php"><i class="fa-solid fa-user-shield"></i> Admin Portal</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== 4. ABOUT US SECTION ==================== -->
    <section class="section-py" id="about">
        <div class="container-boxed">
            <div class="section-header">
                <div class="section-pill"><i class="fa-solid fa-hospital-user"></i> About MediPulse</div>
                <h2 class="section-title">Dedicated to Modern Patient Care & Medical Excellence</h2>
                <p class="section-subtitle">
                    MediPulse Hospital integrates cutting-edge technology with compassionate care to provide seamless medical consultations, comprehensive diagnostics, and unified health records for every patient.
                </p>
            </div>

            <div class="features-grid">
                <div class="feature-box">
                    <div class="feature-icon-circle">
                        <i class="fa-solid fa-laptop-medical"></i>
                    </div>
                    <h4>Digital Health Records</h4>
                    <p>Access your complete diagnostic reports, doctor notes, and past consultation history securely anytime from your personal dashboard.</p>
                </div>
                <div class="feature-box">
                    <div class="feature-icon-circle">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <h4>Instant Doctor Appointments</h4>
                    <p>Choose your preferred specialist doctor, select convenient OPD timing, and receive instant confirmation status without waiting in lines.</p>
                </div>
                <div class="feature-box">
                    <div class="feature-icon-circle">
                        <i class="fa-solid fa-prescription-bottle-medical"></i>
                    </div>
                    <h4>E-Prescriptions</h4>
                    <p>Get digital prescriptions with exact dosage, duration, and doctor instructions directly in your patient portal for effortless pharmacy visits.</p>
                </div>
                <div class="feature-box">
                    <div class="feature-icon-circle">
                        <i class="fa-solid fa-shield-virus"></i>
                    </div>
                    <h4>Confidential & Secure</h4>
                    <p>Protected patient authentication, role-based staff access, and encrypted medical data safeguarding your health records at all times.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== 5. MEDICAL SERVICES & DEPARTMENTS ==================== -->
    <section class="section-py alt-bg" id="services">
        <div class="container-boxed">
            <div class="section-header">
                <div class="section-pill"><i class="fa-solid fa-stethoscope"></i> Our Medical Departments</div>
                <h2 class="section-title">Comprehensive Healthcare Services</h2>
                <p class="section-subtitle">
                    Our multi-specialty clinical departments are equipped with modern infrastructure and led by seasoned medical professionals.
                </p>
            </div>

            <div class="services-grid">
                <!-- Cardiology -->
                <div class="service-card">
                    <div class="service-icon-box">
                        <i class="fa-solid fa-heart-pulse"></i>
                    </div>
                    <h4>Cardiology</h4>
                    <p>Comprehensive cardiac assessments, ECG, echocardiograms, hypertension management, and preventative heart care.</p>
                    <ul class="service-features-list">
                        <li><i class="fa-solid fa-circle-check"></i> 24/7 Intensive Cardiac Unit</li>
                        <li><i class="fa-solid fa-circle-check"></i> Advanced Angiography & Echo</li>
                    </ul>
                </div>

                <!-- Neurology -->
                <div class="service-card">
                    <div class="service-icon-box">
                        <i class="fa-solid fa-brain"></i>
                    </div>
                    <h4>Neurology & Spine</h4>
                    <p>Expert diagnosis and specialized treatments for neurological disorders, migraines, stroke rehabilitation, and spine health.</p>
                    <ul class="service-features-list">
                        <li><i class="fa-solid fa-circle-check"></i> Neuro-diagnostic Suite</li>
                        <li><i class="fa-solid fa-circle-check"></i> Comprehensive Stroke Care</li>
                    </ul>
                </div>

                <!-- Orthopedics -->
                <div class="service-card">
                    <div class="service-icon-box">
                        <i class="fa-solid fa-bone"></i>
                    </div>
                    <h4>Orthopedics & Joint Care</h4>
                    <p>Modern joint replacements, fracture management, arthroscopy, sports injuries, and advanced physiotherapy support.</p>
                    <ul class="service-features-list">
                        <li><i class="fa-solid fa-circle-check"></i> Minimally Invasive Surgery</li>
                        <li><i class="fa-solid fa-circle-check"></i> Joint Reconstruction Center</li>
                    </ul>
                </div>

                <!-- Pediatrics -->
                <div class="service-card">
                    <div class="service-icon-box">
                        <i class="fa-solid fa-baby"></i>
                    </div>
                    <h4>Pediatrics & Child Care</h4>
                    <p>Compassionate pediatric medicine, newborn neonatal care, developmental screenings, and complete vaccination programs.</p>
                    <ul class="service-features-list">
                        <li><i class="fa-solid fa-circle-check"></i> Specialized NICU & PICU</li>
                        <li><i class="fa-solid fa-circle-check"></i> Child Growth & Immunization</li>
                    </ul>
                </div>

                <!-- Diagnostics & Pathology -->
                <div class="service-card">
                    <div class="service-icon-box">
                        <i class="fa-solid fa-flask-vial"></i>
                    </div>
                    <h4>Diagnostics & Lab</h4>
                    <p>Fully automated pathology labs, digital X-rays, MRI, CT scans, and high-accuracy diagnostic testing with digital report access.</p>
                    <ul class="service-features-list">
                        <li><i class="fa-solid fa-circle-check"></i> Same-Day Report Delivery</li>
                        <li><i class="fa-solid fa-circle-check"></i> 100+ Diagnostic Tests</li>
                    </ul>
                </div>

                <!-- Emergency & Trauma -->
                <div class="service-card">
                    <div class="service-icon-box">
                        <i class="fa-solid fa-truck-medical"></i>
                    </div>
                    <h4>24/7 Emergency Care</h4>
                    <p>Immediate medical attention for acute emergencies, critical trauma care, dedicated resuscitation rooms, and rapid ambulance support.</p>
                    <ul class="service-features-list">
                        <li><i class="fa-solid fa-circle-check"></i> Fast-Track Trauma Response</li>
                        <li><i class="fa-solid fa-circle-check"></i> Dedicated ER Doctors on Duty</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== 6. QUALIFIED DOCTORS SHOWCASE ==================== -->
    <section class="section-py" id="doctors">
        <div class="container-boxed">
            <div class="section-header">
                <div class="section-pill"><i class="fa-solid fa-user-doctor"></i> Medical Experts</div>
                <h2 class="section-title">Meet Our Specialist Doctors</h2>
                <p class="section-subtitle">
                    Consult with board-certified physicians and experienced surgeons committed to providing optimal medical solutions.
                </p>
            </div>

            <div class="doctors-grid">
                <?php if (!empty($doctorsList)) { ?>
                    <?php foreach ($doctorsList as $doc) { ?>
                        <div class="doctor-card-home">
                            <div class="doctor-card-top">
                                <div class="doctor-avatar-circle">
                                    <i class="fa-solid fa-user-doctor"></i>
                                </div>
                                <h4>Dr. <?php echo htmlentities($doc->doctorName); ?></h4>
                                <span class="doctor-spec-tag"><?php echo htmlentities($doc->specialization); ?></span>
                            </div>
                            <div class="doctor-card-body">
                                <div class="doctor-info-item">
                                    <span><i class="fa-solid fa-phone"></i> Contact</span>
                                    <span><?php echo htmlentities($doc->contactNo ? $doc->contactNo : '+91 98765 00000'); ?></span>
                                </div>
                                <button type="button" class="btn-book-doc" onclick="openAuthModal('login')">
                                    <i class="fa-solid fa-calendar-plus"></i> Book Consultation
                                </button>
                            </div>
                        </div>
                    <?php } ?>
                <?php } else { ?>
                    <!-- Default Featured Specialist Cards -->
                    <div class="doctor-card-home">
                        <div class="doctor-card-top">
                            <div class="doctor-avatar-circle"><i class="fa-solid fa-user-doctor"></i></div>
                            <h4>Dr. Rajesh Sharma</h4>
                            <span class="doctor-spec-tag">Senior Cardiologist</span>
                        </div>
                        <div class="doctor-card-body">
                            <div class="doctor-info-item">
                                <span><i class="fa-solid fa-medal"></i> Experience</span>
                                <span>15+ Years</span>
                            </div>
                            <button type="button" class="btn-book-doc" onclick="openAuthModal('login')">
                                <i class="fa-solid fa-calendar-plus"></i> Book Consultation
                            </button>
                        </div>
                    </div>

                    <div class="doctor-card-home">
                        <div class="doctor-card-top">
                            <div class="doctor-avatar-circle"><i class="fa-solid fa-user-doctor"></i></div>
                            <h4>Dr. Priya Patel</h4>
                            <span class="doctor-spec-tag">Consultant Neurologist</span>
                        </div>
                        <div class="doctor-card-body">
                            <div class="doctor-info-item">
                                <span><i class="fa-solid fa-medal"></i> Experience</span>
                                <span>12+ Years</span>
                            </div>
                            <button type="button" class="btn-book-doc" onclick="openAuthModal('login')">
                                <i class="fa-solid fa-calendar-plus"></i> Book Consultation
                            </button>
                        </div>
                    </div>

                    <div class="doctor-card-home">
                        <div class="doctor-card-top">
                            <div class="doctor-avatar-circle"><i class="fa-solid fa-user-doctor"></i></div>
                            <h4>Dr. Amit Desai</h4>
                            <span class="doctor-spec-tag">Orthopedic Surgeon</span>
                        </div>
                        <div class="doctor-card-body">
                            <div class="doctor-info-item">
                                <span><i class="fa-solid fa-medal"></i> Experience</span>
                                <span>14+ Years</span>
                            </div>
                            <button type="button" class="btn-book-doc" onclick="openAuthModal('login')">
                                <i class="fa-solid fa-calendar-plus"></i> Book Consultation
                            </button>
                        </div>
                    </div>

                    <div class="doctor-card-home">
                        <div class="doctor-card-top">
                            <div class="doctor-avatar-circle"><i class="fa-solid fa-user-doctor"></i></div>
                            <h4>Dr. Ananya Roy</h4>
                            <span class="doctor-spec-tag">Lead Pediatrician</span>
                        </div>
                        <div class="doctor-card-body">
                            <div class="doctor-info-item">
                                <span><i class="fa-solid fa-medal"></i> Experience</span>
                                <span>10+ Years</span>
                            </div>
                            <button type="button" class="btn-book-doc" onclick="openAuthModal('login')">
                                <i class="fa-solid fa-calendar-plus"></i> Book Consultation
                            </button>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>

    <!-- ==================== 7. WHY CHOOSE US & WORKFLOW ==================== -->
    <section class="section-py alt-bg" id="features">
        <div class="container-boxed">
            <div class="section-header">
                <div class="section-pill"><i class="fa-solid fa-award"></i> Why Choose MediPulse</div>
                <h2 class="section-title">Seamless Patient Healthcare Journey</h2>
                <p class="section-subtitle">
                    Experience modern healthcare technology tailored for your speed, comfort, and safety.
                </p>
            </div>

            <div class="features-grid">
                <div class="feature-box">
                    <div class="feature-icon-circle" style="background:rgba(108,99,255,0.15); color:var(--primary-light);">
                        <i class="fa-solid fa-user-plus"></i>
                    </div>
                    <h4>1. Instant Registration</h4>
                    <p>Create your patient profile in under 60 seconds with simple contact details and start managing appointments immediately.</p>
                </div>
                <div class="feature-box">
                    <div class="feature-icon-circle" style="background:rgba(0,217,166,0.15); color:var(--secondary);">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <h4>2. Online Booking</h4>
                    <p>Select your required department and preferred doctor with flexible OPD time slots and live status tracking.</p>
                </div>
                <div class="feature-box">
                    <div class="feature-icon-circle" style="background:rgba(255,184,77,0.15); color:var(--warning);">
                        <i class="fa-solid fa-file-waveform"></i>
                    </div>
                    <h4>3. Consultation & Reports</h4>
                    <p>Undergo examination and receive doctor notes, diagnosis summaries, and medical records stored permanently online.</p>
                </div>
                <div class="feature-box">
                    <div class="feature-icon-circle" style="background:rgba(255,107,107,0.15); color:var(--accent);">
                        <i class="fa-solid fa-pills"></i>
                    </div>
                    <h4>4. Digital Prescriptions</h4>
                    <p>View complete medication details, dosages, and dosage duration in your phone anytime without losing paper slips.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== 8. EMERGENCY CTA BANNER ==================== -->
    <section class="section-py">
        <div class="container-boxed">
            <div class="emergency-cta-card">
                <div class="emergency-cta-text">
                    <div class="emergency-pill" style="margin-bottom:12px;">
                        <i class="fa-solid fa-truck-medical"></i> Immediate Emergency Care
                    </div>
                    <h3>Need Urgent Medical Assistance?</h3>
                    <p>Our dedicated Emergency & Trauma Center operates round the clock with rapid ambulance dispatch and specialized trauma doctors.</p>
                </div>
                <div class="emergency-cta-actions">
                    <a href="tel:+919876543210" class="btn-emergency-call">
                        <i class="fa-solid fa-phone-volume"></i> Call +91 98765 43210
                    </a>
                    <button type="button" class="btn-hero-secondary" onclick="openAuthModal('login')">
                        <i class="fa-solid fa-calendar-plus"></i> Patient Portal
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== 9. MULTI-COLUMN SITE FOOTER ==================== -->
    <footer class="site-footer" id="contact">
        <div class="container-boxed">
            <div class="footer-grid">
                <!-- Column 1: Brand Info -->
                <div class="footer-brand">
                    <a href="index.php" class="nav-brand">
                        <img src="docs_assets/medipulse_primary_logo.jpg" alt="MediPulse Logo" class="brand-logo-img">
                        <div class="brand-text">
                            <h2>MediPulse</h2>
                            <span>Hospital Management</span>
                        </div>
                    </a>
                    <p>
                        MediPulse Hospital is committed to delivering world-class clinical care, patient safety, and seamless digital healthcare records management.
                    </p>
                    <div class="footer-social-links">
                        <a href="javascript:void(0)" class="social-btn" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="javascript:void(0)" class="social-btn" aria-label="Twitter"><i class="fa-brands fa-x-twitter"></i></a>
                        <a href="javascript:void(0)" class="social-btn" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                        <a href="javascript:void(0)" class="social-btn" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    </div>
                </div>

                <!-- Column 2: Quick Links -->
                <div class="footer-col">
                    <h4>Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="#home"><i class="fa-solid fa-chevron-right"></i> Home</a></li>
                        <li><a href="#about"><i class="fa-solid fa-chevron-right"></i> About Us</a></li>
                        <li><a href="#services"><i class="fa-solid fa-chevron-right"></i> Medical Services</a></li>
                        <li><a href="#doctors"><i class="fa-solid fa-chevron-right"></i> Our Doctors</a></li>
                        <li><a href="#portal-section"><i class="fa-solid fa-chevron-right"></i> Patient Login / Sign Up</a></li>
                    </ul>
                </div>

                <!-- Column 3: Specialized Portals -->
                <div class="footer-col">
                    <h4>Staff & Portals</h4>
                    <ul class="footer-links">
                        <li><a href="index.php#portal-section"><i class="fa-solid fa-user"></i> Patient Portal</a></li>
                        <li><a href="doctor/index.php"><i class="fa-solid fa-user-doctor"></i> Doctor Portal</a></li>
                        <li><a href="admin/index.php"><i class="fa-solid fa-user-shield"></i> Administrator Portal</a></li>
                        <li><a href="javascript:void(0)" onclick="openAuthModal('signup')"><i class="fa-solid fa-user-plus"></i> New Patient Sign Up</a></li>
                    </ul>
                </div>

                <!-- Column 4: Contact & Location -->
                <div class="footer-col">
                    <h4>Contact Info</h4>
                    <ul class="footer-contact-list">
                        <li>
                            <i class="fa-solid fa-location-dot"></i>
                            <span>Sector 14, Health City, Knowledge Boulevard, City - 380001</span>
                        </li>
                        <li>
                            <i class="fa-solid fa-phone"></i>
                            <span>Helpdesk: +91 98765 43210</span>
                        </li>
                        <li>
                            <i class="fa-solid fa-envelope"></i>
                            <span>support@hospitalms.com</span>
                        </li>
                        <li>
                            <i class="fa-solid fa-clock"></i>
                            <span>Emergency 24/7 Available</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Footer Bottom Bar -->
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> MediPulse Hospital Management System. All Rights Reserved.</p>
                <div class="footer-bottom-links">
                    <a href="javascript:void(0)">Privacy Policy</a>
                    <a href="javascript:void(0)">Terms of Service</a>
                    <a href="javascript:void(0)">Emergency Guidelines</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- ==================== 10. BACK TO TOP BUTTON ==================== -->
    <button type="button" class="btn-scroll-top" id="scrollTopBtn" title="Scroll to top" aria-label="Scroll to top">
        <i class="fa-solid fa-arrow-up"></i>
    </button>

    <!-- ==================== 11. INTERACTIVE AUTH POPUP MODAL ==================== -->
    <div class="auth-modal-overlay" id="authModal">
        <div class="auth-modal-container">
            <button type="button" class="btn-modal-close" onclick="closeAuthModal()" title="Close Modal">
                <i class="fa-solid fa-xmark"></i>
            </button>

            <div class="auth-badge-header">
                <img src="docs_assets/medipulse_primary_logo.jpg" alt="MediPulse Logo" class="portal-badge-logo">
                <h3>Patient Access Portal</h3>
                <p>Sign in or register to manage your appointments & records</p>
            </div>

            <!-- Modal Auth Tab Buttons -->
            <div class="auth-tabs">
                <button type="button" class="auth-tab-btn active" id="modalLoginTab" onclick="switchAuthTab('login', 'modal')">
                    <i class="fa-solid fa-right-to-bracket"></i> Sign In
                </button>
                <button type="button" class="auth-tab-btn" id="modalSignupTab" onclick="switchAuthTab('signup', 'modal')">
                    <i class="fa-solid fa-user-plus"></i> Register
                </button>
            </div>

            <!-- Modal Login Form -->
            <form id="modalLoginForm" method="post" action="index.php" style="display:block;">
                <div class="form-group">
                    <label><i class="fa-regular fa-envelope"></i> Email Address</label>
                    <input type="email" name="email" placeholder="patient@example.com" required>
                </div>
                <div class="form-group">
                    <label><i class="fa-solid fa-lock"></i> Password</label>
                    <input type="password" name="password" placeholder="Enter your password" required>
                </div>
                <button type="submit" name="login" class="btn-login" style="margin-top:10px;">
                    <i class="fa-solid fa-arrow-right-to-bracket"></i> Sign In
                </button>
                <div class="login-footer">
                    Don't have an account? <a href="javascript:void(0)" onclick="switchAuthTab('signup', 'modal')">Create account</a>
                </div>
            </form>

            <!-- Modal Signup Form -->
            <form id="modalSignupForm" method="post" action="index.php" style="display:none;">
                <div class="form-group">
                    <label><i class="fa-regular fa-user"></i> Full Name</label>
                    <input type="text" name="name" placeholder="patient_name" required>
                </div>
                <div class="form-group">
                    <label><i class="fa-regular fa-envelope"></i> Email Address</label>
                    <input type="email" name="email" placeholder="patient@example.com" required>
                </div>
                <div class="form-group">
                    <label><i class="fa-solid fa-lock"></i> Password</label>
                    <input type="password" name="password" id="modalRegPassword" placeholder="Create a strong password" required>
                </div>
                <div class="form-group">
                    <label><i class="fa-solid fa-lock"></i> Confirm Password</label>
                    <input type="password" name="confirm_password" id="modalRegConfirmPassword" placeholder="Re-enter your password" required>
                    <small id="modalPasswordError" style="color:#ef4444; font-size:12px; display:none;"><i class="fa-solid fa-circle-exclamation"></i> Passwords do not match!</small>
                </div>
                <div class="form-group">
                    <label><i class="fa-solid fa-phone"></i> Contact Number</label>
                    <input type="tel" name="contact" placeholder="e.g. +91 1234567890" required>
                </div>
                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px;">
                    <div class="form-group">
                        <label><i class="fa-solid fa-venus-mars"></i> Gender</label>
                        <select name="gender" required>
                            <option value="">Select</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label><i class="fa-regular fa-calendar"></i> Age</label>
                        <input type="number" name="age" min="1" max="120" placeholder="Age" required>
                    </div>
                </div>
                <div class="form-group">
                    <label><i class="fa-solid fa-location-dot"></i> Residential Address</label>
                    <input type="text" name="address" placeholder="City, State, Country" required>
                </div>
                <button type="submit" name="signup" class="btn-login" style="margin-top:10px;">
                    <i class="fa-solid fa-user-check"></i> Register Account
                </button>
                <div class="login-footer">
                    Already registered? <a href="javascript:void(0)" onclick="switchAuthTab('login', 'modal')">Sign In</a>
                </div>
            </form>

            <div class="login-links" style="margin-top:20px; padding-top:15px; border-top:1px solid var(--border-color);">
                <a href="doctor/index.php"><i class="fa-solid fa-user-doctor"></i> Doctor Portal</a>
                <a href="admin/index.php"><i class="fa-solid fa-user-shield"></i> Admin Portal</a>
            </div>
        </div>
    </div>

    <!-- Main JavaScript File with Cache-Busting Version Query -->
    <script src="assets/js/main.js?v=<?php echo time(); ?>"></script>

    <!-- Confirm Password Validation Script -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Validate confirm password for Hero Signup Form
        const heroForm = document.getElementById('heroSignupForm');
        if (heroForm) {
            heroForm.addEventListener('submit', function(e) {
                var pwd = document.getElementById('heroRegPassword').value;
                var cpwd = document.getElementById('heroRegConfirmPassword').value;
                var errMsg = document.getElementById('heroPasswordError');
                if (pwd !== cpwd) {
                    e.preventDefault();
                    errMsg.style.display = 'block';
                    document.getElementById('heroRegConfirmPassword').style.borderColor = '#ef4444';
                } else {
                    errMsg.style.display = 'none';
                    document.getElementById('heroRegConfirmPassword').style.borderColor = '';
                }
            });
            // Real-time check on typing
            document.getElementById('heroRegConfirmPassword').addEventListener('input', function() {
                var pwd = document.getElementById('heroRegPassword').value;
                var errMsg = document.getElementById('heroPasswordError');
                if (this.value !== '' && this.value !== pwd) {
                    errMsg.style.display = 'block';
                    this.style.borderColor = '#ef4444';
                } else {
                    errMsg.style.display = 'none';
                    this.style.borderColor = this.value === pwd && this.value !== '' ? '#22c55e' : '';
                }
            });
        }

        // Validate confirm password for Modal Signup Form
        const modalForm = document.getElementById('modalSignupForm');
        if (modalForm) {
            modalForm.addEventListener('submit', function(e) {
                var pwd = document.getElementById('modalRegPassword').value;
                var cpwd = document.getElementById('modalRegConfirmPassword').value;
                var errMsg = document.getElementById('modalPasswordError');
                if (pwd !== cpwd) {
                    e.preventDefault();
                    errMsg.style.display = 'block';
                    document.getElementById('modalRegConfirmPassword').style.borderColor = '#ef4444';
                } else {
                    errMsg.style.display = 'none';
                    document.getElementById('modalRegConfirmPassword').style.borderColor = '';
                }
            });
            // Real-time check on typing
            document.getElementById('modalRegConfirmPassword').addEventListener('input', function() {
                var pwd = document.getElementById('modalRegPassword').value;
                var errMsg = document.getElementById('modalPasswordError');
                if (this.value !== '' && this.value !== pwd) {
                    errMsg.style.display = 'block';
                    this.style.borderColor = '#ef4444';
                } else {
                    errMsg.style.display = 'none';
                    this.style.borderColor = this.value === pwd && this.value !== '' ? '#22c55e' : '';
                }
            });
        }
    });
    </script>

    <?php if (isset($error) || isset($success)) { ?>
        <script>
            // Automatically scroll to the portal section on alert notification
            document.addEventListener('DOMContentLoaded', function() {
                const portal = document.getElementById('portal-section');
                if (portal) {
                    portal.scrollIntoView({ behavior: 'smooth' });
                }
            });
        </script>
    <?php } ?>
</body>
</html>
