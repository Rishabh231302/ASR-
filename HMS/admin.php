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
            <button class="btn btn-secondary" onclick="loadPage('pages/deshboard_admin.php')">Deshboard</button>
            <button class="btn btn-secondary" onclick="loadPage('pages/complain.php')">Complains</button>
            <button class="btn btn-secondary" onclick="loadPage('pages/pending_doctors.php')">Pending Doctors</button>
            <button class="btn btn-secondary" onclick="loadPage('appointments/index.php')">Appointments</button>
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
        
        // Appointments page load hone par print functionality ko initialize karein
        if (page === 'appointments/index.php' && window.initAppointmentScripts) {
            window.initAppointmentScripts();
        }
    })
    .catch(error => {
        document.getElementById("content").innerHTML = "Error loading page!";
    });
}

// 1. Global Toast Function
function showToast(message, type = 'success') { 
    const toastElement = document.getElementById('toastMessage');
    const toastBody = document.getElementById('toastBody');
    
    if (!toastElement || !toastBody) return; 

    // Color set karna
    if (type === 'success') {
        toastElement.className = 'toast text-bg-success align-items-center border-0'; 
    } else if (type === 'error') {
        toastElement.className = 'toast text-bg-danger align-items-center border-0'; 
    } else {
        toastElement.className = 'toast text-bg-info align-items-center border-0';
    } 
    
    toastBody.innerText = message;
    
    const toast = new bootstrap.Toast(toastElement, { delay: 4000 }); 
    toast.show();
} 

// 2. Doctor/Complain Functions (Aapke existing functions)
function updateDoctor(action, email, rowId) {
    let formData = new FormData();
    formData.append('action', action);
    formData.append('email', email);

    fetch('pages/pending_doctors.php', { method: 'POST', body: formData })
    .then(response => response.text())
    .then(data => {
        if (data.includes("success")) {
            let row = document.getElementById(rowId);
            if(row) row.remove(); 
            showToast(`Doctor ${action}ed successfully!`, 'success');
        } else {
            showToast(`Error: ${data}`, 'error');
        }
    });
}
function updateResolve(resolve, email, rowId) {
    let formData = new FormData();
    formData.append('resolve', resolve);
    formData.append('email', email);

    fetch('pages/complain.php', { method: 'POST', body: formData })
    .then(response => response.text())
    .then(data => {
        if (data.includes("success")) {
            let row = document.getElementById(rowId);
            if(row) row.remove(); 
            showToast("Complain resolved successfully!", 'success');
        } else {
            showToast(`Error: ${data}`, 'error');
        }
    });
}

// 3. NEW: Appointment Cancel Function (AJAX)
function cancelAppointment(appointmentId, buttonElement) {
    if (!confirm('Are you sure you want to cancel this appointment?')) return;

    let formData = new FormData();
    formData.append('id', appointmentId);
    formData.append('action', 'cancel'); 

    fetch('appointments/appointment_actions.php', { method: 'POST', body: formData })
    .then(response => response.json()) 
    .then(data => {
        if (data.status === 'success') {
            let row = buttonElement.closest('tr');
            if (row) {
                row.cells[4].innerText = 'cancelled'; // Status update
                row.cells[5].innerHTML = '---';      // Button remove
            }
            showToast(data.message, 'error');
        } else {
            showToast(`Error: ${data.message}`, 'error');
        }
    });
}

// 4. NEW: Delete All Appointments Function (AJAX)
function deleteTodayAppointments() {
    if (!confirm('Are you sure you want to delete ALL appointments?')) return;

    let formData = new FormData();
    formData.append('action', 'delete_all');

    fetch('appointments/appointment_actions.php', { method: 'POST', body: formData })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            let tableBody = document.querySelector('.table tbody');
            if (tableBody) {
                 tableBody.innerHTML = '<tr><td colspan="6" class="text-center">No appointments found.</td></tr>';
            }
            showToast(data.message, 'error');
        } else {
            showToast(`Error: ${data.message}`, 'error');
        }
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
// DOMContentLoaded ke baad event listener lagao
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
// admin.php ke <script> block mein

$(document).on('click', '.print-btn', function() {
    
    // Yahan hum .print-btn ko direct target kar rahe hain
    var id = $(this).data('id');
    
    if (!id) {
        showToast('Appointment ID not found for printing!', 'error');
        return;
    }

    var printButton = $(this);
    printButton.prop('disabled', true).html(' Printing...'); 

    $.ajax({
        // Path admin.php ke root se
        url: 'appointments/print_appointment.php', 
        method: 'GET',
        data: { id: id },
        success: function(response) {
            printButton.prop('disabled', false).html(' Print <i class="fas fa-print"></i> '); 
            
            var printWindow = window.open('', '', 'height=600,width=800');
            printWindow.document.write(response);
            printWindow.document.close();
            printWindow.focus();
            printWindow.print();
        },
        error: function(xhr, status, error) {
             printButton.prop('disabled', false).html(' Print <i class="fas fa-print"></i> '); 
             if (window.parent && window.parent.showToast) {
                 window.parent.showToast('Print Error: ' + xhr.status + ' ' + error, 'error');
             }
        }
    });
});

loadPage("pages/deshboard_admin.php");
</script>
</body>
</html>