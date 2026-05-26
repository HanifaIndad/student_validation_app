<!DOCTYPE html>
<html class="dark" lang="en">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Unauthorized Access - Bisdak Vape Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: "Inter", sans-serif;
        }
    </style>
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen flex items-center justify-center">
    <div class="container text-center px-4">
        <h1 class="text-5xl font-bold mb-4">Unauthorized Access</h1>
        <p class="text-xl mb-8 text-gray-400">You do not have permission to access this page.</p>
        <a href="<?= base_url('/login') ?>" class="inline-block bg-purple-600 hover:bg-purple-700 text-white font-semibold px-6 py-3 rounded-lg transition duration-300">Go to Login</a>
    </div>
</body>
</html>