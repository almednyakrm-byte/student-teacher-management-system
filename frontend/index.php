<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة الطلاب والأساتذة</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body class="bg-slate-900 text-white">
    <div class="container mx-auto p-4">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold">نظام إدارة الطلاب والأساتذة</h1>
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
        </div>
        <div class="glassmorphism p-4 mb-4">
            <h2 class="text-2xl font-bold mb-2">مرحباً بكم</h2>
            <p>نظام إدارة الطلاب والأساتذة يتيح لك إدارة الحضور والملاحظات والدرجات بسهولة.</p>
        </div>
        <div class="glassmorphism p-4 mb-4">
            <h2 class="text-2xl font-bold mb-2">إحصائيات</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-slate-800 rounded p-4">
                    <h3 class="text-lg font-bold mb-2">طلاب</h3>
                    <p id="students-count"></p>
                </div>
                <div class="bg-slate-800 rounded p-4">
                    <h3 class="text-lg font-bold mb-2">أساتذة</h3>
                    <p id="teachers-count"></p>
                </div>
                <div class="bg-slate-800 rounded p-4">
                    <h3 class="text-lg font-bold mb-2">مقررات</h3>
                    <p id="modules-count"></p>
                </div>
            </div>
        </div>
        <div class="glassmorphism p-4 mb-4">
            <h2 class="text-2xl font-bold mb-2">روابط سريعة</h2>
            <ul class="list-none mb-0">
                <li class="mb-2"><a href="students.php" class="text-white hover:text-indigo-500">طلاب</a></li>
                <li class="mb-2"><a href="teachers.php" class="text-white hover:text-indigo-500">أساتذة</a></li>
                <li class="mb-2"><a href="modules.php" class="text-white hover:text-indigo-500">مقررات</a></li>
            </ul>
        </div>
    </div>

    <script>
        // Fetch stats dynamically via API calls
        fetch('api/stats.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('students-count').textContent = data.students_count;
                document.getElementById('teachers-count').textContent = data.teachers_count;
                document.getElementById('modules-count').textContent = data.modules_count;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code uses Tailwind CSS for styling and includes a session check to redirect to the login page if the user is not authenticated. The dashboard layout includes a welcome message, logout button, overview stats grid, and quick links to manage modules. The stats are fetched dynamically via API calls from the backend files.

Note: You need to replace `api/stats.php` with the actual API endpoint that returns the stats data. Also, make sure to update the backend files to handle the API requests and return the stats data in JSON format.