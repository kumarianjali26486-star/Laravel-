@component('mail::message')
# New contact form submission

**Name:** {{ $data['name'] }}  
**Email:** {{ $data['email'] }}  

@if(!empty($data['subject']))
**Subject:** {{ $data['subject'] }}  
@endif

**Message:**  
{{ $data['message'] }}

Thanks,<br>
{{ config('app.name') }}
@endcomponent