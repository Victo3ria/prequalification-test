<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Applications</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', sans-serif;
            overflow: hidden; /* Prevent body scrollbars */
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
        .form-container {
            background-color: rgba(255, 255, 255, 0.9);
            position: relative;
            z-index: 1;
        }
        /* Allow content to scroll if it's too long */
        .scrollable-content {
            max-height: 70vh; /* Adjust as needed */
            overflow-y: auto;
            padding-right: 1rem; /* Space for the scrollbar */
        }
    </style>
</head>
<body class="flex flex-col items-center justify-center min-h-screen p-4 space-y-8">

    <div id="carousel-bg-container">
        <div class="carousel-bg active" style="background-image: url('{{ asset('images/download.jpg') }}');"></div>
        <div class="carousel-bg" style="background-image: url('{{ asset('images/hospital-empty-operation-room-with-surgery-bed-surgery-light-generative-ai_587448-2106.jpg') }}');"></div>
        <div class="carousel-bg" style="background-image: url('{{ asset('images/images.jpg') }}');"></div>
        <div class="carousel-bg" style="background-image: url('{{ asset('images/medicine-doctor-with-stethoscope-in-hand-on-hospital-background-medical-technology-healthcare-and-medical-concept-photo.jpg') }}');"></div>
    </div>

    <div class="form-container w-full max-w-4xl p-8 rounded-2xl shadow-xl border border-gray-200">
        <h1 class="text-3xl font-extrabold text-gray-800 text-center mb-2">Your Prequalification Applications</h1>
        <p class="text-gray-500 text-center mb-8">Below you will find the status of all applications submitted with your email address.</p>
        
        @if($applications->isEmpty())
            <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 p-6 rounded-lg text-center shadow-sm">
                <p class="font-semibold text-lg">No applications found.</p>
                <p class="mt-2">Please check the email address you entered and try again.</p>
            </div>
        @else
            <div class="scrollable-content space-y-6">
                @foreach($applications as $application)
                    <div class="bg-gray-50 border border-gray-200 p-6 rounded-lg shadow-md">
                        <div class="flex justify-between items-center mb-4">
                            <h2 class="text-xl font-bold text-gray-700">Application ID: {{ $application->id }}</h2>
                            @php
                                $statusClasses = [
                                    'Pending Review' => 'bg-yellow-200 text-yellow-800',
                                    'Approved' => 'bg-green-200 text-green-800',
                                    'Rejected' => 'bg-red-200 text-red-800',
                                ];
                                $status = $application->status ?? 'Pending Review';
                                $statusClass = $statusClasses[$status] ?? 'bg-gray-200 text-gray-800';
                            @endphp
                            <span class="px-4 py-1.5 rounded-full font-bold text-sm {{ $statusClass }}">
                                {{ $status }}
                            </span>
                        </div>
                        <p class="text-gray-600 mb-2"><span class="font-semibold">Company Name:</span> {{ $application->companyName }}</p>
                        <p class="text-gray-600 mb-2"><span class="font-semibold">Submitted On:</span> {{ $application->created_at->format('F d, Y') }}</p>
                        <p class="text-gray-600 mb-4"><span class="font-semibold">Email:</span> {{ $application->email }}</p>
        
                        <div class="mt-4 flex flex-wrap gap-2">
                            @if($application->documents->count() > 0)
                                @foreach($application->documents as $document)
                                    <a href="{{ route('prequalification.download.document', ['id' => $document->id]) }}"
                                       class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M10 2a8 8 0 100 16 8 8 0 000-16zM6 10a.5.5 0 01.5-.5h2.5V7.5a.5.5 0 011 0V9.5h2.5a.5.5 0 010 1H10.5v2.5a.5.5 0 01-1 0V10.5H6.5a.5.5 0 01-.5-.5z" />
                                        </svg>
                                        Download {{ $document->document_type }}
                                    </a>
                                @endforeach
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
        
        <div class="text-center mt-8">
            <a href="{{ route('prequalification.track') }}" class="text-blue-600 hover:underline">
                Track another application
            </a>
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