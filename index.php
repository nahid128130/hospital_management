<?php
require_once "backend/auth.php";
?>

<!DOCTYPE html>
<html>
<head>

    <title>Hospital Management System</title>

    <link rel="stylesheet" href="frontend/css/style.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

</head>

<body>

<div class="sidebar">

    <h2>🏥 Hospital</h2>

    <a href="#" onclick="showPage('dashboard')">Dashboard</a>

    <a href="#" onclick="showPage('patients')">Patients</a>

    <a href="#" onclick="showPage('register')">Register Patient</a>

    <a href="#" onclick="showPage('doctors')">Search Doctors</a>

    <a href="#" onclick="showPage('appointments')">Appointments</a>

    <a href="backend/logout.php" class="logout">Logout</a>

</div>


<div class="main">

    <div class="topbar">
        <h2>Hospital Management System</h2>

        <span>
            Admin: <?php echo htmlspecialchars($_SESSION['admin']); ?>
        </span>
    </div>


    <!-- Dashboard -->

    <section id="dashboard" class="page">

        <h2>Dashboard</h2>

        <div class="cards">

            <div class="card">
                <h3>Total Patients</h3>
                <h1 id="totalPatients">0</h1>
            </div>

            <div class="card">
                <h3>Total Doctors</h3>
                <h1 id="totalDoctors">0</h1>
            </div>

            <div class="card">
                <h3>Appointments</h3>
                <h1 id="totalAppointments">0</h1>
            </div>

        </div>

    </section>


    <!-- Patient Registration -->

    <section id="register" class="page" style="display:none">

        <h2>Patient Registration</h2>

        <form id="patientForm" class="form-box">

            <input type="hidden" name="id" id="patientId">

            <label>Patient Name</label>
            <input type="text" name="name" required>

            <label>Age</label>
            <input type="number" name="age" min="1" required>

            <label>Gender</label>

            <select name="gender" required>
                <option value="">Select Gender</option>
                <option>Male</option>
                <option>Female</option>
                <option>Other</option>
            </select>

            <label>Phone</label>
            <input type="text" name="phone">

            <label>Address</label>
            <textarea name="address"></textarea>

            <label>Disease</label>
            <input type="text" name="disease">

            <label>Select Doctor</label>
            <select name="doctor_id" id="patientDoctor">
                <option value="">No doctor selected</option>
            </select>

            <button type="submit" id="saveButton">
                Register Patient
            </button>

            <button type="button" class="cancel-btn"
                    onclick="resetPatientForm()">
                Clear
            </button>

        </form>

        <p id="patientMessage"></p>

    </section>


    <!-- Patient List -->

    <section id="patients" class="page" style="display:none">

        <h2>Patient List</h2>

        <input type="text"
               id="patientSearch"
               placeholder="Search patient">

        <div class="table-box">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Age</th>
                        <th>Gender</th>
                        <th>Doctor</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody id="patientList"></tbody>

            </table>

        </div>

    </section>


    <!-- Patient Details -->

    <section id="details" class="page" style="display:none">

        <h2>Patient Details</h2>

        <div class="form-box" id="patientDetails">

            Select a patient from the patient list.

        </div>

    </section>


    <!-- Doctor Search -->

    <section id="doctors" class="page" style="display:none">

        <h2>Doctor Search</h2>

        <input type="text"
               id="doctorSearch"
               placeholder="Search by doctor name or specialization">

        <div class="table-box">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Doctor Name</th>
                        <th>Specialization</th>
                        <th>Phone</th>
                    </tr>
                </thead>

                <tbody id="doctorList"></tbody>

            </table>

        </div>

    </section>


    <!-- Appointment Booking -->

    <section id="appointments" class="page" style="display:none">

        <h2>Appointment Booking</h2>

        <form id="appointmentForm" class="form-box">

            <label>Select Patient</label>

            <select name="patient_id" id="appointmentPatient" required>
                <option value="">Select Patient</option>
            </select>

            <label>Select Doctor</label>

            <select name="doctor_id" id="appointmentDoctor" required>
                <option value="">Select Doctor</option>
            </select>

            <label>Appointment Date</label>

            <input type="date" name="date"
                   id="appointmentDate" required>

            <label>Appointment Time</label>

            <input type="time" name="time" required>

            <button type="submit">Book Appointment</button>

        </form>

        <p id="appointmentMessage"></p>

        <h2>Appointment List</h2>

        <div class="table-box">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody id="appointmentList"></tbody>

            </table>

        </div>

    </section>

</div>

<script src="frontend/js/script.js"></script>

</body>
</html>