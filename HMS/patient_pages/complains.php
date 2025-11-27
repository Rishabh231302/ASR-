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

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_SESSION['patient_email'] ?? ''; // patient email session se lo (adjust karo agar alag hai)
    $complain = $_POST['complain'];

    if ($email && !empty($complain)) {
        $stmt = $conn->prepare("UPDATE patient SET complain = ?,complainNo=1 WHERE email = ?");
        $stmt->bind_param("ss", $complain, $email);
        if ($stmt->execute()) {
            echo "<script>alert('complain send')</script>";
        } else {

        }
        $stmt->close();
    } else {
        $message = "Please enter your complaint.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Send Your Complaint</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="card shadow-sm p-4" style="width: 100%; max-width: 600px;">
        <h3 class="mb-4 text-center">Send Your Complaint</h3>

        <?php if (!empty($message)): ?>
            <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form>
            <div class="mb-3">
                <label for="complain" class="form-label">Complaint</label>
                <textarea name="complain" id="complain" rows="5" class="form-control" placeholder="Write your complaint here..." required></textarea>
            </div>

            <button type="button" class="btn btn-primary w-100" onclick="sendComplain1()">Submit Complaint</button>

        </form>
    </div>
</div>

</body>
<script>
function sendComplain1() {
    let complain = document.getElementById('complain').value.trim();
    if (complain === "") {
        alert("Please enter your complaint");
        return;
    }
    complain('resolve',complain)
    // // AJAX request
    // let formData = new FormData();
    // formData.append('complain', complain);

    // fetch('complain.php', { method: 'POST', body: formData })
    // .then(response => response.text())
    // .then(data => {
    //     alert("Complaint sent successfully!");
    //     document.getElementById('complain').value = ""; // reset textarea
    // })
    // .catch(error => console.error('Error:', error));
}
</script>
</html>