<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbName = "HMS";

$conn = new mysqli($servername, $username, $password, $dbName);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if patient is logged in
if (!isset($_SESSION['patient_email'])) {
    header("Location: ../login.php");
    exit;
}

$email = $_SESSION['patient_email'];

// Fetch patient data from DB
$stmt = $conn->prepare("SELECT Name, image,email, gender, phone, add1 ,bloodGroup FROM patient WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$patient = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patient Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .profile-card { background: #fff; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .profile-card img { width: 150px; height: 150px; object-fit: cover; border-radius: 50%; border: 3px solid #0d6efd; }
        .profile-card h2 { font-weight: 700; margin-top: 15px; }
        .profile-info { margin-top: 20px; }
        .profile-info li { padding: 10px 0; border-bottom: 1px solid #eee; }
        .edit-btn { margin-top: 20px; }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="profile-card text-center">
                <!-- Profile Picture -->
                <img src="uploads/<?php echo htmlspecialchars($patient['image'] ); ?>" alt="Profile Picture">

                <!-- Patient Name -->
                <h2><?php echo htmlspecialchars($patient['Name']); ?></h2>
                <p class="text-muted"><?php echo htmlspecialchars($patient['email']); ?></p>

                <!-- Patient Info -->
                <ul class="list-unstyled profile-info text-start mt-4">
                    <li><strong>Gender:</strong> <?php echo htmlspecialchars($patient['gender']); ?></li>
                    <li><strong>Phone:</strong> <?php echo htmlspecialchars($patient['phone']); ?></li>
                    <li><strong>Address:</strong> <?php echo htmlspecialchars($patient['add1']); ?></li>
                    <li><strong>Blood Group:</strong> <?php echo htmlspecialchars($patient['bloodGroup']); ?></li>
                </ul>

                <!-- <a href="edit_profile.php" class="btn btn-primary edit-btn">Edit Profile</a> -->
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

