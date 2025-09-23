<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 p-8 min-h-screen">
    <div class="container mx-auto max-w-7xl">
        <header class="text-center mb-10">
            <h1 class="text-4xl md:text-5xl font-extrabold text-gray-800 tracking-tight">Admin Prequalification Portal</h1>
            <p class="mt-2 text-lg text-gray-500">Review and manage supplier prequalification applications with confidence and ease.</p>
        </header>

        <!-- Status Overviews Section -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            <!-- Pending Applications Card -->
            <div class="bg-white p-6 rounded-2xl shadow-xl text-center">
                <i class="fas fa-hourglass-half text-5xl text-blue-500 mb-4"></i>
                <h3 class="text-xl font-bold text-gray-800">Pending Applications</h3>
                <p class="mt-2 text-3xl font-extrabold text-blue-500">{{ $applications->count() }}</p>
            </div>
            
            <!-- Approved Suppliers Card -->
            <div class="bg-white p-6 rounded-2xl shadow-xl text-center">
                <i class="fas fa-check-circle text-5xl text-green-500 mb-4"></i>
                <h3 class="text-xl font-bold text-gray-800">Approved Suppliers</h3>
                <p class="mt-2 text-3xl font-extrabold text-green-500">0</p>
            </div>

            <!-- Rejected Applications Card -->
            <div class="bg-white p-6 rounded-2xl shadow-xl text-center">
                <i class="fas fa-times-circle text-5xl text-red-500 mb-4"></i>
                <h3 class="text-xl font-bold text-gray-800">Rejected Applications</h3>
                <p class="mt-2 text-3xl font-extrabold text-red-500">0</p>
            </div>
        </div>

        <!-- Pending Applications List -->
        <div class="bg-white p-8 rounded-2xl shadow-xl">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Pending Applications</h2>
            @if($applications->isEmpty())
                <div class="text-center text-gray-500 py-10">
                    <p class="text-lg">No new pending applications at this time.</p>
                    <p class="mt-1 text-sm">Check back later or refresh the page.</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($applications as $application)
                        <div class="flex items-center justify-between bg-gray-50 p-6 rounded-xl border border-gray-200 transition-all duration-300 hover:shadow-lg">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800">
                                    <a href="{{ route('prequalification.details', ['id' => $application->id]) }}" class="text-blue-600 hover:underline">
                                        {{ $application->companyName }}
                                    </a>
                                </h3>
                                <p class="text-sm text-gray-500 mt-1">Submitted on: {{ $application->created_at->format('F d, Y') }}</p>
                            </div>
                            <span class="text-sm font-bold uppercase py-1 px-3 rounded-full bg-yellow-100 text-yellow-600">
                                {{ $application->status }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</body>
</html>
