
<h1>Edit Service</h1>

<form action="{{  route('services.update', $service->id)}}" method="POST">
    @csrf
    @method('PUT')

    <label for="mechanical">Mechanical:</label><br>
    <input type="text" id="mechanical" name="mechanical" value="{{$service->mechanical}}" required><br><br>

    <label for="client">Client:</label><br>
    <input type="text" id="client" name="client" value="{{$service->client}}"  required><br><br>

    <label for="brand_and_model">Brand And Model:</label><br>
    <input type="text" id="brand_and_model" name="brand_and_model" value="{{$service->brand_and_model}}" required><br><br>

    <label for="registration_plate">Registration plate:</label><br>
    <input type="text" id="registration_plate" name="registration_plate" value="{{$service->registration_plate}}" required><br><br>

    <label for="description">Description:</label><br>
    <input type="text" id="description" name="description" value="{{$service->description}}" required><br><br>

    <label for="price">Price:</label><br>
    <input type="number" id="price" name="price" value="{{$service->price}}" required><br><br>

    <label for="check_in_date">Date of receipt:</label><br>
    <input type="date" id="check_in_date" name="check_in_date" value="{{$service->check_in_date}}" required><br><br>

    <label for="check_out_date">Completion date:</label><br>
    <input type="date" id="check_out_date" name="check_out_date" value="{{$service->check_out_date}}" required><br><br>


    <button type="submit">Update Service</button>

</form>













