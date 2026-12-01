<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
        }
        form{
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 2rem;
        }
    </style>
</head>
<body>
    <h1>Edit Item</h1>

    <form action="{{ route('items.update', $ebook->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Name:</label>
            <br>
            <input type="text" name="name" value="{{ old('name', $ebook->name) }}">
        </div>

        <div>
            <label>Description:</label>
            <br>
            <textarea name="descript">{{ old('descript', $ebook->descript) }}</textarea>
        </div>

        <button type="submit">Update Item</button>
    </form>
</body>
</html>