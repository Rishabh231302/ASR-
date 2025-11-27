<?php 
// appointments/book.php
include 'db.php'; 
session_start();

// Agar yeh file POST request se AJAX call se aati hai, toh sirf data process karein
if(isset($_POST['book_action']) && $_POST['book_action'] == 'ajax'){
    
    header('Content-Type: application/json');
    
    // ... baki PHP logic (data processing) same rahega ...
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $time = mysqli_real_escape_string($conn, $_POST['time_slot']);
    $reason = mysqli_real_escape_string($conn, $_POST['reason']);

    $sql = "INSERT INTO appointments (patient_name, contact, reason, time_slot, status) 
             VALUES ('$name', '$contact', '$reason', '$time', 'booked')";

    $success = mysqli_query($conn, $sql);
    
    if ($success) {
        $response = ['status' => 'success', 'message' => "Appointment Booked Successfully!"];
    } else {
        $response = ['status' => 'error', 'message' => "Error booking appointment! " . mysqli_error($conn)];
    }
    
    echo json_encode($response);
    exit();
}
// Ab hum sirf form ka HTML return kar rahe hain

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Appointment</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .card { margin-top: 50px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-4">
                <h3 class="text-center mb-4">Book Your Appointment</h3>
                <form method="POST" id="appointmentForm"> 
                    <div class="mb-3">
                        <label for="name" class="form-label">Patient Name</label>
                        <input type="text" name="name" class="form-control" id="name" placeholder="Enter Name" required>
                    </div>
                    <div class="mb-3">
                        <label for="contact" class="form-label">Contact Number</label>
                        <input type="text" name="contact" class="form-control" id="contact" placeholder="Enter Contact Number" required>
                    </div>
                    <div class="mb-3">
                        <label for="time_slot" class="form-label">Select Time Slot</label>
                        <select name="time_slot" class="form-select" id="time_slot" required>
                            <option value="">Select Time Slot</option>
                            <option>10:00 AM</option>
                            <option>11:00 AM</option>
                            <option>12:00 PM</option>
                            <option>2:00 PM</option>
                            <option>3:00 PM</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="reason" class="form-label">Reason (Optional)</label>
                        <input type="text" name="reason" class="form-control" id="reason" placeholder="Enter Reason">
                    </div>
                    <button type="button" class="btn btn-primary w-100" id="bookSubmitButton">Book Appointment</button> 
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>