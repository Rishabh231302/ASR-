<?php
include 'db.php';

if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    $res = mysqli_query($conn, "SELECT * FROM appointments WHERE id='$id'");
    $row = mysqli_fetch_assoc($res);

    if($row){
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <title>Appointment Report</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <style>
                body { font-family: Arial, sans-serif; padding: 40px; }
                h1 { text-align: center; margin-bottom: 40px; }
                .report-table { width: 100%; border-collapse: collapse; }
                .report-table th, .report-table td { border: 1px solid #333; padding: 10px; }
                .report-table th { background-color: #0d6efd; color: white; }
            </style>
        </head>
        <body>
            <h1>Health Management System</h1>
            <h3>Appointment Details</h3>
            <table class="report-table">
                <tr>
                    <th>Appointment ID</th>
                    <td><?php echo $row['id']; ?></td>
                </tr>
                <tr>
                    <th>Patient Name</th>
                    <td><?php echo $row['patient_name']; ?></td>
                </tr>
                <tr>
                    <th>Contact</th>
                    <td><?php echo $row['contact']; ?></td>
                </tr>
                <tr>
                    <th>Time Slot</th>
                    <td><?php echo $row['time_slot']; ?></td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td><?php echo $row['status']; ?></td>
                </tr>
            </table>
        </body>
        </html>
        <?php
    } else {
        echo "Appointment not found!";
    }
}
?>
