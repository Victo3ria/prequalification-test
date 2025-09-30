<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supplier Prequalification - Step 1</title>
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
            <p class="mt-2 text-lg text-gray-600">Step 1: Your Personal Information</p>
        </header>

        <div class="relative pt-1">
            <div class="overflow-hidden h-2 mb-4 text-xs flex rounded-full bg-blue-200">
                <div style="width: 33.3%" class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-indigo-500 rounded-full"></div>
            </div>
            <p class="text-center text-sm font-medium text-indigo-600">Step 1 of 3</p>
        </div>

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl relative" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif
        
        <form action="{{ route('prequalification.store.step1') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="contactPerson" class="block text-sm font-medium text-gray-700">Full Name</label>
                    <input type="text" name="contactPerson" id="contactPerson" required 
                           value="{{ old('contactPerson', $data['contactPerson'] ?? '') }}" 
                           class="mt-1 block w-full rounded-xl border-gray-300 p-3 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition-colors">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                    <input type="email" name="email" id="email" required 
                           value="{{ old('email', $data['email'] ?? '') }}" 
                           class="mt-1 block w-full rounded-xl border-gray-300 p-3 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition-colors">
                </div>
                <div class="md:col-span-2">
                    <label for="phoneNumber" class="block text-sm font-medium text-gray-700">Phone Number</label>
                    <input type="tel" name="phoneNumber" id="phoneNumber" required 
                           value="{{ old('phoneNumber', $data['phoneNumber'] ?? '') }}" 
                           class="mt-1 block w-full rounded-xl border-gray-300 p-3 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition-colors">
                </div>
                <div class="md:col-span-2">
                    <label for="physicalAddress" class="block text-sm font-medium text-gray-700">Physical Address</label>
                    <input type="text" name="physicalAddress" id="physicalAddress" required 
                           value="{{ old('physicalAddress', $data['physicalAddress'] ?? '') }}" 
                           class="mt-1 block w-full rounded-xl border-gray-300 p-3 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition-colors">
                </div>
            </div>

            <div>
                <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-lg text-lg font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                    Next
                </button>
            </div>
        </form>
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