<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbName = "HMS";
$conn = new mysqli ($servername,$username,$password,$dbName);

if(isset($_POST["submit"])){
    $name=  $_POST["firstname"] ." ". $_POST["lastname"];
    $email = $_POST['email'];
    if($_POST["role"]=="doctor"){
        try{
            $sql = "insert into doctor(Name,email,password,phone_no,DOB,gender,Address1,city,state,zip) VALUES ('$name', '{$_POST['email']}', '{$_POST['password']}', '{$_POST['phone']}', '{$_POST['dob']}', '{$_POST['gender']}', '{$_POST['add1']}', '{$_POST['city']}', '{$_POST['state']}', '{$_POST['zip']}')";
            if(mysqli_query($conn, $sql)){
                // echo "<script>alert('Signup successful! and  Your account will be activated after admin approval.');</script>";
                // echo "<script>window.location.href='login.php';</script>";
                // SUCCESS: Message aur type ko Session mein save karein
                $_SESSION['toast_message'] = 'Signup successful! Your account will be activated after admin approval.';
                $_SESSION['toast_type'] = 'success';
                
                // Login page par redirect karein (Page reload hoga)
                header("Location: login.php");
                exit;
            } else {
                // echo "<script>alert('Something went wrong!');</script>";
                $_SESSION['toast_message'] = 'Registration failed: Something went wrong!';
                $_SESSION['toast_type'] = 'danger';
            }
        }
        catch (mysqli_sql_exception $e) {
        // Check if the error is duplicate entry (MySQL error code 1062)
            if ($e->getCode() == 1062) {
                // echo "<script>alert('Email already exists! Please use another one.');</script>";
                // echo "<script>window.location.href='signin.php';</script>";
                $_SESSION['toast_message'] = 'Email already exists! Please use another one.';
                $_SESSION['toast_type'] = 'danger';
            } else {
                // echo "<script>alert('Database error occurred. Please try again later.');</script>";
                // echo "<script>window.location.href='signin.php';</script>";
                $_SESSION['toast_message'] = 'Database error occurred. Please try again later.';
                $_SESSION['toast_type'] = 'danger';
            }
        }
    }

    if($_POST["role"]=="patient"){
        try{
            $sql = "insert into doctor(Name,email,password,phone_no,dob,gender,add1,city,state,zip) VALUES ('$name', '{$_POST['email']}', '{$_POST['password']}', '{$_POST['phone']}', '{$_POST['dob']}', '{$_POST['gender']}', '{$_POST['add1']}', '{$_POST['city']}', '{$_POST['state']}', '{$_POST['zip']}')";
            if(mysqli_query($conn, $sql)){
                echo "<script>alert('Signup successful!');</script>";
                echo "<script>window.location.href='login.php';</script>";
            } else {
                echo "<script>alert('Something went wrong!');</script>";
            }
        }
        catch (mysqli_sql_exception $e) {
        // Check if the error is duplicate entry (MySQL error code 1062)
            if ($e->getCode() == 1062) {
                echo "<script>alert('Email already exists! Please use another one.');</script>";
                echo "<script>window.location.href='signin.php';</script>";
            } else {
                echo "<script>alert('Database error occurred. Please try again later.');</script>";
                echo "<script>window.location.href='signin.php';</script>";
            }
        }
    }

    if($_POST["role"]=="receptionist"){
        try{
        $sql = "insert into receptionist(Name,email,password,phone_no,dob,gender,add1,city,state,zip) VALUES ('$name', '{$_POST['email']}', '{$_POST['password']}', '{$_POST['phone']}', '{$_POST['dob']}', '{$_POST['gender']}', '{$_POST['add1']}', '{$_POST['city']}', '{$_POST['state']}', '{$_POST['zip']}')";            if(mysqli_query($conn, $sql)){
                echo "<script>alert('Signup successful!');</script>";
                echo "<script>window.location.href='login.php';</script>";
            } else {
                echo "<script>alert('Something went wrong!');</script>";
            }
        }
        catch (mysqli_sql_exception $e) {
        // Check if the error is duplicate entry (MySQL error code 1062)
            if ($e->getCode() == 1062) {
                echo "<script>alert('Email already exists! Please use another one.');</script>";
                echo "<script>window.location.href='signin.php';</script>";
            } else {
                echo "<script>alert('Database error occurred. Please try again later.');</script>";
                echo "<script>window.location.href='signin.php';</script>";
            }
        }
    }

}
?>





