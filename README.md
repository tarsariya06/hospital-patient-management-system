🏥 Hospital Patient Management System

A web-based Hospital Patient Management System developed using PHP and MySQL. This project helps manage hospital activities digitally through separate Admin, Doctor, and Patient panels.

📌 Project Overview

The Hospital Patient Management System is designed to simplify hospital operations such as patient registration, doctor management, appointment booking, medical records, and prescriptions.

The main objective of this project is to make hospital management easier, faster, and more organized.

✨ Features

👨‍💼 Admin Panel
- Admin Dashboard
- Add, Update and Delete Doctors
- Manage Patients
- Manage Appointments
- View Medical Records
- Search Hospital Data

👨‍⚕️ Doctor Panel
- Doctor Dashboard
- View Appointments
- Accept or Reject Appointments
- Manage Patient Medical Records
- Add Medical Notes
- Manage Prescriptions

🧑 Patient Panel
- Patient Registration and Login
- Book Appointments
- View My Appointments
- Cancel Appointments
- View Medical History
- View Prescriptions
- Manage Profile

🛠️ Technologies Used

- HTML5
- CSS3
- JavaScript
- PHP
- MySQL
- Bootstrap (if used)

📂 Complete Project Structure

hospital-patient-management-system/
│
├── admin/
│   ├── dashboard.php
│   ├── manage-doctors.php
│   ├── manage-patients.php
│   ├── manage-appointments.php
│   ├── medical-records.php
│   └── admin-profile.php
│
├── doctor/
│   ├── dashboard.php
│   ├── appointments.php
│   ├── medical-records.php
│   └── prescriptions.php
│
├── api/
│
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── main.js
│   └── images/
│
├── includes/
│   └── config.php
│
├── docs_assets/
│   ├── DFD Diagrams
│   ├── ER Diagrams
│   └── Flowcharts
│
├── ppt & doc/
│   ├── Project Documentation
│   └── Project Presentation
│
├── database.sql
│
├── index.php
├── dashboard.php
├── book-appointment.php
├── medical-history.php
├── my-appointments.php
├── prescriptions.php
├── profile.php
├── logout.php
│
└── README.md


⚙️ Installation & Setup

Requirements
- XAMPP Server
- PHP
- MySQL
- Web Browser
- Code Editor (VS Code recommended)

Step 1: Install XAMPP

Download and install XAMPP on your computer.

Step 2: Copy Project

Copy the project folder into the XAMPP `htdocs` directory.

Example:


C:\xampp\htdocs\hospital


Step 3: Start XAMPP Server

Open XAMPP Control Panel and start:

- Apache
- MySQL

Step 4: Create Database

1. Open phpMyAdmin.
2. Create a new database.
3. Import the `database.sql` file.

phpMyAdmin URL:


http://localhost/phpmyadmin

Step 5: Configure Database

Open `includes/config.php` and configure the database connection according to your local MySQL settings.

Step 6: Run the Project

Open your browser and visit:

http://localhost/hospital/


**Note:** This project runs locally using XAMPP. Apache and MySQL must be running to access the application. It is not automatically hosted online through GitHub.

🗄️ Database Information

- Database: MySQL
- Database File: `database.sql`
- Database Management Tool: phpMyAdmin

🎓 Project Information

| Details | Information |
|---|---|
| Project Name | Hospital Patient Management System |
| Project Type | College Demo Project |
| Course | Bachelor of Computer Applications (BCA) |
| Frontend | HTML, CSS, JavaScript |
| Backend | PHP |
| Database | MySQL |
| Server | XAMPP |

👨‍💻 Author

Himanshu Tarsariya

📄 Disclaimer

This project is developed for educational and academic demonstration purposes only. It is not intended for production hospital use.

⭐ Support

If you find this project useful, please give this repository a star!

Thank you for visiting this repository! ❤️
