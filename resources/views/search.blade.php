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
        .book {
            height: 40vh;
            width: 40vh;
            background-color: rgb(49, 49, 49);
            color: white;
            margin: 10px 10px 10px 10px;
        }
    </style>
</head>
    <h1>Item Search</h1>
    <input type="text"> <button>Search</button>
    @foreach
        <div class="book"><!-- Item->Content --></div>
    @endforeach
</body>
</html>