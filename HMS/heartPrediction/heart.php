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
    <h2>Heart Disease Prediction Form</h2>

    <form action="heart.php" method="post">
        
        <div class="mb-3">
            <label class="form-label">Age</label>
            <input type="number" class="form-control" name="age" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Gender</label>
            <select class="form-select" aria-label="Default select example" name="gender">
                <option selected>Select Your Gender</option>
                <option value="1">Male</option>
                <option value="0">Female</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Resting BP</label>
            <input type="number" class="form-control" name="RestingBP" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Cholesterol</label>
            <input type="number" class="form-control" name="cholesterol" required>
        </div>

        <div class="mb-3">
            <label class="form-label">FastingBS</label>
            <input type="number" class="form-control" name="FastingBS" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Max HR</label>
            <input type="number" class="form-control" name="MaxHR" required>
        </div>

        <div class="mb-3">
            <label class="form-label">ExerciseAngina</label>
            <select class="form-select" aria-label="Default select example" name="ExerciseAngina">
                <option selected>Select Your Exercise Angina</option>
                <option value="1">Yes</option>
                <option value="0">No</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Oldpeak</label>
            <input type="text" class="form-control" name="Oldpeak" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Chest Pain Type</label>
            <select class="form-select" aria-label="Default select example" name="ChestPainType">
                <option selected>Select Your Chest Pain Type</option>
                <option value="0">ASY</option>
                <option value="1">ATA</option>
                <option value="2">NAP</option>
                <option value="3">TA</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Resting ECG</label>
            <select class="form-select" aria-label="Default select example" name="RestingECG">
                <option selected>Select Your Resting ECG</option>
                <option value="0">LVH</option>
                <option value="1">Normal</option>
                <option value="2">ST</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">ST_Slope</label>
            <select class="form-select" aria-label="Default select example" name="ST_Slope">
                <option selected>Select Your ST_Slope</option>
                <option value="0">Down</option>
                <option value="1">Flat</option>
                <option value="2">Up</option>
            </select>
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
// session_start();
if (isset($_POST['submit'])){
    $data = array(
        "age"     => $_POST['age'],
        "gender"         => $_POST['gender'],
        "RestingBP"   => $_POST['RestingBP'],
        "cholesterol"            => $_POST['cholesterol'],
        "FastingBS"         => $_POST['FastingBS'],
        "MaxHR"             => $_POST['MaxHR'],
        "ExerciseAngina"             => $_POST['ExerciseAngina'],
        "Oldpeak"             => $_POST['Oldpeak'],
        "ChestPainType"         => $_POST['ChestPainType'],
        "RestingECG"             => $_POST['RestingECG'],
        "ST_Slope"             => $_POST['ST_Slope']
    );

    $json = json_encode($data);
    $encoded = base64_encode($json);

    $command = "python3 heart.py " . $encoded . " 2>&1";
    $result = shell_exec($command);


    
    $lines = explode("\n", trim($result));
    $final_output = trim(end($lines));  // Get the last line only
    // echo "<pre>$final_output</pre>";

    if (trim($final_output) == "1") {
        $_SESSION['toast_message'] = 'Heart Disease';
    } else {
        $_SESSION['toast_message'] = 'No Heart Disease';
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