<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prequalification Portal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center p-8 min-h-screen">
    <div class="container mx-auto max-w-4xl bg-white shadow-2xl rounded-3xl p-8 md:p-12 space-y-8">
        <!-- Header Section -->
        <header class="text-center">
            <h1 class="text-4xl md:text-5xl font-extrabold text-gray-800 tracking-tight mb-2">Prequalification Portal</h1>
            <p class="text-lg text-gray-500">Submit your application to become a pre-qualified vendor.</p>
        </header>

        <!-- Navigation Link for Pending Applications -->
        <div class="text-center">
            <a href="{{ route('prequalification.admin') }}" class="inline-block bg-blue-600 text-white font-semibold py-3 px-6 rounded-lg shadow-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                View Admin Dashboard
            </a>
        </div>

        <!-- Submission Success/Error Message -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        <!-- Application Form Section -->
        <section id="application-form" class="bg-gray-50 p-6 md:p-8 rounded-2xl border border-gray-200">
            <h2 class="text-2xl font-bold text-gray-700 mb-6">Submit Your Application</h2>
            <form action="{{ route('prequalification.store') }}" method="POST" class="space-y-6" enctype="multipart/form-data">
                @csrf
                <div>
                    <label for="companyName" class="block text-sm font-medium text-gray-700 mb-1">Company Name</label>
                    <input type="text" id="companyName" name="companyName" value="{{ old('companyName') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition-colors">
                    @error('companyName')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="contactPerson" class="block text-sm font-medium text-gray-700 mb-1">Contact Person</label>
                    <input type="text" id="contactPerson" name="contactPerson" value="{{ old('contactPerson') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition-colors">
                    @error('contactPerson')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition-colors">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                    <select id="category" name="category" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition-colors">
                        <option value="">-- Select a Category --</option>
                        <option value="IT Services" {{ old('category') == 'IT Services' ? 'selected' : '' }}>IT Services</option>
                        <option value="Construction" {{ old('category') == 'Construction' ? 'selected' : '' }}>Construction</option>
                        <option value="Consulting" {{ old('category') == 'Consulting' ? 'selected' : '' }}>Consulting</option>
                        <option value="Other" {{ old('category') == 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('category')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="document" class="block text-sm font-medium text-gray-700 mb-1">Upload Supporting Document (PDF)</label>
                    <input type="file" id="document" name="document" accept="application/pdf" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition-colors">
                    @error('document')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit" class="w-full bg-blue-600 text-white font-semibold py-3 px-4 rounded-lg shadow-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                    Submit Application
                </button>
            </form>
        </section>
    </div>
</body>
</html>
