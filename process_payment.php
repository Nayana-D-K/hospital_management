<?php
include 'config/db.php';

// Suppress raw output to avoid corrupting JSON formatting parameters
ini_set('display_errors', 0);
error_reporting(0);

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $appointment_id = isset($_POST['appointment_id']) ? intval($_POST['appointment_id']) : 0;

    if ($appointment_id > 0) {
        $current_time = date('Y-m-d H:i:s');
        
        // Start a safe database transaction block
        $conn->begin_transaction();

        try {
            // 1. Update the Financial Ledger inside the billing table
            $billing_stmt = $conn->prepare("UPDATE billing SET payment_status = 'Paid', paid_at = ? WHERE appointment_id = ?");
            $billing_stmt->bind_param("si", $current_time, $appointment_id);
            $billing_stmt->execute();

            // 2. Automatically upgrade the core appointment lifecycle status to 'Completed'
            $app_stmt = $conn->prepare("UPDATE appointments SET status = 'Completed' WHERE id = ?");
            $app_stmt->bind_param("i", $appointment_id);
            $app_stmt->execute();

            // Commit the structural changes securely to disk
            $conn->commit();

            echo json_encode(['success' => true, 'message' => 'Payment settled and appointment completed successfully.']);
            exit;

        } catch (Exception $e) {
            // Rollback changes completely if any database block fails
            $conn->rollback();
            echo json_encode(['success' => false, 'message' => 'Transaction Engine Rollback: ' . $e->getMessage()]);
            exit;
        }
    }
}

echo json_encode(['success' => false, 'message' => 'Invalid transaction routing parameter sequence.']);
?>