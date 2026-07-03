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
    <title>نظام إدارة النقابة المهنية</title>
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
    <div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12 2xl:p-12">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold">نظام إدارة النقابة المهنية</h1>
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل الخروج</button>
        </div>
        <div class="glassmorphism bg-slate-900 p-4 rounded-lg shadow-lg">
            <h2 class="text-2xl font-bold mb-4">مرحباً بكم</h2>
            <div class="flex flex-wrap justify-center mb-4">
                <div class="w-full md:w-1/2 xl:w-1/3 p-4">
                    <div class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg shadow-lg">
                        <h3 class="text-lg font-bold mb-2">إحصائيات</h3>
                        <div id="stats-grid" class="flex flex-wrap justify-center"></div>
                    </div>
                </div>
            </div>
            <div class="flex flex-wrap justify-center mb-4">
                <div class="w-full md:w-1/2 xl:w-1/3 p-4">
                    <div class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg shadow-lg">
                        <h3 class="text-lg font-bold mb-2">إدارة النقابيين</h3>
                        <a href="members.php" class="block py-2 px-4 hover:bg-indigo-700">إدارة النقابيين</a>
                    </div>
                </div>
                <div class="w-full md:w-1/2 xl:w-1/3 p-4">
                    <div class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg shadow-lg">
                        <h3 class="text-lg font-bold mb-2">إدارة المنظمات</h3>
                        <a href="organizations.php" class="block py-2 px-4 hover:bg-indigo-700">إدارة المنظمات</a>
                    </div>
                </div>
                <div class="w-full md:w-1/2 xl:w-1/3 p-4">
                    <div class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg shadow-lg">
                        <h3 class="text-lg font-bold mb-2">إدارة الفعاليات</h3>
                        <a href="events.php" class="block py-2 px-4 hover:bg-indigo-700">إدارة الفعاليات</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/axios@0.21.1/dist/axios.min.js"></script>
    <script>
        axios.get('api/stats.php')
            .then(response => {
                const statsGrid = document.getElementById('stats-grid');
                response.data.forEach(stat => {
                    const statCard = document.createElement('div');
                    statCard.classList.add('bg-indigo-500', 'hover:bg-indigo-700', 'text-white', 'font-bold', 'py-2', 'px-4', 'rounded-lg', 'shadow-lg');
                    statCard.innerHTML = `
                        <h3 class="text-lg font-bold mb-2">${stat.title}</h3>
                        <p class="text-lg">${stat.value}</p>
                    `;
                    statsGrid.appendChild(statCard);
                });
            })
            .catch(error => {
                console.error(error);
            });
    </script>
</body>
</html>


This code uses Tailwind CSS for styling and Axios for making API calls to fetch stats dynamically. The dashboard layout includes a welcome message, logout button, overview stats grid, and quick links to manage modules. The stats grid is populated dynamically via API calls.

Note: You need to replace `api/stats.php` with the actual URL of your API endpoint that returns the stats data. Also, make sure to create the necessary PHP files (e.g., `api/stats.php`, `login.php`, `logout.php`, `members.php`, `organizations.php`, `events.php`) to handle the authentication and API calls.