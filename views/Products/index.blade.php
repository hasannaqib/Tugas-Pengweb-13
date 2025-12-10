<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Daftar Produk — Pengwebb</title>
    <style>
        :root{--neon:#00c2ff;--neon-2:#3dd3ff;--muted:#9aa6b2;--card:#0f1724;--radius:12px}
        *{box-sizing:border-box}
        body{margin:0;font-family:Inter,Segoe UI,Roboto,Arial;background:linear-gradient(180deg,#0b0f17,#071026);color:#e6eef6}
        .app{display:flex}
        .sidebar{width:88px;padding:18px 8px}
        .main{flex:1;padding:24px}

        .top{display:flex;align-items:center;justify-content:space-between;gap:12px}
        .title{font-size:20px;font-weight:800}
        .small-links a{color:var(--muted);text-decoration:none;margin-left:12px}

        .card{background:linear-gradient(180deg,rgba(255,255,255,0.02),transparent);padding:18px;border-radius:var(--radius);box-shadow:0 10px 30px rgba(2,6,23,0.6);border:1px solid rgba(0,194,255,0.04);margin-top:18px}

        .actions{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px}
        .btn-primary{background:linear-gradient(90deg,var(--neon),var(--neon-2));color:#071426;padding:8px 12px;border-radius:8px;text-decoration:none;font-weight:800}
        .btn-ghost{background:transparent;border:1px solid rgba(255,255,255,0.04);color:var(--muted);padding:8px 12px;border-radius:8px;text-decoration:none}

        table{width:100%;border-collapse:collapse;margin-top:8px;color:#dbeafe}
        th,td{padding:12px;text-align:left;border-bottom:1px dashed rgba(255,255,255,0.02)}
        th{color:var(--muted);font-weight:700;font-size:13px}

        .muted{color:var(--muted);font-size:13px}
        .chip{display:inline-block;padding:6px 10px;border-radius:999px;background:rgba(255,255,255,0.02);color:var(--muted);font-weight:700}

        .btn-edit{background:#ffb020;color:#071426;padding:6px 10px;border-radius:8px;text-decoration:none;font-weight:700}
        .btn-delete{background:#ef4444;color:white;padding:6px 10px;border-radius:8px;border:none;cursor:pointer}

        @media(max-width:900px){.grid{display:block}}
    </style>
</head>
<body>

<div class="app">
    <div class="main">
        @include('partials.header')

        <div class="card">
            <div class="actions">
                <div class="muted">Total: <span class="chip">{{ $products->count() ?? '-' }}</span></div>
                <div>
                    <a href="{{ route('products.create') }}" class="btn-primary">+ Tambah Produk</a>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Stock</th>
                        <th>Toko</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $p)
                    <tr>
                        <td>{{ $p->name }}</td>
                        <td>Rp {{ number_format($p->price,0,',','.') }}</td>
                        <td>{{ $p->stock }}</td>
                        <td>{{ $p->store?->name ?? '-' }}</td>
                        <td>
                            <a href="{{ route('products.edit', $p->id) }}" class="btn-edit">Edit</a>
                            <form action="{{ route('products.destroy', $p->id) }}" method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn-delete" onclick="return confirm('Yakin mau hapus?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="muted">Tidak ada produk</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>