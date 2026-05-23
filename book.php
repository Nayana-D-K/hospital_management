<?php
include 'config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $department_id = intval($_POST['department_id']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    $symptoms = mysqli_real_escape_string($conn, $_POST['symptoms']); // Capture symptoms

    // 1. Relational Insert including symptoms column
    $sql = "INSERT INTO appointments (patient_name, patient_phone, department_id, appointment_date, symptoms) 
            VALUES ('$name', '$phone', '$department_id', '$date', '$symptoms')";

    if ($conn->query($sql) === TRUE) {
        $last_appointment_id = $conn->insert_id;

        // 2. Generate corresponding relational billing row
        $billing_sql = "INSERT INTO billing (appointment_id, consultation_fee, pharmacy_fee, room_charges) 
                        VALUES ($last_appointment_id, 500.00, 150.00, 0.00)";
        $conn->query($billing_sql);

        echo "<script>alert('Appointment Booked via AI Triage Tool Successfully!'); window.location.href='index.php';</script>";
    } else {
        echo "Error logging record: " . $conn->error;
    }
}
?>