<?php
session_start();
session_destroy();
session_unset();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Session Cleared</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-lg text-center">
        <h1 class="text-2xl font-bold text-green-600 mb-4">✅ Session Cleared!</h1>
        <p class="text-gray-600 mb-6">Your session has been reset. You can now login again.</p>
        <a href="login.php" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 inline-block">
            Go to Login Page
        </a>
    </div>
</body>
</html>