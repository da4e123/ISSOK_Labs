<h1>Event Details</h1>

{{--    'name',--}}
{{--    'description',--}}
{{--    'status',--}}
{{--    'organizer_id',--}}
<div>
    <strong>Name:</strong> {{ $event->name }}
</div>

<div>
    <strong>Organizer:</strong>
    <a href="{{ route('organizers.show', $event->organizer->id) }}">
        {{ $event->organizer->full_name }}
    </a>
</div>

<div>
    <strong>Description:</strong> {{ $event->description }}
</div>

<div>
    <strong>Status:</strong> {{ ucfirst($event->status) }}
</div>

<div>
    <strong>Due Date:</strong> {{ $event->due_date }}
</div>


<a href="{{ route('events.index') }}">Back to Events</a>
