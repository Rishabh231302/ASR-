<?php session_start(); // Zaroori: Agar aap session use kar rahe hain ?>
<!DOCTYPE html>
<html>
<head>
    <style>
        /* ... Aapka existing style ... */
        #content { padding: 20px; border: 1px solid #ccc; }
        nav button { margin-right: 10px; }
        body { overflow: hidden; }
        #sidebar { height: 100vh; background: #c3def8ff; padding-top: 20px; }
        #sidebar .btn { width: 100%; text-align: left; margin-bottom: 10px; color: white; }
        #content { height: 100vh; overflow-y: auto; padding: 20px; }
        /* Toast Positioning for Global Use */
        .global-toast-container { 
            position: fixed; 
            top: 20px; 
            right: 20px; 
            z-index: 9999; 
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        
        <div class="col-2" id="sidebar">
            <button class="btn btn-secondary" onclick="loadPage('patient_pages/deshboard.php')">Profile</button>
            <button class="btn btn-secondary" onclick="loadPage('appointments/book.php')">Appointment Book</button>
            <button class="btn btn-secondary" onclick="loadPage('patient_pages/complains.php')">Send your issues</button>
        </div>

        <div class="col-10 bg-light" id="content">
            Loading...
        </div>

    </div>
</div>

<div class="global-toast-container">
    <div id="toastMessage" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body" id="toastBody"></div>
            <button type="button" class="btn btn-sm btn-light me-2 m-auto" data-bs-dismiss="toast" aria-label="Close">OK</button>
        </div>
    </div>
</div>

<script>
// === GLOBAL JAVASCRIPT FUNCTIONS (admin.php) ===

function loadPage(page){
    fetch(page)
    .then(response => response.text())
    .then(data => {
        document.getElementById("content").innerHTML = data;
        

    })
    .catch(error => {
        document.getElementById("content").innerHTML = "Error loading page!";
    });
}

function initBookAppointmentForm() {
    // Dhyan rahe: Yeh function loadPage se call nahi ho raha hai
    // Yeh DOMContentLoaded event use karega
    
    // Safety check: Agar form already attach hai toh hata dein
    $('#bookSubmitButton').off('click');
    
    // Button click event
    $('#bookSubmitButton').on('click', function(e){
        
        var form = $('#appointmentForm');
        
        // Form Validation Check
        if (!form[0].checkValidity()) {
            $('<input type="submit">').hide().appendTo(form).click().remove();
            return;
        }

        e.preventDefault();
        
        var formData = new FormData(form[0]); 
        formData.append('book_action', 'ajax'); 

        var submitButton = $(this);
        submitButton.prop('disabled', true).text('Booking...');

        $.ajax({
            type: 'POST',
            url: 'appointments/book.php', // Path admin.php ke root se
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json', 
            success: function(response){
                submitButton.prop('disabled', false).text('Book Appointment');

                if(response.status === 'success'){
                    form[0].reset(); 
                    showToast(response.message, 'success');
                } else {
                    showToast(response.message, 'error');
                }
            },
            error: function(){
                submitButton.prop('disabled', false).text('Book Appointment');
                showToast('An unexpected server error occurred.', 'error');
            }
        });
    });
}
$(document).ready(function(){
    // Jab bhi #content div change ho, uske baad initBookAppointmentForm ko check karein
    var observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.type === 'childList' || mutation.type === 'subtree') {
                if ($('#appointmentForm').length) {
                    initBookAppointmentForm();
                }
            }
        });
    });

    var config = { childList: true, subtree: true };
    observer.observe(document.getElementById('content'), config);
    
    // Initial Load ke liye
    if ($('#appointmentForm').length) {
        initBookAppointmentForm();
    }
});
function sendComplain1() {
    let complain = document.getElementById('complain').value.trim();
    if (complain === "") {
        alert("Please enter your complaint");
        return;
    }
    let formData = new FormData();
    formData.append('complain', complain);

    fetch('patient_pages/complains.php', { method: 'POST', body: formData })
    .then(response => response.text())
    .then(data => {
        alert("Complaint sent successfully!");
        document.getElementById('complain').value = ""; // reset textarea
    })
    .catch(error => console.error('Error:', error));
}


loadPage("patient_pages/deshboard.php");
</script>
</body>
</html>
<?php
session_start();
$email = $_SESSION['patient_email'] ?? null;
?>



