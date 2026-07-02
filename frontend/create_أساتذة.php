**create_أساتذة.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../config/db.php';

// Check if form has been submitted
if (isset($_POST['submit'])) {
    // Validate form data
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    // Check for empty fields
    if (empty($name) || empty($email) || empty($phone) || empty($address)) {
        $error = 'Please fill in all fields.';
    } else {
        // Insert data into database
        $sql = "INSERT INTO أساتذة (name, email, phone, address) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $name, $email, $phone, $address);
        $stmt->execute();

        // Redirect back to list page
        header('Location: list_أساتذة.php');
        exit;
    }
}

// Include header and navigation
require_once '../includes/header.php';
?>

<div class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8">
    <h1 class="text-3xl font-bold text-slate-900 mb-4">Create New أساتذة</h1>

    <form action="" method="post" class="space-y-6">
        <div>
            <label for="name" class="block text-sm font-medium text-slate-900">Name</label>
            <input type="text" id="name" name="name" class="block w-full px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 border border-slate-300 rounded-md focus:outline-none focus:border-indigo-500" placeholder="Enter name">
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-slate-900">Email</label>
            <input type="email" id="email" name="email" class="block w-full px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 border border-slate-300 rounded-md focus:outline-none focus:border-indigo-500" placeholder="Enter email">
        </div>

        <div>
            <label for="phone" class="block text-sm font-medium text-slate-900">Phone</label>
            <input type="tel" id="phone" name="phone" class="block w-full px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 border border-slate-300 rounded-md focus:outline-none focus:border-indigo-500" placeholder="Enter phone">
        </div>

        <div>
            <label for="address" class="block text-sm font-medium text-slate-900">Address</label>
            <textarea id="address" name="address" class="block w-full px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 border border-slate-300 rounded-md focus:outline-none focus:border-indigo-500" placeholder="Enter address"></textarea>
        </div>

        <button type="submit" name="submit" class="inline-flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-500 hover:bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Create</button>
    </form>
</div>

<?php
// Include footer
require_once '../includes/footer.php';
?>


**create_أساتذة.js**
javascript
$(document).ready(function() {
    // Submit form using AJAX
    $('form').submit(function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        $.ajax({
            type: 'POST',
            url: '../backend/أساتذة.php',
            data: formData,
            success: function(response) {
                if (response === 'success') {
                    window.location.href = 'list_أساتذة.php';
                } else {
                    alert('Error creating new أساتذة.');
                }
            }
        });
    });
});


**Note:** Make sure to replace `../backend/أساتذة.php` with the actual URL of your backend script that handles the form submission. Also, update the `list_أساتذة.php` URL to match the actual URL of your list page.