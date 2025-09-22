<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RFQ System</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="bg-gray-100 flex">

    <div class="w-64 h-screen bg-white shadow-lg p-6 flex flex-col justify-between">
        <div>
            <div class="flex items-center mb-8">
                <div class="w-8 h-8 mr-2">
                    <img src="https://via.placeholder.com/32" alt="Logo">
                </div>
                <h2 class="text-xl font-bold text-gray-800">RFQ System</h2>
            </div>
            <nav class="space-y-4">
                <a href="#" class="flex items-center text-gray-600 hover:text-blue-600">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292m0 0a4 4 0 100 5.292m0-5.292a4 4 0 110 5.292"></path></svg>
                    Users
                </a>
                <a href="#" class="flex items-center text-gray-600 hover:text-blue-600">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h1a3 3 0 003-3V4m-7 4h18a2 2 0 012 2v6a2 2 0 01-2 2H3a2 2 0 01-2-2v-6a2 2 0 012-2z"></path></svg>
                    Items
                </a>
                <a href="#" class="flex items-center text-gray-600 hover:text-blue-600">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6.2M9 19a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2h2a2 2 0 012 2v13M15 19v-6.2M15 19a2 2 0 01-2 2h-2a2 2 0 01-2-2V6a2 2 0 012-2h2a2 2 0 012 2v13"></path></svg>
                    Reports
                </a>
                <div class="py-2 border-b-2 border-gray-200">
                    <a href="#" class="flex items-center text-gray-600 hover:text-blue-600">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2v-4m0 4v4m0 0a4 4 0 100 8m0-8a4 4 0 110 8m0 8a4 4 0 100 8m0-8a4 4 0 110 8"></path></svg>
                        Prequalification
                    </a>
                    <a href="{{ url('/prequalification-applications') }}" class="flex items-center text-blue-600 font-semibold pl-8 py-1">
                        Applications
                    </a>
                </div>
                <a href="#" class="flex items-center text-gray-600 hover:text-blue-600">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2v-4m0 4v4m0 0a4 4 0 100 8m0-8a4 4 0 110 8m0 8a4 4 0 100 8m0-8a4 4 0 110 8"></path></svg>
                    Dashboard
                </a>
            </nav>
        </div>
        <p class="text-sm text-gray-400">© 2025 RFQ System</p>
    </div>

    <main class="flex-grow p-8">
        @yield('content')
    </main>

</body>
</html>