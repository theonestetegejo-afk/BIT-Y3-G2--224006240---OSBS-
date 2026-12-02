
# Online School Bus Attendance System

**Course:** University of Rwanda - BIT Level 3  
**Project Type:** Web Application (MVC Architecture)  
**Motto:** Every Student. Every Journey. Every Record.

## 1. Project Overview
The Online School Bus Attendance System is a web-based application designed to track student boarding and alighting on school buses in real-time. It provides a secure platform for Administrators to manage the system, Drivers to record attendance, and Parents to monitor their children's safety.

## 2. Technologies Used
- **Frontend:** HTML5, CSS3, Vanilla JavaScript, Fetch API (AJAX).
- **Backend:** Pure PHP (MVC-style structure, PDO).
- **Database:** MySQL (InnoDB, 3NF).
- **Environment:** XAMPP (Apache, PHP 8+, MySQL).

## 3. Features Implemented
- **Authentication:** Secure login/registration with password hashing.
- **Role-Based Access Control (RBAC):** Separate dashboards for Admin, Driver, and Parent.
- **Admin Panel:** Full CRUD for Users, Buses, and Students. View all attendance logs and reports.
- **Driver Panel:** View assigned bus, record boarding/alighting, prevent duplicate entries.
- **Parent Portal:** View real-time attendance of their own children.
- **AJAX Integration:** Live search for attendance records.

## 4. Installation & Setup Instructions

### Prerequisites
- XAMPP installed (Apache and MySQL running).
- Web browser (Chrome, Firefox, Edge).

### Step 1: Setup the Project Folder
1. Copy the entire `online-school-bus-attendance` folder into your XAMPP `htdocs` directory.
   *(e.g., `C:\xampp\htdocs\online-school-bus-attendance`)*

### Step 2: Database Setup
1. Open your browser and go to `http://localhost/phpmyadmin/`.
2. Create a new database named: `school_bus_attendance` (Collation: `utf8mb4_general_ci`).
3. Select the database, go to the **SQL** tab, and run the code from `database/schema.sql`.
4. Run the code from `database/seed.sql` to insert sample data.
   ## TEST OF ONLINE BUS ATTENDANCE SYSTEM
   ## INVALID LOGIN VALIDATION
   <img width="942" height="891" alt="Screenshot 2026-11-25 153018" src="https://github.com/user-attachments/assets/68cfe8ff-d61a-4849-adf2-33dba7e4845e" />
   ## TEST DATABASE OF ONLINE BUS ATTENDANCE SYSTEM
   <img width="1892" height="980" alt="Screenshot 2026-11-25 153138" src="https://github.com/user-attachments/assets/5cdc46dd-e68a-4379-bc40-48cd9f41e305" />

   ## TEST TO SEND A MESSAGE
   <img width="1626" height="896" alt="Screenshot 2026-11-25 165743" src="https://github.com/user-attachments/assets/163a5d93-b49a-4990-bbc9-056b91b1350f" />
  ## ADMIN PANEL
  <img width="1888" height="948" alt="Screenshot 2026-11-24 212633" src="https://github.com/user-attachments/assets/91f87236-bc10-4be5-b5eb-31b82ab7f3b7" />


### Step 3: Database Configuration
1. Open `config/database.php`.
2. Ensure your credentials match your XAMPP setup (usually root with an empty password):
```php
$host = 'localhost';
$dbname = 'school_bus_attendance';
$username = 'root';
$password = ''; 

# BIT-Y3-G2--224006240---OSBS-
   Online School Bus Attendance System helps  Drivers mark student boarding/alighting; parents view logs




