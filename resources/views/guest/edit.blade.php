<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>✏️ Edit Buku Tamu</title>
    <link rel="stylesheet" href="{{ asset('css/lucu.css') }}">
</head>
<body>

<div class="container">
    <h1>✏️ Edit Data</h1>

    <form method="POST" action="/guest/{{ $guest->id }}/update" class="card">
        @csrf
        <input type="text" name="nama" value="{{ $guest->nama }}" required>
        <input type="email" name="email" value="{{ $guest->email }}" required>
        <textarea name="pesan" required>{{ $guest->pesan }}</textarea>
        <button type="submit">💾 Simpan</button>
    </form>

    <a href="/">⬅️ Kembali</a>
</div>

</body>
</html>