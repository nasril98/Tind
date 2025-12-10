@component('mail::message')
# Popular Profile Alert 🔥

Hello Admin,

We're excited to inform you that **{{ $person->name }}**, aged {{ $person->age }}, from {{ $person->location }} has received **{{ $likeCount }} likes** on their profile!

This profile has reached the milestone of 50+ likes, indicating strong interest from other users.

**Profile Details:**
- **Name:** {{ $person->name }}
- **Age:** {{ $person->age }}
- **Location:** {{ $person->location }}
- **Total Likes:** {{ $likeCount }}

@component('mail::button', ['url' => config('app.url')])
View Profile
@endcomponent

Best regards,<br>
{{ config('app.name') }}
@endcomponent
