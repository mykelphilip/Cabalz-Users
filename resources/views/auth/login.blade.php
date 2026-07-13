<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Cabalz Finance</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">

<div class="min-h-screen flex">

    <!-- LEFT (Branding) -->
    <div class="hidden md:flex w-1/2 bg-gradient-to-br from-blue-600 to-blue-800 text-white items-center justify-center p-10">
        <div>
            <h1 class="text-6xl font-bold mb-4">Welcome Back 👋</h1>
            <p class="text-blue-100 text-2xl">
                Access your Cabalz dashboard and manage your money, you can either go <a href="/" cursor='pointer'><i>Home</i></a>. 
            </p>
        </div>
    </div>

    <!-- RIGHT (Form) -->
    <div class="w-full md:w-1/2 flex items-center justify-center p-6">
        <div class="w-full max-w-md bg-white p-8 rounded-xl shadow-lg">

<!-- Error Message Handler -->
@if(session('success'))
    <div class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition">
    {{ session('success') }}
</div>
@endif
@if ($errors->any())
    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
        <ul>
            @foreach ($errors->all() as $error)
                <li>• {{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

            <h2 class="text-3xl font-bold mb-6 text-gray-800">Login</h2>

            <form method="POST" action="/login">
               @csrf
                <div class="mb-4">
                    <label class="block mb-1 text-sm">Email</label>
                    <input type="email" name="email"
                        class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                </div>

                <div class="mb-6">
                    <label class="block mb-1 text-sm">Password</label>
                    <input type="password" name="password"
                        class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                </div>

                <button class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
                    Login
                </button>
            </form>

            <p class="mt-4 text-sm text-center">
                Don’t have an account?
                <a href="/register" class="text-blue-600 font-semibold">Register</a>
            </p>

        </div>
    </div>

</div>

</body>
</html>