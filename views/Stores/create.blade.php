<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Tambah Toko — Pengwebb</title>
</head>
<body>
@include('partials.header')
<div class="main">
    <div style="padding:24px;max-width:800px;margin:0 auto">
        <div class="card">
            <h2>Tambah Toko</h2>
            <div class="muted">Tambahkan toko baru untuk hubung ke produk</div>
            <form action="{{ route('stores.store') }}" method="POST" style="margin-top:12px">
                @csrf
                <label class="muted">Nama</label>
                <input type="text" name="name" required style="width:100%;padding:10px;border-radius:8px;background:transparent;border:1px solid rgba(255,255,255,0.03);color:#e6eef6">

                <label class="muted">Alamat</label>
                <textarea name="address" style="width:100%;padding:10px;border-radius:8px;background:transparent;border:1px solid rgba(255,255,255,0.03);color:#e6eef6"></textarea>

                <div style="margin-top:12px">
                    <button type="submit" class="btn-primary">Simpan</button>
                    <a href="{{ route('stores.index') }}" class="btn-ghost" style="margin-left:8px">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>