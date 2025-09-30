<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supplier Prequalification - Step 2</title>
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
            <p class="mt-2 text-lg text-gray-600">Step 2: Business Specification/Services</p>
        </header>

        <div class="relative pt-1">
            <div class="overflow-hidden h-2 mb-4 text-xs flex rounded-full bg-blue-200">
                <div style="width: 66.6%" class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-indigo-500 rounded-full"></div>
            </div>
            <p class="text-center text-sm font-medium text-indigo-600">Step 2 of 3</p>
        </div>
        
        <form action="{{ route('prequalification.store.step2') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label for="companyName" class="block text-sm font-medium text-gray-700">Company Name</label>
                    <input type="text" name="companyName" id="companyName" required 
                           value="{{ old('companyName', $data['companyName'] ?? '') }}"
                           class="mt-1 block w-full rounded-xl border-gray-300 p-3 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition-colors">
                </div>
                <div class="md:col-span-2">
                    <label for="category" class="block text-sm font-medium text-gray-700">Business Category</label>
                    <select name="category" id="category" required 
                            class="mt-1 block w-full rounded-xl border-gray-300 p-3 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition-colors">
                        <option value="">Select a category</option>
                        <option value="KITCHEN SUPPLIES" {{ (old('category', $data['category'] ?? '') == 'KITCHEN SUPPLIES') ? 'selected' : '' }}>KITCHEN SUPPLIES</option>
                        <option value="PHARMACEUTICAL DRUGS" {{ (old('category', $data['category'] ?? '') == 'PHARMACEUTICAL DRUGS') ? 'selected' : '' }}>PHARMACEUTICAL DRUGS</option>
                        <option value="CLEANING SUPPLIES" {{ (old('category', $data['category'] ?? '') == 'CLEANING SUPPLIES') ? 'selected' : '' }}>CLEANING SUPPLIES</option>
                        <option value="ICT SUPPLIES" {{ (old('category', $data['category'] ?? '') == 'ICT SUPPLIES') ? 'selected' : '' }}>ICT SUPPLIES</option>
                        <option value="EQUIPMENT" {{ (old('category', $data['category'] ?? '') == 'EQUIPMENT') ? 'selected' : '' }}>EQUIPMENT</option>
                        <option value="LABORATORY SUPPLIES" {{ (old('category', $data['category'] ?? '') == 'LABORATORY SUPPLIES') ? 'selected' : '' }}>LABORATORY SUPPLIES</option>
                        <option value="STATIONERIES" {{ (old('category', $data['category'] ?? '') == 'STATIONERIES') ? 'selected' : '' }}>STATIONERIES</option>
                        <option value="FURNITURE" {{ (old('category', $data['category'] ?? '') == 'FURNITURE') ? 'selected' : '' }}>FURNITURE</option>
                        <option value="MEDICAL SUPPLIES" {{ (old('category', $data['category'] ?? '') == 'MEDICAL SUPPLIES') ? 'selected' : '' }}>MEDICAL SUPPLIES</option>
                        <option value="ORTHOPEDIC/IMPLANTS" {{ (old('category', $data['category'] ?? '') == 'ORTHOPEDIC/IMPLANTS') ? 'selected' : '' }}>ORTHOPEDIC/IMPLANTS</option>
                        <option value="FUMIGATION & FIRE FIGHTING SERVICES" {{ (old('category', $data['category'] ?? '') == 'FUMIGATION & FIRE FIGHTING SERVICES') ? 'selected' : '' }}>FUMIGATION & FIRE FIGHTING SERVICES</option>
                        <option value="MOTOR VEHICLE SERVICES" {{ (old('category', $data['category'] ?? '') == 'MOTOR VEHICLE SERVICES') ? 'selected' : '' }}>MOTOR VEHICLE SERVICES</option>
                        <option value="PETROLEUM PRODUCTS" {{ (old('category', $data['category'] ?? '') == 'PETROLEUM PRODUCTS') ? 'selected' : '' }}>PETROLEUM PRODUCTS</option>
                        <option value="CONSTRUCTION" {{ (old('category', $data['category'] ?? '') == 'CONSTRUCTION') ? 'selected' : '' }}>CONSTRUCTION</option>
                        <option value="HOSPITAL LINEN AND UNIFORM" {{ (old('category', $data['category'] ?? '') == 'HOSPITAL LINEN AND UNIFORM') ? 'selected' : '' }}>HOSPITAL LINEN AND UNIFORM</option>
                        <option value="TRANSPORT SERVICES" {{ (old('category', $data['category'] ?? '') == 'TRANSPORT SERVICES') ? 'selected' : '' }}>TRANSPORT SERVICES</option>
                        <option value="CLEARING & FORWARDING SERVICES" {{ (old('category', $data['category'] ?? '') == 'CLEARING & FORWARDING SERVICES') ? 'selected' : '' }}>CLEARING & FORWARDING SERVICES</option>
                        <option value="HOSPITALITY SERVICES" {{ (old('category', $data['category'] ?? '') == 'HOSPITALITY SERVICES') ? 'selected' : '' }}>HOSPITALITY SERVICES</option>
                        <option value="SECURITY AND FIRE FIGHTING SERVICES" {{ (old('category', $data['category'] ?? '') == 'SECURITY AND FIRE FIGHTING SERVICES') ? 'selected' : '' }}>SECURITY AND FIRE FIGHTING SERVICES</option>
                        <option value="GENERATORS, HVAC & REFRIGERATION" {{ (old('category', $data['category'] ?? '') == 'GENERATORS, HVAC & REFRIGERATION') ? 'selected' : '' }}>GENERATORS, HVAC & REFRIGERATION</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-between items-center">
                <a href="{{ route('prequalification.step1') }}" class="inline-flex items-center px-4 py-3 border border-gray-300 text-sm font-medium rounded-xl text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                    Back
                </a>
                <button type="submit" class="inline-flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-lg text-lg font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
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