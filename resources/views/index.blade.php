<?php
    use Illuminate\Support\Facades\Auth;
    use App\Models\User;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .yas {
            background-color: rgb(187, 187, 187); 
            height: 100%;
            width: 30vw;
            margin: 16px 8px 16px 8px;
        }
    </style>
</head>
<body style="font-family: Arial, Helvetica, sans-serif;">
    <div style="width: 100%; border-bottom: 2px solid rgb(146, 146, 146);
        display: flex; align-items: center; justify-content: space-between;">
        <h2 style="background-color: black; color: azure;">Bindie - Archives</h2>
        @if(Auth::check())
            <a href="/login">Hi {{ Auth::user()->name }}!</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Logout</button>
            </form>
            <a href="/add">[new book]</a>
        @else
            <a href="/login">Masuk Sekarang!</a>
        @endif
    </div>
    <div style="padding: 20px 20px 20px 20px; display: flex; justify-content: center;">
        <p style="width: 35vw;">Selamat datang di halaman utama kami, disini kami menyediakan buku-buku dari komunitas penulis kami yang kreatif dengan karya hasil tulisan mereka yang pastinya menarik. Mulailah bereksplorasi dengan membaca buku-buku kami atau buatlah kisah ceritamu sendiri dan sebarkan cerita menarikmu itu kepada orang lain!</p>
        <img style="height: 20vh; width: 20vh;" src="{{ asset('stock/book.png') }}">
    </div>
    <div style="width: 100%; border-bottom: 2px solid rgb(146, 146, 146);
        display: flex; align-items: center; justify-content: space-between;">
        <h2>Trending Akhir Ini</h2>
    </div>
    <div style="height: 30vh; display: flex; overflow-x: auto;">
        @foreach($ebooks as $tof)
            <div class="yas" data-id="{{ $tof->id }}">
                <h3>{{ $tof->name }}</h3>
                <?php
                    $user = User::find($tof->author);
                    $name = $user ? $user->name : null;
                ?>
                <p>By {{ $name }}</p>
                <p>Views: {{ $tof->rcount }}</p>
                <p>Likes: {{ $tof->likes }}</p>
                {{ $tof->descript }}
            </div>
        @endforeach
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                document.querySelectorAll('.yas').forEach(div => {
                    div.addEventListener('click', function () {
                        const id = this.getAttribute('data-id');
                        window.location.href = `/view/${id}`;
                    });
                });
            });
        </script>
    </div>
    <div style="width: 100%; border-bottom: 2px solid rgb(146, 146, 146);
        display: flex; align-items: center; justify-content: space-between;">
        <h2>Karya Bulanan</h2>
    </div>
</body>
</html>