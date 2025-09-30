<x-mail::message>
# Application Status Update

Dear **{{ $application->user->name ?? 'Applicant' }}**,

We regret to inform you that your application (ID #{{ $application->id }}) has been **DENIED** at this time.

We understand this may be disappointing. We encourage you to review the application requirements and consider reapplying in the future if applicable.

If you have any questions, please contact our support team.

Thanks,
{{ config('app.name') }} Team
</x-mail::message>