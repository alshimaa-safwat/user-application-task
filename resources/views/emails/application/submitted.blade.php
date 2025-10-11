@component('mail::message')
# تم استلام طلب جديد

لقد تم استلام طلب من: {{ $application->user->name }}

شكراً,<br>
{{ config('app.name') }}
@endcomponent
