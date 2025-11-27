<?php
$toast = "";
$type = "";

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "HMS";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Show toast only after redirect
if (isset($_GET['status']) && $_GET['status'] === "success") {
    $toast = "Your query has been submitted successfully!";
    $type = "success";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name  = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $query = trim($_POST['query']);

    $stmt = $conn->prepare("INSERT INTO quarry (Name, phoneNo, email, quarryy, resolveQ) VALUES (?, ?, ?, ?, 1)");
    $stmt->bind_param("ssss", $name, $phone, $email, $query);

    if ($stmt->execute()) {
        header("Location: index.php?status=success");
        exit;
    } else {
        $toast = "Error: " . $stmt->error;
        $type = "danger";
    }
}
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- AOS Animation Library -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet"/>
    <link rel="stylesheet" href="index.css">
    <style>
        body {
            background: #f5f5f5;
            margin: 0;
            padding: 0;
        }

        .title-box {
            text-align: center;

            /* Animation Setup */
            opacity: 0;
            transform: translateX(-80px);
            animation: slideRight 1.5s ease-out forwards;
        }

        .title-box h6 {
            margin: 0;
            font-size: 20px;
            font-family: 'Bebas Neue', sans-serif;
            letter-spacing: 2px;
            color: #0026ffff;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.2);
        }

        /* Left to Right animation */
        @keyframes slideRight {
            0% {
                opacity: 0;
                transform: translateX(-80px);
            }
            100% {
                opacity: 1;
                transform: translateX(0);
            }
        }
    </style>
