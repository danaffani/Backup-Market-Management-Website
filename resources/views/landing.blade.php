<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Market Management App</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('app.css') }}">
</head>
<body class="bg-no-repeat bg-cover min-h-screen flex flex-col" style="background-image: url('{{ asset('bg.png') }}');">
    <header class="bg-white shadow">
        <nav class="container mx-auto px-4 py-4 flex justify-between items-center">
            <div class="text-lg font-semibold">Market Management App</div>
            <ul class="flex space-x-4">
                <li><a href="{{ route('register') }}" class="text-white bg-blue-500 px-3 py-2 rounded hover:bg-blue-500 hover:text-white">Register</a></li>
                <li><a href="{{ route('login') }}" class="text-white bg-green-500 px-3 py-2 rounded hover:bg-green-500 hover:text-white">Login</a></li>
            </ul>
        </nav>
    </header>

    <main class="container mx-auto px-4 py-8 flex-grow flex items-center">  
        <div class="w-full flex flex-col md:flex-row justify-center items-center space-y-8 md:space-y-0 md:space-x-8">
            <div class="bg-white bg-opacity-90 rounded-lg p-8 shadow-lg w-full max-w-md">
                <h1 class="text-4xl font-bold mb-4 text-center">Super Admin Login</h1>
                <p class="text-2xl mb-8 text-center">Login For Super Admin</p>
                <div class="flex flex-col items-center space-y-4">
                    <a href="{{ route('register') }}" class="w-full bg-blue-500 text-white px-6 py-3 rounded text-center font-semibold hover:bg-blue-600">Register</a>
                    <a href="{{ route('login') }}" class="w-full bg-green-500 text-white px-6 py-3 rounded text-center font-semibold hover:bg-green-600">Login</a>
                </div>
            </div>

            <div class="bg-white bg-opacity-90 rounded-lg p-8 shadow-lg w-full max-w-md">
                <h1 class="text-4xl font-bold mb-4 text-center">Local Admin Login</h1>
                <p class="text-2xl mb-8 text-center">Login for local admin</p>
                <div class="flex flex-col items-center space-y-4">
                    <a href="{{ route('local_admin.register') }}" class="w-full bg-blue-500 text-white px-6 py-3 rounded text-center font-semibold hover:bg-blue-600">Register</a>
                    <a href="{{ route('local_admin.login') }}" class="w-full bg-green-500 text-white px-6 py-3 rounded text-center font-semibold hover:bg-green-600">Login</a>
                </div>
            </div>
        </div>
    </main>

    <footer class="mt-auto">
        <div class="container mx-auto px-4 py-4 text-center">
            &copy; {{ date('Y') }} Market Management App. All rights reserved.
        </div>
    </footer>
</body>
</html>