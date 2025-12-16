<h1>Create New Event</h1>

<form method="POST" action="{{ route('events.store') }}">
    @csrf
{{--    'name',--}}
{{--    'description',--}}
{{--    'status',--}}
{{--    'organizer_id',--}}
    <div>
        <label for="name">Name:</label>
        <input type="text" name="name" id="name" value="{{ old('name') }}">
        @error('name')
        <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label for="organizer_id">Organizer:</label>
        <select name="organizer_id" id="organizer_id">
            <option value="">Select Organizer</option>
            @foreach ($organizers as $organizer)
                <option value="{{ $organizer->id }}" {{ old('organizer_id') == $organizer->id ? 'selected' : '' }}>
                    {{ $organizer->full_name }}
                </option>
            @endforeach
        </select>
        @error('organizer_id')
        <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label for="description">Description:</label>
        <input type="text" name="description" id="description" value="{{ old('description') }}">
        @error('description')
        <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label for="status">Status:</label>
        <select name="status" id="status">
            @foreach(\App\Enums\EventTypeStatus::cases() as $status)
                <option value="{{ $status->value }}" {{ old('status') == $status->value ? 'selected' : '' }}>
                    {{ ucfirst($status->value) }}
                </option>
            @endforeach
        </select>
        @error('status')
        <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label for="due_date">Date:</label>
        <input type="date" name="date" id="due_date" value="{{ old('due_date') }}">
        @error('due_date')
        <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>


    <button type="submit">Create Event</button>
</form>

<a href="{{ route('events.index') }}">Back to Events</a>
