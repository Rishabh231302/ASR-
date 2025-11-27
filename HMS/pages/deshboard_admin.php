<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbName = "HMS";

$conn = new mysqli($servername, $username, $password, $dbName);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }
$doctors = 0;
$result_d = $conn->query("SELECT email FROM doctor WHERE approve = 1");
while ($row = $result_d->fetch_assoc()){
    $doctors += 1;
}
$admin = 0;
$result_a = $conn->query("SELECT email FROM admit");
while ($row = $result_a->fetch_assoc()){
    $admin += 1;
}
$patient = 0;
$result_p = $conn->query("SELECT email FROM patient ");
while ($row = $result_p->fetch_assoc()){
    $patient += 1;
}
$nurse = 0;
$result_n = $conn->query("SELECT email FROM nurse ");
while ($row = $result_n->fetch_assoc()){
    $nurse += 1;
}
$income = 0;
$complain =0;
$result_c = $conn->query("SELECT email FROM patient where complainNo = 1");
while ($row = $result_c->fetch_assoc()){
    $complain += 1;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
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
    <h1 class="text-center heading-3d">Admin deshboard</h1>
    <div class="container text-center">
        <div class="row">
            <div class="col border m-4 shadow bg-info bg-gradient fw-semibold fs-4">
                <i class="fa fa-user"></i> <br>
            Total Admin <br> <?php echo $admin; ?>
            </div>
            <div class="col border m-4 shadow bg-info bg-gradient fw-semibold fs-4">
                    <i class="fas fa-user-md"></i> <br>
            Total Doctor <br> <?php echo $doctors; ?>
            </div>
            <div class="col border m-4 shadow bg-info bg-gradient fw-semibold fs-4">
                <i class="fas fa-procedures"></i></i> <br>
            Total patient <br> <?php echo $patient ; ?>
            </div>
        </div>
    </div>
    <div class="container text-center">
        <div class="row">
            <div class="col border m-4 shadow bg-info bg-gradient fw-semibold fs-4">
                <i class="fas fa-user-nurse"></i><br>
            Total nurse <br> <?php echo $nurse ; ?>
            </div>
            <div class="col border m-4 shadow bg-info bg-gradient fw-semibold fs-4">
                <i class="fas fa-wallet"></i> <br>
            Total income <br> <?php echo $income ; ?>
            </div>
            <div class="col border m-4 shadow bg-info bg-gradient fw-semibold fs-4">
                <i class="fas fa-exclamation"></i> <br>
                Total Complains <br> <?php echo $complain ; ?>
            </div>
        </div>
    </div>
</body>

</html>