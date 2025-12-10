<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Edit Produk — Pengwebb</title>
    <style>
        :root{--neon:#00c2ff;--neon-2:#3dd3ff;--muted:#9aa6b2;--radius:12px}
        *{box-sizing:border-box}
        body{margin:0;font-family:Inter,Segoe UI,Arial;background:linear-gradient(180deg,#0b0f17,#071026);color:#e6eef6}
        .app{display:flex}
        .sidebar{width:88px}
        .main{flex:1;padding:24px}

        .card{background:linear-gradient(180deg,rgba(255,255,255,0.02),transparent);padding:18px;border-radius:var(--radius);box-shadow:0 10px 30px rgba(2,6,23,0.6);border:1px solid rgba(0,194,255,0.04)}
        h2{margin:0 0 8px;font-size:20px}
        .muted{color:var(--muted);margin-bottom:14px}

        label{display:block;color:var(--muted);font-weight:700;margin-bottom:6px}
        input,textarea{width:100%;padding:10px;border-radius:8px;border:1px solid rgba(255,255,255,0.03);background:transparent;color:#e6eef6;margin-bottom:14px}

        .btn-primary{background:linear-gradient(90deg,var(--neon),var(--neon-2));color:#071426;padding:10px 14px;border-radius:10px;border:none;font-weight:800}
        .back{display:inline-block;margin-top:12px;color:var(--muted);text-decoration:none}
    </style>
</head>
<body>

<div class="app">
    @include('partials.header')
    <div class="main">
        <div class="card">
            <h2>✏ Edit Produk</h2>
            <div class="muted">Perbarui data produk kemudian simpan</div>

            <form action="{{ route('products.update', $product->id) }}" method="POST">
                @csrf
                @method('PUT')

                <label>Nama Produk</label>
                <input type="text" name="name" value="{{ $product->name }}" required>

                <label>Harga Produk</label>
                <input type="number" name="price" value="{{ $product->price }}" required>

                <label>Stock</label>
                <input type="number" name="stock" value="{{ $product->stock }}" required>

                <label>Toko</label>
                <select name="store_id" style="width:100%;padding:10px;border-radius:8px;border:1px solid rgba(255,255,255,0.03);background:transparent;color:#e6eef6;margin-bottom:14px">
                    <option value="">-- Pilih Toko (opsional) --</option>
                    @foreach($stores as $s)
                        <option value="{{ $s->id }}" {{ $product->store_id == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                    @endforeach
                </select>

                <button type="submit" class="btn-primary">Update Produk</button>
            </form>

            <a href="{{ route('products.index') }}" class="back">← Kembali ke Daftar Produk</a>
        </div>
    </div>
</div>

</body>
</html>