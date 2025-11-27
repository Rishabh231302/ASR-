<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbName = "HMS";
$conn = new mysqli ($servername,$username,$password,$dbName);
if(isset($_POST["submit"])){
  if(isset($_POST["login"])){
    if($_POST["login"]=="admin"){
      // header("LOCATION: admin.php");
      $email = $_POST["email"];
      $password = $_POST["password"];

      // Prepared statement for security (SQL Injection protection)
      $stmt = $conn->prepare("SELECT * FROM admit WHERE email = ? AND password = ?");
      $stmt->bind_param("ss", $email, $password);
      $stmt->execute();
      $result = $stmt->get_result();

      // Check if any row matched
      if($result->num_rows == 1){
          header("Location: admin.php");
          exit;
      } else {
          // echo "<script>alert('Invalid email or password');</script>";
          $_SESSION['toast_message'] = 'Invalid email or password';
          $_SESSION['toast_type'] = 'error';
      }
    }
    if($_POST["login"]=="receptionist"){
      // header("LOCATION: admin.php");
      $email = $_POST["email"];
      $password = $_POST["password"];

      // Prepared statement for security (SQL Injection protection)
      $stmt = $conn->prepare("SELECT * FROM receptionist WHERE email = ? AND password = ?");
      $stmt->bind_param("ss", $email, $password);
      $stmt->execute();
      $result = $stmt->get_result();

      // Check if any row matched
      if($result->num_rows == 1){
          header("Location: receptionist.php");
          exit;
      } else {
          // echo "<script>alert('Invalid email or password');</script>";
          $_SESSION['toast_message'] = 'Invalid email or password';
          $_SESSION['toast_type'] = 'error';
      }
    }
    if($_POST["login"]=="doctor"){
      $email = trim($_POST['email'] ?? '');
      $password = $_POST['password'] ?? '';

      $sql = "SELECT password, approve FROM doctor WHERE email = ?";
      if ($stmt = $conn->prepare($sql)) {
          $stmt->bind_param("s", $email);
          $stmt->execute();
          $stmt->store_result();

          if ($stmt->num_rows == 1) {
              $stmt->bind_result($db_password, $approved);
              $stmt->fetch();

              if ($password === $db_password) { // plain text comparison (unsafe, but as per current DB)
                  if ($approved == 1) {
                      $_SESSION['doctor_email'] = $email;
                      header("Location: doctor.php");
                      exit;
                  } else {
                      echo "<script>alert('Your account is pending approval by admin.');</script>";
                  }
              } else {
                  echo "<script>alert('Incorrect password.');</script>";
              }
          } else {
              echo "<script>alert('Email not found.');</script>";
          }
          $stmt->close();
      }
    }
    if($_POST["login"]=="patient"){
      $email = $_POST["email"];
      $password = $_POST["password"];

      // Prepared statement for security (SQL Injection protection)
      $stmt = $conn->prepare("SELECT * FROM patient WHERE email = ? AND password = ?");
      $stmt->bind_param("ss", $email, $password);
      $stmt->execute();
      $result = $stmt->get_result();

      // Check if any row matched
      if($result->num_rows == 1){
        $_SESSION['patient_email'] = $email;
        header("Location: patient.php");
        exit;

          // header("Location: patient.php?email=". urlencode($email));
          // exit;
      } else {
          // echo "<script>alert('Invalid email or password');</script>";
          $_SESSION['toast_message'] = 'Invalid email or password';
          $_SESSION['toast_type'] = 'error';
      }
    }
    
  }
}

