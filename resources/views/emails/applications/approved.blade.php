<x-mail::message>
# Application Approved! 🎉

Dear **{{ $application->user->name ?? 'Applicant' }}**,

Great news! Your application (ID #{{ $application->id }}) has been **APPROVED**!

You can visit our portal to see the next steps and access your resources.

{{-- UPDATED: Changed URL to point to the prerequisite/home page --}}
<x-mail::button :url="route('prequalification.prerequisites')">
Go to Supplier Portal
</x-mail::button>

Congratulations!

Thanks,
{{ config('app.name') }} Team
</x-mail::message>