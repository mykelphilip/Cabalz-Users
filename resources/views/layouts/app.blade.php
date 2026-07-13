<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cabalz Authentication</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 text-gray-800">

    <!-- NAVBAR -->
    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
            
            <!-- Logo -->
            <div class="text-3xl font-semibold text-blue-600">
                Cabalz Fi
            </div>

            <!-- Links -->
            <div class="space-x-6 text-sm font-medium">
                <a href="/" class="hover:text-blue-600 transition">Home</a>
                <a href="/login" class="hover:text-blue-600 transition">Login</a>
                <a href="/register" class="hover:text-blue-600 transition">Register</a>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="min-h-screen flex items-center justify-center px-4">
        <div class="w-full max-w-3xl bg-white rounded-2xl shadow-lg p-8">

            <!-- Page Content -->
            @yield('content')

        </div>
    </main>

</body>
</html>