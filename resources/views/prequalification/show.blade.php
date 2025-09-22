<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: "Inter", sans-serif;
            background-color: #f3f4f6;
        }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">

    <div class="bg-white rounded-xl shadow-xl p-8 max-w-2xl w-full">
        <a href="{{ route('prequalification.pending') }}" class="text-gray-500 hover:text-gray-700 mb-4 inline-block">
            &larr; Go Back
        </a>

        <div class="text-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Application Details</h1>
            <p class="text-gray-500">Review the full details of this application.</p>
        </div>

        <div class="bg-gray-50 rounded-lg p-6 mb-6 border border-gray-200">
            <!-- Application Status -->
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-2xl font-semibold text-gray-700">{{ $application->companyName }}</h2>
                <span class="py-1 px-3 rounded-full text-xs font-medium uppercase tracking-wider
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
            
            <p class="text-gray-500 text-sm mb-4">Submitted: {{ $application->created_at->format('M d, Y') }}</p>

            <div class="space-y-4 text-gray-700">
                <div class="flex items-center">
                    <i class="fas fa-user-circle mr-3 text-gray-400"></i>
                    <p><strong>Contact Person:</strong> {{ $application->contactPerson }}</p>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-envelope mr-3 text-gray-400"></i>
                    <p><strong>Email:</strong> {{ $application->email }}</p>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-tag mr-3 text-gray-400"></i>
                    <p><strong>Category:</strong> {{ $application->category }}</p>
                </div>
                @if($application->document_path)
                    <div class="flex items-center">
                        <i class="fas fa-file-alt mr-3 text-gray-400"></i>
                        <p>
                            <strong>Supporting Document:</strong> 
                            <a href="{{ Storage::url($application->document_path) }}" target="_blank" class="text-blue-500 hover:underline">View Document (PDF)</a>
                        </p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Approval/Rejection Buttons -->
        @if($application->status === 'pending')
        <div class="flex justify-end space-x-4">
            <form action="{{ route('prequalification.approve', $application) }}" method="POST">
                @csrf
                <button type="submit" class="bg-green-500 text-white rounded-full px-6 py-2 text-sm font-semibold hover:bg-green-600 transition-colors">
                    <i class="fas fa-check-circle mr-2"></i>Approve
                </button>
            </form>
            <form action="{{ route('prequalification.reject', $application) }}" method="POST">
                @csrf
                <button type="submit" class="bg-red-500 text-white rounded-full px-6 py-2 text-sm font-semibold hover:bg-red-600 transition-colors">
                    <i class="fas fa-times-circle mr-2"></i>Reject
                </button>
            </form>
        </div>
        @endif
    </div>

</body>
</html>
