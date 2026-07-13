<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cabalz Finance</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">

<!-- NAVBAR -->
<nav class="bg-white shadow-md">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <h1 class="text-5xl font-bold text-blue-600" font-size="900">Cabalz</h1>

        <div class="space-x-6">
            <a href="#" class="hover:text-blue-600">Home</a>
            <a href="#" class="hover:text-blue-600">About</a>
            <a href="#" class="hover:text-blue-600">Services</a>
            <a href="/login" class="text-blue-600 font-semibold">Login</a>
            <a href="/register" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                Get Started
            </a>
        </div>
    </div>
</nav>

<!-- HERO SECTION -->
<section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white">
    <div class="max-w-7xl mx-auto px-6 py-20 grid md:grid-cols-2 gap-10 items-center">

        <div>
            <h2 class="text-4xl md:text-5xl font-bold leading-tight mb-6">
                Smarter Finance for a Digital World
            </h2>

            <p class="text-lg mb-6 text-blue-100">
                Cabalz Finance helps you manage, grow, and secure your money with powerful tools and seamless experiences.
            </p>

            <div class="space-x-4">
                <a href="/register" class="bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold shadow hover:bg-gray-100">
                    Get Started
                </a>
                <a href="#" class="border border-white px-6 py-3 rounded-lg hover:bg-white hover:text-blue-600">
                    Learn More
                </a>
            </div>
        </div>

        <div>
            <img src="https://images.unsplash.com/photo-1605902711622-cfb43c4437d1"
                 class="rounded-xl shadow-lg"
                 alt="Finance Dashboard">
        </div>

    </div>
</section>

<!-- FEATURES -->
<section class="py-20">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h3 class="text-3xl font-bold mb-10">Why Choose Cabalz?</h3>

        <div class="grid md:grid-cols-3 gap-8">

            <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <h4 class="text-xl font-semibold mb-3 text-blue-600">Secure Transactions</h4>
                <p>Your funds are protected with industry-grade encryption.</p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <h4 class="text-xl font-semibold mb-3 text-blue-600">Smart Analytics</h4>
                <p>Track spending and investments with intelligent insights.</p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <h4 class="text-xl font-semibold mb-3 text-blue-600">Fast Payments</h4>
                <p>Send and receive money instantly anywhere.</p>
            </div>

        </div>
    </div>
</section>

<!-- CTA -->
<section class="bg-blue-600 text-white py-16 text-center">
    <h3 class="text-3xl font-bold mb-4">Ready to take control of your finances?</h3>
    <a href="/register" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100">
        Create Account
    </a>
</section>

<!-- FOOTER -->
<footer class="bg-white border-t mt-10">
    <div class="max-w-7xl mx-auto px-6 py-6 flex justify-between items-center">
        <p class="text-gray-500">© {{ date('Y') }} Cabalz Finance</p>

        <div class="space-x-4">
            <a href="#" class="text-gray-500 hover:text-blue-600">Privacy</a>
            <a href="#" class="text-gray-500 hover:text-blue-600">Terms</a>
        </div>
    </div>
</footer>

</body>
</html>