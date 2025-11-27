<?php
// appointments/appointment_actions.php
include 'db.php'; 
session_start();
header('Content-Type: application/json');

$response = ['status' => 'error', 'message' => 'Invalid action or missing parameters.'];

// ✅ FIX: Data ko FormData (AJAX) ya standard POST dono se check karein

$action = isset($_POST['action']) ? $_POST['action'] : null;
$id = isset($_POST['id']) ? intval($_POST['id']) : null;

if ($action) {
    
    // 💡 APPOINTMENT CANCEL LOGIC
    if ($action === 'cancel' && $id) {
        
        if (mysqli_query($conn, "UPDATE appointments SET status='cancelled' WHERE id=$id")) {
            $response['status'] = 'success';
            $response['message'] = "Appointment #{$id} Cancelled Successfully!";
        } else {
            $response['message'] = "Error cancelling appointment: " . mysqli_error($conn);
        }
        
    } elseif ($action === 'delete_all') {
        
        if (mysqli_query($conn, "DELETE FROM appointments")) { 
            $response['status'] = 'success';
            $response['message'] = "All Appointments Deleted Successfully!";
        } else {
            $response['message'] = "Error deleting appointments: " . mysqli_error($conn);
        }
    }
}

echo json_encode($response);
exit();
?>