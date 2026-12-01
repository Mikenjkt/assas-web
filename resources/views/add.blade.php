<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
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
<body>
    <h1>Add Item</h1>

    <form action="{{ route('items.store')}}" method="POST">
        @csrf
        <div>
            <label>Name:</label>
            <br>
            <input type="text" name="name" placeholder="Isi Nama">
        </div>

        <div>
            <label>Description:</label>
            <br>
            <textarea name="descript" placeholder="Isi Deskripsi"></textarea>
        </div>

        <button type="submit">Add Item</button>
    </form>
</body>
</html>