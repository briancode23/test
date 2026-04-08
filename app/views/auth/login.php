<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Parkify - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md">
        <div class="text-center mb-6">
            <i class="bi bi-box-arrow-in-right text-4xl text-blue-500 mb-4"></i>
            <h1 class="text-2xl font-bold text-gray-900">Login Parkify</h1>
            <?php if (!empty($error)): ?>
                <p class="text-red-500 mt-2"><?= $error ?></p>
            <?php endif; ?>
        </div>
        <form action="?url=auth/login" method="POST">
            <div class="mb-4">
                <input type="text" name="username" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Username" required>
            </div>
            <div class="mb-4">
                <input type="password" name="password" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Password" required>
            </div>
            <div class="mb-4 flex items-center">
                <input type="checkbox" name="remember" id="remember" class="mr-2">
                <label for="remember" class="text-gray-700">Ingat Saya</label>
            </div>
            <button type="submit" class="w-full bg-blue-500 text-white py-2 rounded-lg hover:bg-blue-600">Login</button>
        </form>
        <hr class="my-6">
        <div class="text-center">
            <a class="text-blue-500 hover:underline" href="?url=auth/forgotPassword">Lupa Password?</a>
        </div>
        <div class="text-center mt-2">
            <a class="text-blue-500 hover:underline" href="?url=auth/store">Buat satu akun!</a>
        </div>
    </div>
</body>
</html>

    <!-- Core plugin JavaScript-->
    <script src="<?= BASE_URL ?>assets/vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="<?= BASE_URL ?>assets/js/sb-admin-2.min.js"></script>

</body>

</html>