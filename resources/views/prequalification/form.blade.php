<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supplier Prequalification</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 flex flex-col items-center justify-center min-h-screen p-4 space-y-8">
    <div class="bg-white rounded-3xl shadow-2xl p-8 md:p-12 w-full max-w-2xl space-y-8">
        <header class="text-center">
            <h1 class="text-3xl md:text-4xl font-extrabold text-gray-800 tracking-tight">Supplier Prequalification</h1>
            <p class="mt-2 text-lg text-gray-500">Fill out the form below to submit your application.</p>
        </header>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl relative" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif
        
        <form action="{{ route('prequalification.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="companyName" class="block text-sm font-medium text-gray-700">Company Name</label>
                    <input type="text" name="companyName" id="companyName" required class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition-colors">
                </div>
                <div>
                    <label for="contactPerson" class="block text-sm font-medium text-gray-700">Contact Person</label>
                    <input type="text" name="contactPerson" id="contactPerson" required class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition-colors">
                </div>
                <div class="md:col-span-2">
                    <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                    <input type="email" name="email" id="email" required class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition-colors">
                </div>
                <div class="md:col-span-2">
                    <label for="category" class="block text-sm font-medium text-gray-700">Business Category</label>
                    <select name="category" id="category" required class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition-colors">
                        <option value="">Select a category</option>
                        <option value="IT Services">IT Services</option>
                        <option value="Construction">Construction</option>
                        <option value="Consulting">Consulting</option>
                        <option value="Logistics">Logistics</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label for="document" class="block text-sm font-medium text-gray-700">Supporting Document (PDF, max 2MB)</label>
                    <input type="file" name="document" id="document" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition-colors">
                </div>
            </div>

            <div>
                <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-lg text-lg font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                    Submit Application
                </button>
            </div>
        </form>

    </div>
    
    <div class="bg-white rounded-3xl shadow-2xl p-8 md:p-12 w-full max-w-2xl mt-8">
        <header class="text-center mb-6">
            <h2 class="text-2xl font-extrabold text-gray-800 tracking-tight">View Your Applications</h2>
            <p class="mt-2 text-lg text-gray-500">Enter your email to view the status of your submitted applications.</p>
        </header>
        
        <form action="{{ route('prequalification.supplier.applications') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="view_email" class="block text-sm font-medium text-gray-700">Email Address</label>
                <input type="email" name="email" id="view_email" value="{{ old('email', $email ?? '') }}" required class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition-colors">
            </div>
            <div>
                <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-lg text-lg font-medium text-white bg-gray-600 hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
                    View Applications
                </button>
            </div>
        </form>

        @isset($applications)
            @if($applications->isEmpty())
                <p class="text-center text-gray-500 mt-6">No applications found for this email address.</p>
            @else
                <div class="mt-8 space-y-4">
                    @foreach($applications as $application)
                        <div class="bg-gray-50 p-6 rounded-xl border border-gray-200 shadow-sm transition-all duration-300 hover:shadow-lg">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <h3 class="text-xl font-semibold text-gray-800">{{ $application->companyName }}</h3>
                                    <p class="text-sm text-gray-400">Submitted: {{ $application->created_at->format('Y-m-d H:i:s') }}</p>
                                </div>
                                <span class="text-sm font-bold uppercase py-1 px-3 rounded-full 
                                @if($application->status === 'approved')
                                    bg-green-200 text-green-800
                                @elseif($application->status === 'rejected')
                                    bg-red-200 text-red-800
                                @else
                                    bg-yellow-200 text-yellow-800
                                @endif
                                ">
                                    {{ $application->status }}
                                </span>
                            </div>
                            <p class="text-gray-600"><strong>Category:</strong> {{ $application->category }}</p>
                            <p class="text-gray-600"><strong>Contact:</strong> {{ $application->contactPerson }}</p>
                            <div class="mt-4">
                                <a href="{{ route('prequalification.show.supplier_details', $application->id) }}" class="inline-block bg-blue-500 text-white font-semibold py-2 px-4 rounded-lg shadow-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors">
                                    View Details
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        @endisset
    </div>
</body>
</html>
