@component('mail::message')
# {{ $notification->message }}

@if($notification->excerpt)
**{{ __('Content:') }}**

> {{ $notification->excerpt }}
@endif

@if($notification->url)
[{{ __('View on site') }}]({{ $notification->url }})
@endif

{{ __('Thanks,') }}<br>
{{ config('app.name') }}
@endcomponent