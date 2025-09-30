{{-- In resources/views/emails/applications/received.blade.php --}}

<x-mail::message>
# Application Received!

Dear **{{ $application->contactPerson }}**,

Thank you for submitting your prequalification application (ID #{{ $application->id }} - {{ $application->companyName }}). We have received your documents and they are now under review.

You can track your application status using the tracking feature on our portal.

{{-- UPDATED: Changed URL to point to the prerequisite/home page --}}
<x-mail::button :url="route('prequalification.prerequisites')">
Go to Supplier Portal
</x-mail::button>

We will notify you once the review process is complete.

Thanks,
{{ config('app.name') }} Team
</x-mail::message>