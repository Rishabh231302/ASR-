      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

          <script src=
"https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js">
    </script>
<?php
// 1. Buffer start karein taaki hum faltu HTML rok sakein
ob_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbName = "HMS";

$conn = new mysqli($servername, $username, $password, $dbName);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// --- AJAX REQUEST HANDLING ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['email'])) {
    
    // Agar pehle koi HTML ya space print ho gaya hai to use saaf karein
    ob_clean(); 

    $email = $_POST['email'];
    $action = $_POST['action'];

    if ($action === 'approve') {
        $stmt = $conn->prepare("UPDATE doctor SET approve = 1 WHERE email = ?");
        $stmt->bind_param("s", $email);
        if ($stmt->execute()) { 
            echo "success"; 
        } else { 
            echo "error: " . $conn->error; 
        }
    } elseif ($action === 'reject') {
        $stmt = $conn->prepare("DELETE FROM doctor WHERE email = ?");
        $stmt->bind_param("s", $email);
        if ($stmt->execute()) { 
            echo "success"; 
        } else { 
            echo "error: " . $conn->error; 
        }
    }

    exit; 
}

// --- Normal Page Load Logic ---
// Agar ye POST request nahi hai, tabhi hum table dikhayenge
$result = $conn->query("SELECT Name, email, phone_no, DOB FROM doctor WHERE approve = 0");
?>
<style>
        .heading-3d {
            font-size: 2.5rem;
            font-weight: 800;
            text-align: center;
            margin: 20px 0;
            background: linear-gradient(45deg, #0c75e6ff, #00a1c5ff, #00a2ffff);
            -webkit-background-clip: text;
            color: transparent;
            letter-spacing: 2px;
            position: relative;
            animation: glow 3s linear infinite;
            transition: transform 0.4s ease;
        }
</style>
<h2 class="text-center heading-3d">Pending Doctors</h2>
<table class="table table-striped">
  <thead>
    <tr>
      <th>Name</th><th>Email</th><th>Phone</th><th>Action</th>
    </tr>
  </thead>
  <tbody>
  <?php while ($row = $result->fetch_assoc()): ?>
    <tr id="row-<?=md5($row['email'])?>"> 
      <td><?=htmlspecialchars($row['Name'])?></td>
      <td><?=htmlspecialchars($row['email'])?></td>
      <td><?=htmlspecialchars($row['phone_no'])?></td>
      <td>
        <button class="btn btn-success" onclick="updateDoctor('approve', '<?=$row['email']?>', 'row-<?=md5($row['email'])?>')">Approve</button>
        <button class="btn btn-danger" onclick="if(confirm('Reject karna hai?')) updateDoctor('reject', '<?=$row['email']?>', 'row-<?=md5($row['email'])?>')">Reject</button>
      </td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>
