<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prequalification App</title>
    <!-- Use Tailwind CSS CDN for simple styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center p-8 min-h-screen">
    <div class="container mx-auto max-w-4xl bg-white shadow-2xl rounded-3xl p-8 md:p-12 space-y-8">
        <!-- Back Button -->
        <div class="text-left">
            <a href="{{ url()->previous() }}" class="inline-block bg-gray-300 text-gray-700 font-semibold py-2 px-4 rounded-lg shadow-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 transition-colors">
                &larr; Go Back
            </a>
        </div>

        <!-- Header Section -->
        <header class="text-center">
            <h1 class="text-4xl md:text-5xl font-extrabold text-gray-800 tracking-tight mb-2">Pending Applications</h1>
            <p class="text-lg text-gray-500">A list of all applications awaiting review.</p>
        </header>

        <!-- Submitted Applications Section -->
        <section id="pending-applications-list" class="space-y-4">
            @if($applications->isEmpty())
                <p class="text-center text-gray-500">No pending applications at this time.</p>
            @else
                <div class="space-y-4">
                    @foreach($applications as $application)
                        <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm transition-all duration-300 hover:shadow-lg">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <h3 class="text-xl font-semibold text-gray-800">{{ $application->companyName }}</h3>
                                    <p class="text-sm text-gray-400">Submitted: {{ $application->created_at->format('Y-m-d H:i:s') }}</p>
                                </div>
                                <span class="text-sm font-bold uppercase py-1 px-3 rounded-full bg-yellow-200 text-yellow-800">Pending</span>
                            </div>
                            <p class="text-gray-600"><strong>Category:</strong> {{ $application->category }}</p>
                            <p class="text-gray-600">
                                <strong>Contact:</strong> {{ $application->contactPerson }}
                            </p>
                            <div class="mt-4">
                                <a href="{{ route('prequalification.show.detailed', $application->id) }}" class="inline-block bg-blue-500 text-white font-semibold py-2 px-4 rounded-lg shadow-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors">
                                    View Details
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</body>
</html>
