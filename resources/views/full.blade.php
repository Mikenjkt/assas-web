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
            display: flex;
            justify-content: center;
        }
    </style>
</head>
<body>
    <div style="display: inline; width: 40vw;">
        <h1 style="background-color: black; color: white;">{{ $ebook->name }}</h1>
        {{ $ebook->descript }}
        <p></p>
        @if(Auth::check() && (Auth::user()->id == $ebook->author || Auth::user()->id == 1))
            <form action="{{ route('items.destroy', $ebook->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button> <button>Edit</button>
            </form>
            <!-- <a href='/view/{{ $ebook->id }}/edit'>Edit</a> -->
        @endif
    </div>
</body>
</html>