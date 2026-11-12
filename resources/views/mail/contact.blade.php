New contact form message

Name:    {{ $contact->name }}
Email:   {{ $contact->email }}
Phone:   {{ $contact->phone ?: '-' }}
Country: {{ $contact->country ?: '-' }}
Sent:    {{ $contact->created_at->toDayDateTimeString() }}  (IP {{ $contact->ip }})

Message:
{{ $contact->message }}
