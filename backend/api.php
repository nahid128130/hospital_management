<?php

require_once "auth.php";
require_once "db.php";

header("Content-Type: application/json");

function send($data) {
    echo json_encode($data);
    exit();
}

$action = $_GET['action'] ?? '';


// 1. Dashboard counts
if ($action == "dashboard") {

    $patients = $conn->query(
        "SELECT COUNT(*) FROM patients"
    )->fetchColumn();

    $doctors = $conn->query(
        "SELECT COUNT(*) FROM doctors"
    )->fetchColumn();

    $appointments = $conn->query(
        "SELECT COUNT(*) FROM appointments"
    )->fetchColumn();

    send([
        "patients" => $patients,
        "doctors" => $doctors,
        "appointments" => $appointments
    ]);
}


// 2. Get doctors
if ($action == "doctors") {

    $stmt = $conn->query(
        "SELECT * FROM doctors ORDER BY name"
    );

    send($stmt->fetchAll(PDO::FETCH_ASSOC));
}


// 3. Search doctors
if ($action == "search_doctor") {

    $search = $_GET['search'] ?? '';

    $stmt = $conn->prepare(
        "SELECT * FROM doctors
         WHERE name LIKE ? OR specialization LIKE ?"
    );

    $value = "%$search%";

    $stmt->execute([$value, $value]);

    send($stmt->fetchAll(PDO::FETCH_ASSOC));
}


// 4. Get patients
if ($action == "patients") {

    $stmt = $conn->query(
        "SELECT p.*, d.name AS doctor_name
         FROM patients p
         LEFT JOIN doctors d ON p.doctor_id = d.id
         ORDER BY p.id DESC"
    );

    send($stmt->fetchAll(PDO::FETCH_ASSOC));
}


// 5. Patient details
if ($action == "patient_details") {

    $id = $_GET['id'] ?? 0;

    $stmt = $conn->prepare(
        "SELECT p.*, d.name AS doctor_name,
         d.specialization
         FROM patients p
         LEFT JOIN doctors d ON p.doctor_id = d.id
         WHERE p.id = ?"
    );

    $stmt->execute([$id]);

    send($stmt->fetch(PDO::FETCH_ASSOC) ?: []);
}


// 6. Register or edit patient
if ($action == "save_patient") {

    $id = $_POST['id'] ?? '';
    $name = trim($_POST['name'] ?? '');
    $age = $_POST['age'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $disease = trim($_POST['disease'] ?? '');
    $doctor_id = $_POST['doctor_id'] ?? '';

    if (
        $name == '' ||
        !filter_var($age, FILTER_VALIDATE_INT) ||
        $age < 1 ||
        !in_array($gender, ['Male', 'Female', 'Other'], true)
    ) {
        send(["message" => "Please enter valid patient information."]);
    }

    $doctor_id = $doctor_id === '' ? null : $doctor_id;

    if ($id == '') {

        $sql = "INSERT INTO patients
                (name, age, gender, phone, address, disease, doctor_id)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            $name, $age, $gender, $phone,
            $address, $disease, $doctor_id
        ]);

        send(["message" => "Patient registered successfully!"]);

    } else {

        $sql = "UPDATE patients SET
                name=?, age=?, gender=?, phone=?,
                address=?, disease=?, doctor_id=?
                WHERE id=?";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            $name, $age, $gender, $phone,
            $address, $disease, $doctor_id, $id
        ]);

        send(["message" => "Patient updated successfully!"]);

    }
}


// 7. Delete patient
if ($action == "delete_patient") {

    $id = $_POST['id'] ?? 0;

    $stmt = $conn->prepare(
        "DELETE FROM patients WHERE id=?"
    );

    $stmt->execute([$id]);

    send(["message" => "Patient deleted successfully!"]);
}


// 8. Book appointment
if ($action == "book_appointment") {

    $patient = $_POST['patient_id'] ?? '';
    $doctor = $_POST['doctor_id'] ?? '';
    $date = $_POST['date'] ?? '';
    $time = $_POST['time'] ?? '';

    $dateObject = DateTime::createFromFormat('Y-m-d', $date);
    $timeObject = DateTime::createFromFormat('H:i', $time);

    if (
        !filter_var($patient, FILTER_VALIDATE_INT) ||
        !filter_var($doctor, FILTER_VALIDATE_INT) ||
        !$dateObject ||
        $dateObject->format('Y-m-d') !== $date ||
        $date < date('Y-m-d') ||
        !$timeObject ||
        $timeObject->format('H:i') !== $time
    ) {
        send(["message" => "Please enter valid appointment information."]);
    }

    $sql = "INSERT INTO appointments
            (patient_id, doctor_id, appointment_date, appointment_time)
            VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([$patient, $doctor, $date, $time]);

    send(["message" => "Appointment booked successfully!"]);
}


// 9. Get appointments
if ($action == "appointments") {

    $sql = "SELECT a.*, p.name AS patient_name,
            d.name AS doctor_name
            FROM appointments a
            JOIN patients p ON a.patient_id = p.id
            JOIN doctors d ON a.doctor_id = d.id
            ORDER BY a.appointment_date DESC";

    $stmt = $conn->query($sql);

    send($stmt->fetchAll(PDO::FETCH_ASSOC));
}


send(["message" => "Invalid request"]);

?>