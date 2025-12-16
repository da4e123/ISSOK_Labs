
@extends('layout')

@section('content')
    <h1>Events</h1>


    <form method="GET" action="{{ route('events.index') }}">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search...">
        <button type="submit">Search</button>
    </form>

    <a href="{{ route('events.create') }}">
        <button>Create Event</button>
    </a>

    <table border="1">
        <thead>
        <tr>
            <th>Name</th>
            <th>Organizer</th>
            <th>Description</th>
            <th>Status</th>
            <th>Due Date</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($events as $event)
            <tr>
                <td>{{ $event->name }}</td>
                <td>
                    <a href="{{ route('events.show', $event->organizer->id) }}">
                        {{ $event->organizer->full_name }}
                    </a>
                </td>
                <td>{{ $event->description }}</td>
                <td>{{ ucfirst($event->status) }}</td>
                <td>{{ $event->due_date }}</td>
                <td>
                    <a href="{{ route('events.show', $event->id) }}">View</a>
                    <a href="{{ route('events.edit', $event->id) }}">Edit</a>

                    <form action="{{ route('events.destroy', $event->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Are you sure you want to delete this event?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $events->appends(request()->query())->links() }}
@endsection
