<div>
    <h1>Services</h1>
    <a href="{{route('services.create') }}">Add Service</a>

    @if($services->isEmpty())
        <p>No services found</p>
    @else
        <table border="1">
            <thead>
            <tr>
                <th>Mechanical</th>
                <th>Client</th>
                <th>Brand And Model</th>
                <th>Registration plate</th>
                <th>Description</th>
                <th>Price</th>
                <th>Date of receipt</th>
                <th>Completion date</th>
            </tr>
            </thead>
            <tbody>
            @foreach($services as $service)
                <tr>
                    <td>{{$service->mechanical}}</td>
                    <td>{{$service->client}}</td>
                    <td>{{$service->brand_and_model}}</td>
                    <td>{{$service->registration_plate}}</td>
                    <td>{{$service->description}}</td>
                    <td>{{$service->price}}</td>
                    <td>{{$service->check_in_date}}</td>
                    <td>{{$service->check_out_date}}</td>
                    <td>
                        <a href="{{ route('services.edit', $service->id) }}">Update</a>
                        <form action="{{ route('services.destroy', $service->id) }}" method="POST"
                              style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    onclick="return confirm('Are you sure you want to delete this reservation?')">
                                Delete
                            </button>
                        </form>
                    </td>

                </tr>
            @endforeach
            </tbody>
        </table>

        <p>Total number of services {{$totalServices}}</p>
        <p>Total sum of services {{$totalSumOfService}}</p>
    @endif
</div>
