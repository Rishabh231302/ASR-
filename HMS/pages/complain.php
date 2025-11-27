<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbName = "HMS";

$conn = new mysqli($servername, $username, $password, $dbName);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }
$result = $conn->query("SELECT Name, email,phone,complain FROM patient WHERE complainNo = 1");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['resolve'], $_POST['email'])) {
    
    // Agar pehle koi HTML ya space print ho gaya hai to use saaf karein
    ob_clean(); 

    $email = $_POST['email'];
    $action = $_POST['resolve'];

    if ($action === 'resolve') {
        $stmt = $conn->prepare("UPDATE patient SET complainNo = 0 WHERE email = ?");
        $stmt->bind_param("s", $email);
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
    <h1 class="text-center heading-3d">Complains</h1>
    <table class="table table-striped">
        <thead>
            <tr>
            <th>Name</th><th>Email</th><th>Phone</th><th>complain</th><th>action</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr id="row-<?=md5($row['email'])?>"> 
            <td><?=htmlspecialchars($row['Name'])?></td>
            <td><?=htmlspecialchars($row['email'])?></td>
            <td><?=htmlspecialchars($row['phone'])?></td>
            <td><?=htmlspecialchars($row['complain'])?></td>
            <td>
                <button class="btn btn-success" onclick="updateResolve('resolve', '<?=$row['email']?>', 'row-<?=md5($row['email'])?>')">Resolve</button>
            </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>