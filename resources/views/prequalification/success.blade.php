<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Submitted</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 p-8 flex items-center justify-center min-h-screen">
    <div class="w-full max-w-xl bg-white p-8 rounded-2xl shadow-xl text-center border border-gray-200">
        <div class="flex flex-col items-center">
            <div class="bg-green-100 p-4 rounded-full inline-block">
                <i class="fas fa-check-circle text-green-500 text-5xl"></i>
            </div>
            <h1 class="text-3xl font-extrabold text-gray-800 mt-6 mb-2">Application Submitted!</h1>
            <p class="text-gray-500 mb-6">Your prequalification application has been received successfully. We will review it shortly and get back to you.</p>
        </div>
        
        <div class="flex flex-col sm:flex-row justify-center items-center space-y-4 sm:space-y-0 sm:space-x-4 mt-6">
            <a href="{{ route('prequalification.form') }}" class="w-full sm:w-auto bg-blue-600 text-white font-bold py-3 px-6 rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 transition duration-200 shadow-md">
                Submit Another Application
            </a>
            <a href="{{ route('prequalification.track') }}" class="w-full sm:w-auto text-blue-600 font-bold py-3 px-6 rounded-lg border border-blue-600 hover:bg-blue-50 transition duration-200">
                Track My Application
            </a>
        </div>
    </div>
</body>
</html>
