<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supplier Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 flex flex-col items-center min-h-screen p-6">
    <div class="bg-white rounded-3xl shadow-2xl p-8 md:p-12 w-full max-w-4xl space-y-6">
        <header class="text-center">
            <h1 class="text-3xl md:text-4xl font-extrabold text-gray-800 tracking-tight">Supplier Details</h1>
            <p class="mt-2 text-lg text-gray-500">Review all information for {{ $application->companyName }}.</p>
        </header>

        <!-- Supplier Details Section -->
        <div class="bg-gray-50 p-6 rounded-2xl border border-gray-200 shadow-sm">
            <h2 class="text-2xl font-semibold text-gray-800 mb-4">Application Information</h2>
            <div class="space-y-4 text-gray-700">
                <p><strong>Company Name:</strong> {{ $application->companyName }}</p>
                <p><strong>Contact Person:</strong> {{ $application->contactPerson }}</p>
                <p><strong>Email Address:</strong> {{ $application->email }}</p>
                <p><strong>Business Category:</strong> {{ $application->category }}</p>
                <p><strong>Status:</strong> 
                    <span class="font-bold uppercase py-1 px-3 rounded-full 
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
                </p>
                <p><strong>Submitted On:</strong> {{ $application->created_at->format('Y-m-d H:i:s') }}</p>
                @if($application->document_path)
                    <div class="mt-6">
                        <p class="font-bold">Supporting Document:</p>
                        <a href="{{ route('prequalification.download.document', $application->id) }}" class="inline-block bg-gray-500 text-white font-semibold py-2 px-4 rounded-lg shadow-md hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 transition-colors mt-2">
                            Download Document
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Legal & Compliance Checklist Section -->
        <div class="bg-gray-50 p-6 rounded-2xl border border-gray-200 shadow-sm">
            <h2 class="text-2xl font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-gavel text-gray-500 mr-3"></i>Legal & Compliance Checklist
            </h2>
            <p class="text-sm text-gray-500 mb-4">Ensure all the following documents and requirements are met before approval.</p>
            <ul class="space-y-3" id="compliance-checklist">
                @foreach($complianceChecklist as $item)
                    <li class="flex items-center">
                        <input type="checkbox" class="h-5 w-5 rounded text-blue-600 focus:ring-blue-500 border-gray-300">
                        <span class="ml-3 text-gray-700">{{ $item }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
        
        <!-- Action Buttons -->
        <div class="flex justify-between items-center mt-8">
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg shadow-sm text-gray-700 bg-gray-200 hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 15l-3-3m0 0l3-3m-3 3h8M3 12a9 9 0 1118 0 9 9 0 01-18 0z" />
                </svg>
                Go Back
            </a>
            <div class="flex space-x-2">
                <form id="approve-form" action="{{ route('prequalification.update.status', $application->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="approved">
                    <button id="approve-button" type="submit" class="bg-green-300 text-white font-semibold py-2 px-4 rounded-lg shadow-md focus:outline-none cursor-not-allowed" disabled>Approve</button>
                </form>
                <form action="{{ route('prequalification.update.status', $application->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="rejected">
                    <button type="submit" class="bg-red-500 text-white font-semibold py-2 px-4 rounded-lg shadow-md hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-500 transition-colors text-sm">Reject</button>
                </form>
            </div>
    </div>
    <script>
        const approveButton = document.getElementById('approve-button');
        const checkboxes = document.querySelectorAll('#compliance-checklist input[type="checkbox"]');

        function checkAllCheckboxes() {
            const allChecked = Array.from(checkboxes).every(checkbox => checkbox.checked);
            if (allChecked) {
                approveButton.disabled = false;
                approveButton.classList.remove('bg-green-300', 'cursor-not-allowed');
                approveButton.classList.add('bg-green-500', 'hover:bg-green-600', 'focus:ring-2', 'focus:ring-green-500');
            } else {
                approveButton.disabled = true;
                approveButton.classList.remove('bg-green-500', 'hover:bg-green-600', 'focus:ring-2', 'focus:ring-green-500');
                approveButton.classList.add('bg-green-300', 'cursor-not-allowed');
            }
        }

        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', checkAllCheckboxes);
        });

        // Initial check on page load
        checkAllCheckboxes();
    </script>
</body>
</html>
