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
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 9999px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            line-height: 1rem;
        }
        .status-pending {
            background-color: #fbd38d; /* yellow-300 */
            color: #8b5421; /* yellow-800 */
        }
        .status-approved {
            background-color: #a7f3d0; /* green-300 */
            color: #166534; /* green-800 */
        }
        .status-rejected {
            background-color: #fecaca; /* red-300 */
            color: #991b1b; /* red-800 */
        }
    </style>
</head>
<body class="bg-gray-100 p-8 min-h-screen">
    <div class="container mx-auto max-w-7xl">
        <header class="text-center mb-10">
            <h1 class="text-4xl md:text-5xl font-extrabold text-gray-800 tracking-tight">Admin Prequalification Portal</h1>
            <p class="mt-2 text-lg text-gray-500">Review and manage supplier prequalification applications with confidence and ease.</p>
        </header>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        <!-- Status Overviews Section -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            <!-- Pending Applications Card -->
            <div class="bg-white p-6 rounded-2xl shadow-xl text-center">
                <i class="fas fa-hourglass-half text-5xl text-blue-500 mb-4"></i>
                <h3 class="text-xl font-bold text-gray-800">Pending Applications</h3>
                <p class="mt-2 text-3xl font-extrabold text-blue-500">{{ $pendingCount }}</p>
            </div>
            
            <!-- Approved Suppliers Card -->
            <div class="bg-white p-6 rounded-2xl shadow-xl text-center">
                <i class="fas fa-check-circle text-5xl text-green-500 mb-4"></i>
                <h3 class="text-xl font-bold text-gray-800">Approved Suppliers</h3>
                <p class="mt-2 text-3xl font-extrabold text-green-500">{{ $approvedCount }}</p>
            </div>

            <!-- Rejected Applications Card -->
            <div class="bg-white p-6 rounded-2xl shadow-xl text-center">
                <i class="fas fa-times-circle text-5xl text-red-500 mb-4"></i>
                <h3 class="text-xl font-bold text-gray-800">Rejected Applications</h3>
                <p class="mt-2 text-3xl font-extrabold text-red-500">{{ $rejectedCount }}</p>
            </div>
        </div>

        <!-- Applications List -->
        <div class="bg-white p-8 rounded-2xl shadow-xl">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">All Applications</h2>
            @if($applications->isEmpty())
                <div class="text-center text-gray-500 py-10">
                    <p class="text-lg">No new applications at this time.</p>
                    <p class="mt-1 text-sm">Check back later or refresh the page.</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($applications as $application)
                        <div class="flex items-center justify-between bg-gray-50 p-6 rounded-xl border border-gray-200 transition-all duration-300 hover:shadow-lg">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800">
                                    {{-- THIS LINE IS ALREADY CORRECT --}}
                                    <a href="{{ route('prequalification.details', ['id' => $application->id]) }}" class="text-blue-600 hover:underline">
                                        {{ $application->companyName }}
                                    </a>
                                </h3>
                                <p class="text-sm text-gray-500 mt-1">Submitted on: {{ $application->created_at->format('F d, Y') }}</p>
                            </div>
                            <span class="status-badge status-{{ strtolower($application->status) }}">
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
