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
        body { 
            font-family: 'Inter', sans-serif; 
            /* REMOVED: overflow: hidden; */ 
        }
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
        .content-container {
            background-color: rgba(255, 255, 255, 0.9); /* Slightly transparent white for content */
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

    <div class="content-container rounded-3xl shadow-2xl p-8 md:p-12 w-full max-w-4xl space-y-6">
        <header class="text-center">
            <h1 class="text-3xl md:text-4xl font-extrabold text-gray-800 tracking-tight">Supplier Details</h1>
            <p class="mt-2 text-lg text-gray-500">Review all information for {{ $application->companyName }}.</p>
        </header>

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
            </div>
        </div>

        <div class="bg-gray-50 p-6 rounded-2xl border border-gray-200 shadow-sm">
            <h2 class="text-2xl font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-file-alt text-gray-500 mr-3"></i>Uploaded Documents
            </h2>
            @if($application->documents->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($application->documents as $document)
                        <div class="flex items-center p-3 border rounded-lg bg-white shadow-sm">
                            <i class="fas fa-file-download text-indigo-500 text-xl mr-3"></i>
                            <div>
                                <p class="font-medium text-gray-800">{{ $document->document_type }}</p>
                                <a href="{{ route('prequalification.download.document', $document->id) }}" class="text-indigo-600 hover:text-indigo-800 text-sm break-all">
                                    {{ $document->file_name }}
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-600">No documents uploaded for this application.</p>
            @endif
        </div>

        <div class="bg-gray-50 p-6 rounded-2xl border border-gray-200 shadow-sm">
            <h2 class="text-2xl font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-gavel text-gray-500 mr-3"></i>Legal & Compliance Checklist
            </h2>
            <p class="text-sm text-gray-500 mb-4">Mark all required documents as verified. Approval is enabled only when all are checked.</p>
            <ul class="space-y-3" id="compliance-checklist">
                @foreach($complianceChecklist as $requiredDocument)
                    @php
                        // Check if a document of this type exists in the application's uploaded documents
                        $hasDocument = $application->documents->where('document_type', $requiredDocument)->isNotEmpty();
                    @endphp
                    <li class="flex items-center">
                        {{-- The checkbox is now controlled by the `hasDocument` status --}}
                        <input type="checkbox" class="h-5 w-5 rounded text-blue-600 focus:ring-blue-500 border-gray-300"
                            {{ $hasDocument ? 'checked disabled' : '' }}>
                        <span class="ml-3 text-gray-700 {{ $hasDocument ? 'line-through text-green-700' : 'text-red-700' }}">
                            {{ $requiredDocument }}
                        </span>
                        @if ($hasDocument)
                            <i class="fas fa-check-circle ml-2 text-green-500" title="Document Uploaded"></i>
                        @else
                            <i class="fas fa-times-circle ml-2 text-red-500" title="Document Missing"></i>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
        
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
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Carousel Logic
            const backgrounds = document.querySelectorAll('.carousel-bg');
            let currentIndex = 0;

            function changeBackground() {
                backgrounds[currentIndex].classList.remove('active');
                currentIndex = (currentIndex + 1) % backgrounds.length;
                backgrounds[currentIndex].classList.add('active');
            }

            setInterval(changeBackground, 5000); // Change image every 5 seconds

            // Compliance Checklist Logic
            const approveButton = document.getElementById('approve-button');
            const checklistItems = document.querySelectorAll('#compliance-checklist input[type="checkbox"]');

            function updateApprovalButtonStatus() {
                // Only consider checkboxes that are NOT disabled (i.e., actually represent uploaded documents)
                const allUploadedDocumentsChecked = Array.from(checklistItems)
                                                    .filter(checkbox => checkbox.checked && checkbox.disabled) // Only count items that were already checked/disabled by the system
                                                    .length === Array.from(checklistItems).filter(checkbox => checkbox.disabled).length; // Check if all *required* (system-checked) are checked

                // Also ensure that if there are manual checkboxes (not disabled), they are checked.
                const allManualCheckboxesChecked = Array.from(checklistItems)
                                                    .filter(checkbox => !checkbox.disabled) // Only count manually clickable checkboxes
                                                    .every(checkbox => checkbox.checked);

                // Enable button only if all *expected* documents are indicated as present AND any manual checks are complete
                const canApprove = allUploadedDocumentsChecked && allManualCheckboxesChecked;

                if (canApprove) {
                    approveButton.disabled = false;
                    approveButton.classList.remove('bg-green-300', 'cursor-not-allowed');
                    approveButton.classList.add('bg-green-500', 'hover:bg-green-600', 'focus:ring-2', 'focus:ring-green-500');
                } else {
                    approveButton.disabled = true;
                    approveButton.classList.remove('bg-green-500', 'hover:bg-green-600', 'focus:ring-2', 'focus:ring-green-500');
                    approveButton.classList.add('bg-green-300', 'cursor-not-allowed');
                }
            }

            // Add event listeners for manually clickable checkboxes
            checklistItems.forEach(checkbox => {
                if (!checkbox.disabled) { // Only add listener to non-disabled checkboxes (manual checks)
                    checkbox.addEventListener('change', updateApprovalButtonStatus);
                }
            });

            // Initial check on page load
            updateApprovalButtonStatus();
        });
    </script>
</body>
</html>