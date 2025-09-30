<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prequalification Prerequisites</title>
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
    </style>
</head>
<body class="flex flex-col items-center justify-center min-h-screen p-4 space-y-8">
    
    <div id="carousel-bg-container">
        <div class="carousel-bg active" style="background-image: url('{{ asset('images/download.jpg') }}');"></div>
        <div class="carousel-bg" style="background-image: url('{{ asset('images/hospital-empty-operation-room-with-surgery-bed-surgery-light-generative-ai_587448-2106.jpg') }}');"></div>
        <div class="carousel-bg" style="background-image: url('{{ asset('images/images.jpg') }}');"></div>
        <div class="carousel-bg" style="background-image: url('{{ asset('images/medicine-doctor-with-stethoscope-in-hand-on-hospital-background-medical-technology-healthcare-and-medical-concept-photo.jpg') }}');"></div>
    </div>

    <div class="form-container rounded-3xl shadow-2xl p-8 md:p-12 w-full max-w-2xl space-y-8">
        <header class="text-center">
            <h1 class="text-3xl md:text-4xl font-extrabold text-gray-800 tracking-tight">Supplier Prequalification</h1>
            <p class="mt-2 text-lg text-gray-500">Before you begin, please ensure you meet the following requirements.</p>
        </header>

        <div class="space-y-4">
            <h2 class="text-xl font-bold text-gray-800">Required Documents & Qualifications</h2>
            <ul class="list-disc list-inside space-y-2 text-gray-700">
                @foreach($prerequisites as $prerequisite)
                    <li>{{ $prerequisite }}</li>
                @endforeach
            </ul>
        </div>

        <p class="text-center text-gray-600">
            By clicking "Start Application," you confirm you have these documents ready.
        </p>

        <div class="flex flex-col md:flex-row md:space-x-4 space-y-4 md:space-y-0">
            <a href="{{ route('prequalification.step1') }}" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-lg text-lg font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                Start Application
            </a>
            
            <a href="{{ route('prequalification.track') }}" class="w-full flex justify-center py-3 px-4 border border-gray-300 rounded-xl shadow-sm text-lg font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                Track My Application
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