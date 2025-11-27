<?php
// appointments/index.php
// Zaroori: Path to db.php adjust karein. Agar db.php main folder mein hai, toh '../db.php' use karein.
include 'db.php'; 
session_start(); 
?>

<div class="container p-4">
    <h2 class="mb-4 text-center">Appointment Dashboard</h2>
    <button class="btn btn-primary mb-3" onclick="parent.loadPage('appointments/book.php')">+ Book Appointment</button>

    <div class="d-flex flex-wrap justify-content-center mb-5">
    <?php
    $time_slots = ["10:00 AM", "11:00 AM", "12:00 PM", "2:00 PM", "3:00 PM"];
    $display_slots = ["10:00 AM - 11:00 AM", "11:00 AM - 12:00 PM", "12:00 PM - 1:00 PM",
                      "2:00 PM - 3:00 PM", "3:00 PM - 4:00 PM"];

    foreach ($time_slots as $index => $slot) {
        $count = mysqli_fetch_assoc(mysqli_query($conn,
            "SELECT COUNT(*) as total FROM appointments WHERE time_slot='$slot' AND status='booked'"
        ))['total'];

        // Card classes
        $card_class = "card text-center shadow-lg border-primary h-100";
        $header_class = "card-header bg-primary text-white fs-6 fw-bold p-2";
        $body_class = "card-body p-2";
        
        // Count display classes
        $count_class = "display-4 fw-bold text-danger mb-0";
        
        echo "<div class='p-2' style='min-width: 180px; max-width: 200px;'>";
        echo "<div class='{$card_class}'>";
        
        // Card Header (Time Slot)
        echo "<div class='{$header_class}'>";
        echo "{$display_slots[$index]}";
        echo "</div>";
        
        // Card Body (Count)
        echo "<div class='{$body_class}'>";
        echo "<div class='{$count_class}'>{$count}</div>";
        echo "<div class='text-muted small mt-1'>Appointments Booked</div>";
        echo "</div>";
        
        echo "</div>"; // End card
        echo "</div>"; // End p-2 wrapper
    }
    ?>
</div>

    <h3 class="mb-3">All Appointments</h3>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Patient</th>
                <th>Contact</th>
                <th>Time Slot</th>
                <th>Status</th>
                <th>Cancel/Print</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM appointments ORDER BY id, time_slot");

        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr id='appointment-{$row['id']}'>
                <td>{$row['id']}</td>
                <td>{$row['patient_name']}</td>
                <td>{$row['contact']}</td>
                <td>{$row['time_slot']}</td>
                <td>{$row['status']}</td>
                <td>";
            if($row['status'] == 'booked'){
                // AJAX Cancel Button (admin.php ka function call karega)
                echo "<button class='btn btn-danger btn-sm' onclick='cancelAppointment({$row['id']}, this)'>Cancel</button>";
                // Print Button (jQuery se handle hoga)
                echo "<button class='btn btn-primary btn-sm print-btn ms-4' data-id='{$row['id']}'> Print <i class='fas fa-print'></i> </button>";
            } else {
                echo "---";
            }
            echo "</td>
            </tr>";
        }
        ?>
        </tbody>
    </table>
</div>

<div class="text-center mt-4">
    <button type="button" class="btn btn-danger" onclick="deleteTodayAppointments()"> 
        Delete Today's Appointments
    </button>
</div>



