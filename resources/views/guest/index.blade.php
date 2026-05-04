<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>💌 Buku Tamu GHS</title>
    <link rel="stylesheet" href="{{ asset('css/lucu.css') }}">
</head>
<body>

<div class="container">
    <h1>🌸 Pelanggan Bunga 🌸</h1>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <form method="POST" action="/guest/store" class="card">
        @csrf
        <input type="text" name="nama" placeholder="👧 Nama kamu" required>
        <input type="email" name="email" placeholder="📧 Email kamu" required>
        <textarea name="pesan" placeholder="💬 Tulis pesanan kamu....." required></textarea>
        <button type="submit">💖 Kirim</button>
    </form>

    @foreach($guests as $g)
    <div class="bubble">
        <h3>🐰 {{ $g->nama }}</h3>
        <small>📧 {{ $g->email }}</small>
        <p>{{ $g->pesan }}</p>
        <small>🕒 {{ $g->created_at->diffForHumans() }}</small>

        <div class="actions">
            <a href="/guest/{{ $g->id }}/edit" class="btn-edit">✏️ Edit</a>
            <a href="/guest/{{ $g->id }}/delete"
               onclick="return confirm('Yakin mau hapus pesan ini? 😢')"
               class="btn-delete">🗑️ Hapus</a>
        </div>
    </div>
    @endforeach
</div>

</body>
</html>