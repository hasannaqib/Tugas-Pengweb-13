<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Edit Toko — Pengwebb</title>
</head>
<body>
@include('partials.header')
<div class="main">
    <div style="padding:24px;max-width:800px;margin:0 auto">
        <div class="card">
            <h2>Edit Toko</h2>
            <div class="muted">Perbarui data toko</div>
            <form action="{{ route('stores.update', $store->id) }}" method="POST" style="margin-top:12px">
                @csrf
                @method('PUT')
                <label class="muted">Nama</label>
                <input type="text" name="name" value="{{ $store->name }}" required style="width:100%;padding:10px;border-radius:8px;background:transparent;border:1px solid rgba(255,255,255,0.03);color:#e6eef6">

                <label class="muted">Alamat</label>
                <textarea name="address" style="width:100%;padding:10px;border-radius:8px;background:transparent;border:1px solid rgba(255,255,255,0.03);color:#e6eef6">{{ $store->address }}</textarea>

                <div style="margin-top:12px">
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('stores.index') }}" class="btn-ghost" style="margin-left:8px">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>