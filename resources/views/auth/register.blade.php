<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Cabalz Finance</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">

<div class="min-h-screen flex">

    <!-- LEFT -->
    <div class="hidden md:flex w-1/2 bg-gradient-to-br from-blue-700 to-blue-900 text-white items-center justify-center p-10">
        <div>
            <h1 class="text-6xl font-bold mb-4">Join Cabalz 🚀</h1>
            <p class="text-blue-100 text-2xl">
                Create your account and start managing your finances with confidence.
            </p>
        </div>
    </div>

    <!-- RIGHT -->
    <div class="w-full md:w-1/2 flex items-center justify-center p-6">
        <div class="w-full max-w-md bg-white p-8 rounded-xl shadow-lg">

            <h2 class="text-3xl font-bold mb-6 text-gray-800">Create Account</h2>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Full Name -->
                <div class="mb-4">
                    <label class="block mb-1 text-sm">Full Name</label>
                    <input type="text" name="name"
                        value="{{ old('name') }}"
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror"
                        required>
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div class="mb-4">
                    <label class="block mb-1 text-sm">Email</label>
                    <input type="email" name="email"
                        value="{{ old('email') }}"
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 @error('email') border-red-500 @enderror"
                        required>
                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <label class="block mb-1 text-sm">Password</label>
                    <input type="password" name="password"
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 @error('password') border-red-500 @enderror"
                        required>
                    @error('password')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="mb-6">
                    <label class="block mb-1 text-sm">Confirm Password</label>
                    <input type="password" name="password_confirmation"
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500"
                        required>
                </div>

                <button class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
                    Register
                </button>
            </form>

            <p class="mt-4 text-sm text-center">
                Already have an account?
                <a href="{{ route('login') }}" class="text-blue-600 font-semibold">Login</a>
            </p>

        </div>
    </div>

</div>

</body>
</html>