<!DOCTYPE html>
<html lang="en">
<style>
  #form{
    margin-top:30px;
    margin-left:150px;
    margin-right:150px;
    padding : 18px;
  }
  label.required::after {
    content: " *";
    color: red;
    font-weight: bold;
  }
  .hidden { display: none; }
  .section { border: 1px solid #ccc; padding: 15px; margin-top: 10px; border-radius: 5px; }
  .heading-3d {
        font-size: 2.0rem;
        font-weight: 800;
        text-align: center;
        margin: 30px 0;
        background: linear-gradient(45deg, #0076f5ff, #007fe7ff, #88d2fdff);
        -webkit-background-clip: text;
        color: transparent;
        letter-spacing: 2px;
        position: relative;
        animation: glow 3s linear infinite;
        transition: transform 0.4s ease;
    }
</style>
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

          <script src=
"https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js">
    </script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1 class="heading-3d"><center>signin</center></h1>
    <div class="login border border-light" id="form" data-aos="fade-down">
        <form class="was-validated " action="signin.php" method="post">
            <div class="row">
                <div class="col">
                    <label for="firstNameInput" class="required">First name</label>
                    <input type="text" class="form-control" id="firstNameInput" placeholder="First name" name="firstname" required>
                </div>
                <div class="col ">
                    <label for="" class="">Last name</label>
                    <input type="text" class="form-control" placeholder="Last name" name="lastname">
                </div>
            </div>
            <div class="row">
                <div class="form-group col-md-6">
                    <label for="inputEmail4" class="required">Email</label>
                    <input type="email" class="form-control" id="inputEmail4" name="email" required>
                </div>
                <div class="col ">
                    <label for="phone" class="required">Phone No.</label>
                    <input type="tel" class="form-control" id=phone" placeholder="Phone Number" name="phone" required>
                </div>                
            </div>
            <div class="row">
                <div class="form-group col-md-6">
                    <label for="inputpass1" class="required">Create Password</label>
                    <input type="password" class="form-control" id="inputpass1" name=password required minlength="6">
                </div>
                <div class="col">
                    <label for="inputpass2" class="required">Confirm Password</label>
                    <input type="password" class="form-control" id="inputpass2" required>
                    <div id="passwordMatchFeedback" class="invalid-feedback">
                        Passwords do not match.
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="form-group col-md-6">
                    <label for="inputage" class="required">DOB</label>
                    <input type="date" class="form-control" id="inputage" name="dob" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="inputGender" class="required">Gender</label>
                    <select id="inputGender" class="form-control" name="gender" required>
                        <option value="">select your Gender</option>
                        <option value="male">Male</option>
                        <option value="Female">Female</option>
                        <option value="other">other</option>
                    </select>
                </div>
            </div>
            <div class="form-group ">
                <label for="inputAddress" class="required">Address</label>
                <input type="text" class="form-control" id="inputAddress" placeholder="1234 Main St" name="add1" required>
            </div>
            <div class="form-group">
                <label for="inputAddress2">Address 2</label>
                <input type="text" class="form-control" id="inputAddress2" placeholder="Apartment, studio, or floor" name="add2">
            </div>
            <div class="row">
                <div class="form-group col-md-6">
                    <label for="inputCity" class="required">City</label>
                    <input type="text" class="form-control" id="inputCity" name="city" required>
                </div>
                <div class="form-group col-md-4">
                    <label for="inputState" class="required">State</label>
                    <select id="inputState" class="form-control" name="state" required>
                        <option value="">select your state</option>
                        <option value="Andhra Pradesh">Andhra Pradesh</option>
                        <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                        <option value="Assam">Assam</option>
                        <option value="Bihar">Bihar</option>
                        <option value="Chhattisgarh">Chhattisgarh</option>
                        <option value="Delhi">Delhi</option>
                        <option value="Goa">Goa</option>
                        <option value="Gujarat">Gujarat</option>
                        <option value="Haryana">Haryana</option>
                        <option value="Himachal Pradesh">Himachal Pradesh</option>
                        <option value="Jharkhand">Jharkhand</option>
                        <option value="Karnataka">Karnataka</option>
                        <option value="Kerala">Kerala</option>
                        <option value="Madhya Pradesh">Madhya Pradesh</option>
                        <option value="Maharashtra">Maharashtra</option>
                        <option value="Manipur">Manipur</option>
                        <option value="Meghalaya">Meghalaya</option>
                        <option value="Mizoram">Mizoram</option>
                        <option value="Nagaland">Nagaland</option>
                        <option value="Odisha">Odisha</option>
                        <option value="Punjab">Punjab</option>
                        <option value="Rajasthan">Rajasthan</option>
                        <option value="Sikkim">Sikkim</option>
                        <option value="Tamil Nadu">Tamil Nadu</option>
                        <option value="Telangana">Telangana</option>
                        <option value="Tripura">Tripura</option>
                        <option value="Uttar Pradesh">Uttar Pradesh</option>
                        <option value="Uttarakhand">Uttarakhand</option>
                        <option value="West Bengal">West Bengal</option>
                        <option value="other">other</option>
                    </select>
                </div>
                <div class="form-group col-md-2">
                    <label for="inputZip" class="required">Zip</label>
                    <input type="text" class="form-control" id="inputZip" name="zip" required>
                </div>
            </div>             
            <div class="row ">
                <div class=" col">
                    <div class="mb-3">
                        <label for="validatedCustomFile" class="form-label">Upload your photo</label>
                        <input class="form-control" type="file" id="validatedCustomFile" required>
                        <div class="invalid-feedback">
                            Please upload a valid file.
                        </div>
                    </div>
                </div>
                <div class="col">
                    <label for="role" class="form-label">Role</label>
                    <select class="form-select" id="role" name="role" required>
                        <option value="">Select Role</option>
                        <option value="patient">Patient</option>
                        <option value="doctor">Doctor</option>
                        <option value="receptionist">Receptionist</option>
                    </select>
                    <div class="invalid-feedback">Please choose a role.</div>
                </div>
            </div>
            <div>
                <!-- Doctor Section -->
        <div id="doctorSection" class="hidden">
          <hr>
          <h5>Doctor Details</h5>
          <div class="col-md-6">
            <label class="form-label">Department</label>
            <input type="text" class="form-control">
          </div>

          <div class="col-md-6">
            <label class="form-label">Medical Reg. No</label>
            <input type="text" class="form-control">
          </div>

          <div class="col-md-6 ">
            <label class="form-label">Specialization</label>
            <input type="text" class="form-control">
          </div>

          <div class="col-md-6 mb-3">
            <label class="form-label">Experience </label>
            <input type="number" class="form-control">
          </div>
        </div>

        <!-- Patient Section -->
        <div id="patientSection" class="hidden">
          <hr>
          <h5>Patient Details</h5>

          <div class="col-md-6">
            <label class="form-label">Blood Group</label>
            <input type="text" class="form-control">
          </div>

          <div class="col-md-6 mb-3">
            <label class="form-label">Allergies</label>
            <input type="text" class="form-control">
          </div>
        </div>
        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary" name="submit">Submit</button>
        </div>
        
        </form>
    </div>
    <div class="toast-container position-fixed top-50 start-50 translate-middle" style="z-index: 1050;">
        <div class="toast text-bg-danger" role="alert" aria-live="assertive" aria-atomic="true" id="responseToast" data-bs-delay="4000" style="max-width: 450px;">
            
            <div class="toast-header bg-danger" id="toastHeader">
                <strong class="me-auto text-white">Notification</strong> 
            </div>
            
            <div class="toast-body bg-danger-subtle" id="toastBody">
                
                <div id="toastMessageText" class="text-dark"></div>
                
                <div class="mt-2 pt-2 d-flex justify-content-end">
                    <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="toast" aria-label="Close">OK</button>
                </div>
                
            </div>
            
        </div>
    </div>
</body>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
  AOS.init();
</script>

<script>
  const roleSelect = document.getElementById('role');
  const doctorSection = document.getElementById('doctorSection');
  const patientSection = document.getElementById('patientSection');

  roleSelect.addEventListener('change', function() {
    const role = this.value;


    doctorSection.classList.add('hidden');
    patientSection.classList.add('hidden');


    if (role === 'doctor') {
      doctorSection.classList.remove('hidden');
    } else if (role === 'patient') {
      patientSection.classList.remove('hidden');
    }
  });

  document.addEventListener('DOMContentLoaded', function() {
        const passwordField = document.getElementById('inputpass1');
        const confirmPasswordField = document.getElementById('inputpass2');
        const feedbackDiv = document.getElementById('passwordMatchFeedback');

        function validatePasswords() {
            if (passwordField.value === confirmPasswordField.value && confirmPasswordField.value !== '') {
                confirmPasswordField.classList.remove('is-invalid');
                confirmPasswordField.classList.add('is-valid');
                feedbackDiv.style.display = 'none';
            } else if (confirmPasswordField.value === '') {
                confirmPasswordField.classList.remove('is-invalid', 'is-valid');
                feedbackDiv.style.display = 'none';
            }
            else {
                confirmPasswordField.classList.add('is-invalid');
                confirmPasswordField.classList.remove('is-valid');
                feedbackDiv.style.display = 'block';
            }
        }

        passwordField.addEventListener('keyup', validatePasswords);
        confirmPasswordField.addEventListener('keyup', validatePasswords);
    });
</script>
<script>
    /**
     * Toast notification ko dikhane ka function
     * @param {string} message - Woh message jo body mein dikhega.
     * @param {string} type - 'success' ya 'error' jo header ka color set karta hai.
     */
    function showToast(message, type) { 
        const toastElement = document.getElementById('responseToast');
        const toastHeader = document.getElementById('toastHeader');
        
        // Header Color set karna
        if (type === 'success') {
            // Success (Green Color)
            toastHeader.className = 'toast-header text-white bg-primary'; 
            toastElement.className = 'toast text-bg-success';
        } else if (type === 'error') {
            // Error (Red Color)
            toastHeader.className = 'toast-header text-dark bg-danger-subtle'; 
        } 
        // ... baaki code
        
        // Message ko naye div mein daalna
        document.getElementById('toastMessageText').innerHTML = message;

        const toast = new bootstrap.Toast(toastElement); 
        toast.show();
    }

    // --- PHP LOGIC: Session se data fetch karna ---
    <?php
    // session_start() ko file ke bilkul shuru mein lagana zaroori hai!
    if (isset($_SESSION['toast_message']) && isset($_SESSION['toast_type'])) {
        $message = $_SESSION['toast_message'];
        $type = $_SESSION['toast_type'];
        
        // 💡 Session data ko turant unset karna takki yeh Toast dobara na dikhe
        unset($_SESSION['toast_message']);
        unset($_SESSION['toast_type']);
    ?>
        // Document load hone par JS function ko call karna
        document.addEventListener('DOMContentLoaded', function() {
            // PHP variables ko JS function mein pass karna
            // 'addslashes' aur 'htmlspecialchars' se quotes aur special characters ko handle kiya jata hai
            showToast('<?= addslashes(htmlspecialchars($message)) ?>', '<?= htmlspecialchars($type) ?>');
        });
    <?php
    }
    ?>
</script>
</html>