</head>
<body>
    <header id="home">
        <nav class="navbar navbar-expand-lg bg-body-tertiary ">
        <div class="container-fluid d-flex justify-content-between ">
            <div class="title-box"><h6>Health manegement system</h6></div>
            <div >
                <form class="d-flex" role="search">
                <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
                <button class="btn btn-outline-success" type="submit">Search</button>
                </form>
            </div>
            <div class="">
                <ul class="navbar-nav">
                    <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a href="#doctor" class="ms-3 nav-link">About</a>
                    </li>
                    <li class="nav-item">
                        <a href="#contact" class="ms-3 nav-link">Contant us</a>
                    </li>
                    <li class="nav-item">
                        <a href="login.php"><button type="button" class="btn btn-outline-primary ms-5">Log In</button></a>
                    </li>
                    <li class="nav-item">
                        <a href="signin.php"><button type="button" class="btn btn-outline-primary ms-2">sign Up</button></a>
                    </li>
                </ul>
            </div>

        </div>
        </nav>
        <div id="carouselExampleFade" class="carousel slide carousel-fade">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="image/a1.jpg" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item">
                    <img src="image/b.jpg" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item">
                    <img src="image/c.jpg" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item">
                    <img src="image/4.jpg" class="d-block w-100" alt="...">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </header>
    <main class="my-5" id="healthcheck">

        <!-- Health Check Section -->
        <section class="container text-center my-5">
            <div class="row">
                <div class="col" data-aos="fade-right">
                    <h2 class="mb-3 heading-3d">Check Your Heart Disease</h2>
                    <a href="heartPrediction/heart.php">
                        <img src="image/heart.png" class="rounded-4 shadow-lg" style="width: 220px;">
                    </a>
                </div>

                <div class="col" data-aos="fade-left">
                    <h2 class="mb-3 heading-3d">Check Your Diabetes</h2>
                    <a href="predict/index.php">
                        <img src="image/diabetes.png" class="rounded-4 shadow-lg" style="width: 220px;">
                    </a>
                </div>
            </div>
        </section>

        <!-- Doctors Section -->
        <h1 class="text-center my-4 heading-3d" data-aos="fade-up" id="doctor">Our Faculty</h1>

        <section class="d-flex align-content-start flex-wrap justify-content-center">
            
            <!-- doctor 1 -->
            <div class="card m-3 shadow doctor-card" style="max-width: 540px;" data-aos="zoom-in">
                <div class="row g-0">
                    <div class="col-md-4">
                        <img src="image/drsujit.png" class="img-fluid">
                    </div>
                    <div class="col-md-8">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Dr. Sujit Yadav</h5>
                            <p class="card-text">A General Physician is responsible for diagnosing common illnesses, providing primary medical care, and guiding patients on maintaining good health.</p>
                            <p class="text-body-secondary"><small>15 years experience in this field</small></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- doctor 2 -->
            <div class="card m-3 shadow doctor-card" style="max-width: 540px;" data-aos="zoom-in" data-aos-delay="150">
                <div class="row g-0">
                    <div class="col-md-4">
                        <img src="image/dramit.png" class="img-fluid">
                    </div>
                    <div class="col-md-8">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Dr. Amit Pal</h5>
                            <p class="card-text">A Specialist Doctor focuses on a particular area of medicine such as cardiology, neurology, pediatrics, or orthopedics. </p>
                            <p class="text-body-secondary"><small>12 years experience in this field</small></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card m-3 shadow doctor-card" style="max-width: 540px;" data-aos="zoom-in" data-aos-delay="150">
                <div class="row g-0">
                    <div class="col-md-4">
                        <img src="image/drharsh.png" class="img-fluid">
                    </div>
                    <div class="col-md-8">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Dr. Harsh duby</h5>
                            <p class="card-text">An Emergency Doctor provides immediate medical attention during critical or life-threatening situations.</p>
                            <p class="text-body-secondary"><small>18 years experience in this field</small></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card m-3 shadow doctor-card" style="max-width: 540px;" data-aos="zoom-in" data-aos-delay="150">
                <div class="row g-0">
                    <div class="col-md-4">
                        <img src="image/draadi.png" class="img-fluid">
                    </div>
                    <div class="col-md-8">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Dr. Aaditya kumar</h5>
                            <p class="card-text">A Pediatric Doctor specializes in the healthcare of infants, children, and adolescents. </p>
                            <p class="text-body-secondary"><small>10 years experience in this field</small></p>
                        </div>
                    </div>
                </div>
            </div>

        </section>
        <section id="quary">
            
            <div class="container my-5" data-aos="zoom-in" data-aos-delay="150">
                <div class="row justify-content-center">
                    <div class="col-md-6">

                        <div class="query-card p-4 shadow-lg rounded-4">
                            <h2 class="text-center mb-4 form-title">Ask Your Query</h2>

                            <form action="index.php" method="POST">

                                <!-- Name -->
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Full Name</label>
                                    <input type="text" name="name" class="form-control input-box" required>
                                </div>

                                <!-- Phone -->
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Phone Number</label>
                                    <input type="text" name="phone" class="form-control input-box" required>
                                </div>

                                <!-- Email -->
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Email Address</label>
                                    <input type="email" name="email" class="form-control input-box" required>
                                </div>

                                <!-- Query -->
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Your Query</label>
                                    <textarea name="query" class="form-control input-box" rows="4" required></textarea>
                                </div>

                                <!-- Submit -->
                                <button class="btn btn-primary w-100 submit-btn">Submit</button>

                            </form>
                        </div>

                    </div>
                </div>
            </div>

        </section>
    </main>

    <footer class="footer" id="contact">

    <div class="container">
        <div class="row">

            <!-- Column 1 -->
            <div class="col-md-4 mb-4">
                <h3 class="footer-title">Health Management System</h3>
                <p>Your health, our responsibility.  
                    We provide best-in-class tools to track and manage your health.
                </p>
            </div>

            <!-- Column 2 -->
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold">Quick Links</h5>
                <ul class="list-unstyled mt-3">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#doctor">Doctors</a></li>
                    <li><a href="#healthcheck">Health Check</a></li>
                    <li><a href="quary">Contact</a></li>
                </ul>
            </div>

            <!-- Column 3 -->
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold">Contact Us</h5>
                <p class="mt-3">
                    📍 Location: Ramanujan College , Kalika ji , New Delhi  <br>
                    📞 Phone: +91 9636000032  <br>
                    📧 Email: shara@gmail.com
                </p>

                <div class="social-icons mt-3">
                    <i class="bi bi-facebook"></i>
                    <i class="bi bi-instagram"></i>
                    <i class="bi bi-twitter"></i>
                    <i class="bi bi-youtube"></i>
                </div>
            </div>

        </div>

        <!-- Bottom Bar -->
        <div class="footer-bottom">
            © 2025 Health Management System — All Rights Reserved
        </div>
    </div>

</footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<!-- AOS Animation JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>

<script>
    AOS.init({
        duration: 1000,
        once: true
    });
</script>
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1100;">
    <div id="liveToast" class="toast text-bg-<?= $type ?> border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body">
                <?= $toast ?>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto"
                    data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>


</body>
</html>
<?php if (!empty($toast)) : ?>
<script>
    const toastElement = document.getElementById('liveToast');
    const toast = new bootstrap.Toast(toastElement);
    toast.show();
</script>
<?php endif; ?>
<script> window.chtlConfig = { chatbotId: "4939824351" } </script>
<script async data-id="4939824351" id="chtl-script" type="text/javascript" src="https://chatling.ai/js/embed.js"></script>