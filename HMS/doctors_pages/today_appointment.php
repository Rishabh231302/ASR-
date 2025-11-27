<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbName = "HMS";

$conn = new mysqli($servername, $username, $password, $dbName);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }
$result = $conn->query("SELECT * FROM appointments  WHERE doctorApprov = 1 ORDER BY id");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['resolve'], $_POST['id'])) {
    
    // Agar pehle koi HTML ya space print ho gaya hai to use saaf karein
    ob_clean(); 

    $id = $_POST['id'];
    $action = $_POST['resolve'];

    if ($action === 'resolve') {
        $stmt = $conn->prepare("UPDATE appointments SET doctorApprov = 0 WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) { 
            echo "success"; 
        } else { 
            echo "error: " . $conn->error; 
        }

    exit; 
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .heading-3d {
            font-size: 2.5rem;
            font-weight: 800;
            text-align: center;
            margin: 15px 0;
            background: linear-gradient(45deg, #0c75e6ff, #00a1c5ff, #00a2ffff);
            -webkit-background-clip: text;
            color: transparent;
            letter-spacing: 2px;
            position: relative;
            animation: glow 3s linear infinite;
            transition: transform 0.4s ease;
        }
    </style>
</head>
<body>
    <h1 class="text-center heading-3d">Today's Appointments</h1>
    <table class="table table-striped">
        <thead>
            <tr>
            <th>Id</th><th>Petient Name</th><th>Contact</th><th>Time Slot</th><th>Action</th>
            </tr>
            
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr id="row-<?=md5($row['id'])?>">
            <td><?=htmlspecialchars($row['id'])?></td>
            <td><?=htmlspecialchars($row['patient_name'])?></td>
            <td><?=htmlspecialchars($row['contact'])?></td>
            <td><?=htmlspecialchars($row['time_slot'])?></td>
            <td>
                <button class="btn btn-success" onclick="updateResolve('resolve', '<?=$row['id']?>', 'row-<?=md5($row['id'])?>')">Resolve</button>
            </td>
            </tr>
        <?php endwhile; ?>

        </tbody>
    </table>
</body>
</html>