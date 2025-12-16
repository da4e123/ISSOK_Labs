<h1>Edit Event</h1>

<form method="POST" action="{{ route('events.update', $event) }}">
    @csrf
    @method('PUT')

    <div>
        <label for="name">Name:</label>
        <input type="text" name="name" id="name" value="{{ old('name', $event->name) }}">
        @error('name')
        <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label for="organizer_id">Organizer:</label>
        <select name="organizer_id" id="organizer_id">
            <option value="">Select Organizer</option>
            @foreach ($organizers as $organizer)
                <option value="{{ $organizer->id }}" {{ old('organizer_id', $event->organizer_id) == $organizer->id ? 'selected' : '' }}>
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
        <input type="text" name="description" id="description" value="{{ old('description', $event->description) }}">
        @error('description')
        <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label for="status">Status:</label>
        <select name="status" id="status">
            @foreach(\App\Enums\EventTypeStatus::cases() as $status)
                <option value="{{ $status->value }}" {{ old('status', $event->status) == $status->value ? 'selected' : '' }}>
                    {{ ucfirst($status->value) }}
                </option>
            @endforeach
        </select>
        @error('status')
        <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label for="due_date">Due Date:</label>
        <input type="date" name="due_date" id="due_date" value="{{ old('due_date', $event->due_date) }}">
        @error('due_date')
        <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>


    <button type="submit">Update Event</button>
</form>

<a href="{{ route('events.index') }}">Back to Events</a>
