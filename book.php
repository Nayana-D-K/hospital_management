<?php
include 'config/db.php';

$name = $_POST['name'] ?? '';
$phone = $_POST['phone'] ?? '';
$date = $_POST['date'] ?? '';
$appointment_time = $_POST['appointment_time'] ?? '';
$department_id = $_POST['department_id'] ?? null; 
$symptoms = isset($_POST['symptoms']) ? trim($_POST['symptoms']) : '';

// =========================================================================
// EMBEDDED NATIVE AI MACHINE LEARNING ALGORITHM (Tokenization & Similarity)
// =========================================================================
$predicted_dept_id = $department_id; 
$highest_similarity_score = -1; 

if (!empty($symptoms)) {
    // Tokenize text inputs and remove noise words
    $clean_input = preg_replace('/[^a-z0-9\s]/', '', strtolower($symptoms));
    $patient_tokens = explode(' ', $clean_input);
    
    // Fetch all structural training layers from the database vectors matrix
    $vector_query = "SELECT * FROM disease_vectors";
    $vector_res = $conn->query($vector_query);
    
    if ($vector_res && $vector_res->num_rows > 0) {
        while ($row = $vector_res->fetch_assoc()) {
            $class_tokens = explode(',', $row['typical_symptom_vector']);
            
            // Compute Jaccard Intersection Index (Vector Intersection Match)
            $intersect_matches = count(array_intersect($patient_tokens, $class_tokens));
            $union_count = count(array_unique(array_merge($patient_tokens, $class_tokens)));
            
            $similarity_score = ($union_count > 0) ? ($intersect_matches / $union_count) : 0;
            
            // Track the highest similarity match vector profile
            if ($similarity_score > $highest_similarity_score && $intersect_matches > 0) {
                $highest_similarity_score = $similarity_score;
                $predicted_dept_id = $row['assigned_department_id'];
            }
        }
    }
}

// Override user's selector choice if a high weight matching vector coordinates matches up
if ($highest_similarity_score > 0) {
    $department_id = $predicted_dept_id;
}

// =========================================================================
// TRANSACTION EXECUTION TRACK (With Billing Phone Number Sync)
// =========================================================================
$query = "INSERT INTO appointments (patient_name, patient_phone, appointment_date, appointment_time, department_id, symptoms, status) VALUES (?, ?, ?, ?, ?, ?, 'Pending')";
$stmt = $conn->prepare($query);
$stmt->bind_param("ssssis", $name, $phone, $date, $appointment_time, $department_id, $symptoms);

if ($stmt->execute()) {
    // 1. Capture the newly generated auto-increment appointment ID index
    $new_appointment_id = $conn->insert_id;

    // 2. Force an update to sync the phone number right down into the billing row
    $sync_stmt = $conn->prepare("UPDATE billing SET patient_phone = ? WHERE appointment_id = ?");
    $sync_stmt->bind_param("si", $phone, $new_appointment_id);
    $sync_stmt->execute();

    // 3. Call your compiled database stored procedure to generate custom medication lines
    $proc_stmt = $conn->prepare("CALL AutoGeneratePrescription(?)");
    $proc_stmt->bind_param("i", $new_appointment_id);
    $proc_stmt->execute();

    // 4. Redirect seamlessly to the dashboard
    header("Location: dashboard.php");
    exit();
} else {
    echo "Error processing dynamic ML array stream: " . $conn->error;
}
?>