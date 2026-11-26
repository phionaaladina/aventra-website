{{-- Email to the office about a new website enquiry (App\Notifications\NewEnquiryReceived) --}}
<x-mail::message>
# New {{ $enquiry->form_type }}

**{{ $enquiry->full_name }}** sent an enquiry from the website about **{{ $enquiry->programme_interest ?: 'a general question' }}**.

<x-mail::panel>
**Email:** {{ $enquiry->email ?: 'Not given' }}<br>
**Phone:** {{ $enquiry->phone ?: 'Not given' }}<br>
**Received:** {{ $enquiry->created_at?->format('j M Y, H:i') }}
</x-mail::panel>

@if (filled($enquiry->message))
**Their details and message**

{!! nl2br(e($enquiry->message)) !!}
@endif

<x-mail::button :url="$adminUrl">
Open and reply in the admin
</x-mail::button>

@if (filled($enquiry->email))
You can also reply to this email and it will go straight to {{ $enquiry->full_name }}.
@else
They did not give an email address, so please call or WhatsApp them on {{ $enquiry->phone }}.
@endif
</x-mail::message>