?>
<style>
  #form{
    margin-top:30px;
    margin-left:150px;
    margin-right:150px;
    padding : 18px;
  }
  .heading-3d {
      font-size: 2.0rem;
      font-weight: 800;
      text-align: center;
      margin: 30px 0;
      background: linear-gradient(45deg, #0c75e6ff, #00a1c5ff, #88d2fdff);
      -webkit-background-clip: text;
      color: transparent;
      letter-spacing: 2px;
      position: relative;
      animation: glow 3s linear infinite;
      transition: transform 0.4s ease;
  }
</style>
      
<!DOCTYPE html>
<html lang="en">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

          <script src=
"https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js">
    </script>

      <title>Animated login form - Bedimcode</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>  
   </head>
   <body  >
    <h1 class="heading-3d" ><center>Login</center></h1>
      <div class="login border border-light shadow" id="form" data-aos="fade-up">
        <form action="login.php" method="post">
          <div>
              <label for="select">select you indentiy</label>
              <select class="form-select" id="select" aria-label="Default select example" name="login">
                <option selected>Open this select menu</option>
                <option value="admin">Admin</option>
                <option value="doctor" >Doctor</option>
                <option value="receptionist">Receptionist</option>
                <option value="patient" >Patient</option>
              </select>
          </div>
          <div class="form-group">
            <label for="exampleInputEmail1">Email address</label>
            <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="email">
          </div>
          <div class="form-group">
            <label for="exampleInputPassword1">Password</label>
            <input type="password" class="form-control" id="exampleInputPassword1" name="password">
          </div>
          <div class="form-group d-flex justify-content-end">
            <a href="">forget password</a>
          </div>
          <div class="form-group">
            <button type="submit" class="btn btn-primary form-control" name="submit" >Submit</button>
          </div>
          
        </form>
      </div>
    <div class="toast-container position-fixed top-50 start-50 translate-middle" style="z-index: 1050;">
        <div class="toast text-bg-danger" role="alert" aria-live="assertive" aria-atomic="true" id="responseToast" data-bs-delay="4000" style="max-width: 450px;">
            
            <div class="toast-header bg-primary-subtle" id="toastHeader">
                <strong class="me-auto">Notification</strong> 
            </div>
            
            <div class="toast-body bg-success-subtle" id="toastBody">
                
                <div id="toastMessageText" class="text-success"></div>
                
                <div class="mt-2 pt-2 d-flex justify-content-end">
                    <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="toast" aria-label="Close">OK</button>
                </div>
                
            </div>
            
        </div>
    </div>
    
    
   </body>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" />

<script>
  AOS.init();
</script>
   <script>
    /**
     * Toast notification ko dikhane ka function
     * @param {string} message - Woh message jo body mein dikhega.
     * @param {string} type - 'success' ya 'error' jo header ka color set karta hai.
     */
    // function sendemail() {
    //     let email = document.getElementById('exampleInputEmail1').value;

    //     let formData = new FormData();
    //     formData.append('email', email);
    //     fetch('patient_pages/deshboard.php', { method: 'POST', body: formData })
    //     .then(response => response.text())  // RESPONSE KO TEXT MEIN BADLO
    //     .then(data => {
    //         console.log("Server response:", data);
    //         alert("Server says: " + data);  // YAHA EMAIL SHOW HOGA
    //     })
    //     .catch(error => console.error('Error:', error));
    // }
    function showToast(message, type) { 
      const toastElement = document.getElementById('responseToast');
      const toastHeader = document.getElementById('toastHeader');
      const toastMessageText = document.getElementById('toastMessageText');
        toastMessageText.textContent = message;

        toastElement.className = 'toast';
        toastHeader.className = 'toast-header';

        if (type === 'success') {
            toastElement.classList.add('text-bg-success');
            toastHeader.classList.add('bg-success', 'text-white');

        } else if (type === 'error') {
            toastElement.classList.add('text-bg-danger');
            toastHeader.classList.add('bg-danger', 'text-white');
            toastMessageText.classList.add('text-danger', 'fw-bold');

        } else if (type === 'warning') {
            toastElement.classList.add('text-bg-warning');
            toastHeader.classList.add('bg-warning', 'text-dark');

        } else if (type === 'info') {
            toastElement.classList.add('text-bg-info');
            toastHeader.classList.add('bg-info', 'text-dark');
        }

        document.getElementById('toastMessageText').innerHTML = message;

        const toast = new bootstrap.Toast(toastElement); 
        toast.show();
    }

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
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</html>
