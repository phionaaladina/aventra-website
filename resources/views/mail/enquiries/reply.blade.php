{{-- Reply to an enquirer sent from the admin (App\Mail\EnquiryReplyMail); the body already ends with the signature --}}
<x-mail::message>
{!! nl2br(e($body)) !!}

<x-mail::panel>
**Your enquiry{{ $enquiry->created_at ? ' of '.$enquiry->created_at->format('j M Y') : '' }}**<br>
{{ $enquiry->programme_interest }}<br>
@if (filled($enquiry->message))
{!! nl2br(e($enquiry->message)) !!}
@endif
</x-mail::panel>
</x-mail::message>
