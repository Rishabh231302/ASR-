
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Diabetes Prediction Form</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fa;
        }
        .form-card {
            max-width: 600px;
            margin: 40px auto;
            padding: 30px;
            border-radius: 12px;
            background: white;
            box-shadow: 0 4px 18px rgba(0,0,0,0.1);
        }
        h2 {
            font-weight: 700;
            text-align: center;
            margin-bottom: 25px;
            color: #0d6efd;
        }
        .btn-custom {
            font-size: 18px;
            padding: 10px;
        }
    </style>
</head>

<body>

<div class="form-card">
    <h2>Diabetes Prediction Form</h2>

    <form action="index.php" method="post">
        
        <div class="mb-3">
            <label class="form-label">Pregnancies</label>
            <input type="number" class="form-control" name="pregnancies" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Glucose Level</label>
            <input type="number" class="form-control" name="glucose" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Blood Pressure</label>
            <input type="number" class="form-control" name="bloodpressure" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Skin Thickness</label>
            <input type="number" class="form-control" name="skin" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Insulin</label>
            <input type="number" class="form-control" name="insulin" required>
        </div>

        <div class="mb-3">
            <label class="form-label">BMI</label>
            <input type="text" class="form-control" name="bmi" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Diabetes Pedigree Function</label>
            <input type="text" class="form-control" name="dpf" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Age</label>
            <input type="number" class="form-control" name="age" required>
        </div>

        <button type="submit" class="btn btn-primary w-100 btn-custom" name="submit">Predict</button>
    </form>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


    <div class="toast-container position-fixed top-50 start-50 translate-middle" style="z-index: 1050;">
        <div class="toast bg-body-secondary" role="alert" aria-live="assertive" aria-atomic="true" id="responseToast" data-bs-delay="4000" style="max-width: 500px;">

            
            <div class="toast-body  " id="toastBody">
                
                <div id="toastMessageText" class="d-flex justify-content-center fs-3 fw-bold text-primary"></div>
                
                <div class="mt-2 pt-2 d-flex justify-content-center ">
                    <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="toast" aria-label="Close">OK</button>
                </div>
                
            </div>
            
        </div>
    </div>

</body>
</html>
<?php
session_start();
if (isset($_POST['submit'])){
    $data = array(
        "pregnancies"     => $_POST['pregnancies'],
        "glucose"         => $_POST['glucose'],
        "bloodpressure"   => $_POST['bloodpressure'],
        "skin"            => $_POST['skin'],
        "insulin"         => $_POST['insulin'],
        "bmi"             => $_POST['bmi'],
        "dpf"             => $_POST['dpf'],
        "age"             => $_POST['age']
    );

    $json = json_encode($data);
    $encoded = base64_encode($json);

    $command = "python3 pred.py " . $encoded . " 2>&1";
    $result = shell_exec($command);


    
    $lines = explode("\n", trim($result));
    $final_output = trim(end($lines));  // Get the last line only
    echo "<pre>$final_output</pre>";

    if (trim($final_output) == "1") {
        // echo "<h2 style='color:red;'>Result: Diabetes Detected</h2>";
        $_SESSION['toast_message'] = 'Diabetes Detected';
    } else {
        // echo "<h2 style='color:green;'>Result: No Diabetes</h2>";
        $_SESSION['toast_message'] = 'No Diabetes';
    }
    }


?>
<script>
        function showToast(message, type) { 
            const toastElement = document.getElementById('responseToast');

            document.getElementById('toastMessageText').innerHTML = message;

            const toast = new bootstrap.Toast(toastElement); 
            toast.show();
        }
    <?php
    // session_start() ko file ke bilkul shuru mein lagana zaroori hai!
    if (isset($_SESSION['toast_message'])) {
        $message = $_SESSION['toast_message'];
        
        // 💡 Session data ko turant unset karna takki yeh Toast dobara na dikhe
        unset($_SESSION['toast_message']);
    ?>
        // Document load hone par JS function ko call karna
        document.addEventListener('DOMContentLoaded', function() {
            // PHP variables ko JS function mein pass karna
            // 'addslashes' aur 'htmlspecialchars' se quotes aur special characters ko handle kiya jata hai
            showToast('<?= addslashes(htmlspecialchars($message)) ?>');
        });
    <?php
    }
    ?>
</script>