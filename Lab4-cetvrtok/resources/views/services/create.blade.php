
<h1>Create Service</h1>

<form action="{{  route('services.store')}}" method="POST">
    @csrf

    <label for="mechanical">Mechanical:</label><br>
    <input type="text" id="mechanical" name="mechanical" required><br><br>

    <label for="client">Client:</label><br>
    <input type="text" id="client" name="client" required><br><br>

    <label for="brand_and_model">Brand And Model:</label><br>
    <input type="text" id="brand_and_model" name="brand_and_model" required><br><br>

    <label for="registration_plate">Registration plate:</label><br>
    <input type="text" id="registration_plate" name="registration_plate" required><br><br>

    <label for="description">Description:</label><br>
    <input type="text" id="description" name="description" required><br><br>

    <label for="price">Price:</label><br>
    <input type="number" id="price" name="price" required><br><br>

    <label for="check_in_date">Date of receipt:</label><br>
    <input type="date" id="check_in_date" name="check_in_date" required><br><br>

    <label for="check_out_date">Completion date:</label><br>
    <input type="date" id="check_out_date" name="check_out_date" required><br><br>


    <button type="submit">Create Service</button>

</form>












