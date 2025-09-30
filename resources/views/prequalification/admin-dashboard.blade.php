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
        body { 
            font-family: 'Inter', sans-serif; 
        }
        .carousel-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            opacity: 0;
            transition: opacity 1.5s ease-in-out;
        }
        .carousel-bg.active {
            opacity: 1;
        }
        .scrollable-content {
            background-color: rgba(255, 255, 255, 0.9);
            position: relative;
            z-index: 1;
            overflow-y: auto; 
            max-height: 95vh;
            padding: 2rem;
            border-radius: 1.5rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 9999px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            line-height: 1rem;
        }
        .status-pending-review { /* Changed to match controller output */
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
        /* Style for active cards */
        .card-active {
            border: 3px solid;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            transform: scale(1.02);
        }
    </style>
</head>
<body class="p-8 min-h-screen flex items-center justify-center">
    
    <div id="carousel-bg-container">
        <div class="carousel-bg active" style="background-image: url('{{ asset('images/download.jpg') }}');"></div>
        <div class="carousel-bg" style="background-image: url('{{ asset('images/hospital-empty-operation-room-with-surgery-bed-surgery-light-generative-ai_587448-2106.jpg') }}');"></div>
        <div class="carousel-bg" style="background-image: url('{{ asset('images/images.jpg') }}');"></div>
        <div class="carousel-bg" style="background-image: url('{{ asset('images/medicine-doctor-with-stethoscope-in-hand-on-hospital-background-medical-technology-healthcare-and-medical-concept-photo.jpg') }}');"></div>
    </div>

    <div class="scrollable-content w-full max-w-7xl">
        <header class="text-center mb-10">
            <h1 class="text-4xl md:text-5xl font-extrabold text-gray-800 tracking-tight">Admin Prequalification Portal</h1>
            <p class="mt-2 text-lg text-gray-500">Review and manage supplier prequalification applications with confidence and ease.</p>
        </header>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif
        
        {{-- Total Counts and Filter Links Section --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
            
            {{-- ALL Applications Card (Added for filter reset) --}}
            <a href="{{ route('admin.dashboard') }}" 
               class="bg-white p-6 rounded-2xl shadow-xl text-center cursor-pointer transition duration-300 hover:shadow-2xl 
               @if(!$currentFilter) card-active border-gray-500 @else hover:scale-[1.02] @endif">
                <i class="fas fa-list text-5xl text-gray-500 mb-4"></i>
                <h3 class="text-xl font-bold text-gray-800">All Applications</h3>
                <p class="mt-2 text-3xl font-extrabold text-gray-500">{{ $pendingCount + $approvedCount + $rejectedCount }}</p>
            </a>

            {{-- PENDING Applications Card --}}
            <a href="{{ route('admin.dashboard', ['status' => 'Pending Review']) }}" 
               class="bg-white p-6 rounded-2xl shadow-xl text-center cursor-pointer transition duration-300 hover:shadow-2xl 
               @if($currentFilter === 'Pending Review') card-active border-blue-500 bg-blue-50 @else hover:scale-[1.02] @endif">
                <i class="fas fa-hourglass-half text-5xl text-blue-500 mb-4"></i>
                <h3 class="text-xl font-bold text-gray-800">Pending Applications</h3>
                <p class="mt-2 text-3xl font-extrabold text-blue-500">{{ $pendingCount }}</p>
            </a>
            
            {{-- APPROVED Suppliers Card --}}
            <a href="{{ route('admin.dashboard', ['status' => 'Approved']) }}" 
               class="bg-white p-6 rounded-2xl shadow-xl text-center cursor-pointer transition duration-300 hover:shadow-2xl 
               @if($currentFilter === 'Approved') card-active border-green-500 bg-green-50 @else hover:scale-[1.02] @endif">
                <i class="fas fa-check-circle text-5xl text-green-500 mb-4"></i>
                <h3 class="text-xl font-bold text-gray-800">Approved Suppliers</h3>
                <p class="mt-2 text-3xl font-extrabold text-green-500">{{ $approvedCount }}</p>
            </a>
            
            {{-- REJECTED Applications Card --}}
            <a href="{{ route('admin.dashboard', ['status' => 'Rejected']) }}" 
               class="bg-white p-6 rounded-2xl shadow-xl text-center cursor-pointer transition duration-300 hover:shadow-2xl 
               @if($currentFilter === 'Rejected') card-active border-red-500 bg-red-50 @else hover:scale-[1.02] @endif">
                <i class="fas fa-times-circle text-5xl text-red-500 mb-4"></i>
                <h3 class="text-xl font-bold text-gray-800">Rejected Applications</h3>
                <p class="mt-2 text-3xl font-extrabold text-red-500">{{ $rejectedCount }}</p>
            </a>
        </div>

        <div class="bg-white p-8 rounded-2xl shadow-xl">
            {{-- Dynamic Header --}}
            <h2 class="text-2xl font-bold text-gray-800 mb-6">
                @if($currentFilter)
                    {{ ucwords(str_replace(' Review', '', $currentFilter)) }} Applications
                @else
                    All Applications
                @endif
            </h2>
            
            @if($applications->isEmpty())
                <div class="text-center text-gray-500 py-10">
                    <p class="text-lg">No {{ strtolower($currentFilter) ?: 'new' }} applications found.</p>
                    <p class="mt-1 text-sm">Check back later or adjust the filter.</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($applications as $application)
                        <div class="flex items-center justify-between bg-gray-50 p-6 rounded-xl border border-gray-200 transition-all duration-300 hover:shadow-lg">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800">{{ $application->companyName }}</h3>
                                <p class="text-sm text-gray-500 mt-1">Submitted on: {{ $application->created_at->format('F d, Y') }}</p>
                            </div>
                            <div class="flex items-center space-x-4">
                                {{-- Status Badge (Ensure class uses hyphens for status names) --}}
                                <span class="status-badge status-{{ strtolower(str_replace(' ', '-', $application->status)) }}">
                                    {{ $application->status }}
                                </span>
                                <a href="{{ route('prequalification.details', ['id' => $application->id]) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200">
                                    View Details
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                {{-- Pagination links, preserving the status filter --}}
                <div class="mt-8 flex justify-center">
                    {{ $applications->appends(['status' => $currentFilter])->links() }}
                </div>
            @endif
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const backgrounds = document.querySelectorAll('.carousel-bg');
            let currentIndex = 0;
            function changeBackground() {
                backgrounds[currentIndex].classList.remove('active');
                currentIndex = (currentIndex + 1) % backgrounds.length;
                backgrounds[currentIndex].classList.add('active');
            }
            setInterval(changeBackground, 5000); // Change image every 5 seconds
        });
    </script>
</body>
</html>