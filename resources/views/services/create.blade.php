<!DOCTYPE html>
<html>
<head>
    <title>Add Service</title>
</head>
<body>

    <h2>Add New Service</h2>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <form action="{{ route('service.store') }}" method="POST">
        @csrf

        <label>Service Name</label><br>
        <input type="text" name="service_name"><br><br>

        <label>Category</label><br>
        <select name="category_id">
            @foreach($categories as $category)
                <option value="{{ $category->id }}">
                    {{ $category->name }}
                </option>
            @endforeach
        </select><br><br>

        <label>Description</label><br>
        <textarea name="description"></textarea><br><br>

        <label>Price</label><br>
        <input type="number" name="price"><br><br>

        <button type="submit">Add Service</button>

    </form>

</body>
</html>