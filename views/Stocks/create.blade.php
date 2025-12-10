<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Tambah Perubahan Stok — Pengwebb</title>
</head>
<body>
@include('partials.header')
<div class="main">
    <div style="padding:24px;max-width:720px;margin:0 auto">
        <div class="card">
            <h2>Tambah Perubahan Stok</h2>
            <div class="muted">Catat perubahan stok untuk produk</div>
            <form action="{{ route('stocks.store') }}" method="POST" style="margin-top:12px">
                @csrf
                <label class="muted">Produk</label>
                <select name="product_id" required style="width:100%;padding:10px;border-radius:8px;background:transparent;border:1px solid rgba(255,255,255,0.03);color:#e6eef6">
                    @foreach($products as $p)
                        <option value="{{ $p->id }}">{{ $p->name }} (Stok: {{ $p->stock }})</option>
                    @endforeach
                </select>

                <label class="muted">Tipe Perubahan</label>
                <select name="movement_type" required style="width:100%;padding:10px;border-radius:8px;background:rgba(15,23,36,0.8);border:1px solid rgba(0,194,255,0.2);color:#e6eef6">
                    <option value="in">Masuk (increase)</option>
                    <option value="out">Keluar (decrease)</option>
                </select>

                <label class="muted">Jumlah</label>
                <input type="number" name="quantity" required style="width:100%;padding:10px;border-radius:8px;background:transparent;border:1px solid rgba(255,255,255,0.03);color:#e6eef6">

                <label class="muted">Catatan</label>
                <input type="text" name="note" style="width:100%;padding:10px;border-radius:8px;background:transparent;border:1px solid rgba(255,255,255,0.03);color:#e6eef6">

                <div style="margin-top:12px">
                    <button type="submit" class="btn-primary">Simpan</button>
                    <a href="{{ route('stocks.index') }}" class="btn-ghost" style="margin-left:8px">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>