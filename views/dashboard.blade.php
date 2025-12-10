<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Dashboard — Pengwebb</title>
    <style>
        :root{
            --bg-900:#0b0f17;
            --bg-800:#0f1724;
            --card:#0f1724;
            --muted:#9aa6b2;
            --neon:#00c2ff; /* neon blue */
            --neon-2:#3dd3ff;
            --accent:#0ea5e9;
            --radius:14px;
            --glass: rgba(255,255,255,0.03);
            --shadow: 0 10px 30px rgba(2,6,23,0.6);
        }

        *{box-sizing:border-box}
        html,body{height:100%;margin:0;font-family:Inter,Segoe UI,Roboto,Arial;background:linear-gradient(180deg,var(--bg-900),#071026);color:#e6eef6}

        /* LAYOUT */
        .app{display:flex;min-height:100vh}
        .sidebar{width:88px;background:linear-gradient(180deg,rgba(255,255,255,0.02),rgba(255,255,255,0.01));border-right:1px solid rgba(255,255,255,0.03);display:flex;flex-direction:column;align-items:center;padding:18px 8px;gap:14px}
        .logo{width:54px;height:54px;border-radius:12px;background:linear-gradient(135deg,var(--neon),var(--neon-2));display:flex;align-items:center;justify-content:center;color:#071026;font-weight:800;font-size:20px;box-shadow:0 8px 30px rgba(3,7,18,0.6)}
        .nav-btn{width:60px;height:48px;border-radius:10px;display:flex;align-items:center;justify-content:center;color:var(--muted);text-decoration:none;font-weight:700}
        .nav-btn.active{background:linear-gradient(180deg,rgba(0,194,255,0.08),rgba(61,211,255,0.03));color:var(--neon);box-shadow:0 6px 18px rgba(0,194,255,0.06)}
        .nav-btn:hover{color:var(--neon);transform:translateY(-4px)}

        .main{flex:1;padding:26px 32px}
        .topbar{display:flex;justify-content:space-between;align-items:center;gap:18px}
        .search{flex:1;max-width:520px;background:var(--card);padding:10px 14px;border-radius:10px;border:1px solid rgba(255,255,255,0.02);display:flex;align-items:center;gap:10px}
        .search input{background:transparent;border:0;outline:none;color:var(--neon);width:100%}
        .user{display:flex;align-items:center;gap:12px}
        .user .name{font-weight:700}

        /* HERO */
        .hero{margin-top:20px;background:linear-gradient(180deg,rgba(255,255,255,0.02),rgba(255,255,255,0.01));padding:22px;border-radius:var(--radius);display:flex;align-items:center;justify-content:space-between;box-shadow:var(--shadow);border:1px solid rgba(0,194,255,0.06)}
        .hero-left{display:flex;gap:18px;align-items:center}
        .avatar{width:76px;height:76px;border-radius:12px;background:linear-gradient(135deg,var(--neon),var(--neon-2));display:flex;align-items:center;justify-content:center;color:#021426;font-weight:800;font-size:24px}
        .hero-left h2{margin:0;font-size:20px}
        .hero-left p{margin:6px 0 0;color:var(--muted)}

        .hero-actions{display:flex;gap:10px}
        .btn{padding:10px 14px;border-radius:10px;text-decoration:none;font-weight:700;display:inline-flex;align-items:center;gap:10px}
        .btn-primary{background:linear-gradient(90deg,var(--neon),var(--neon-2));color:#071426;box-shadow:0 8px 30px rgba(0,194,255,0.12)}
        .btn-ghost{background:transparent;border:1px solid rgba(255,255,255,0.04);color:var(--muted)}

        /* GRID CARDS */
        .grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;margin-top:20px}
        .card{background:linear-gradient(180deg,rgba(255,255,255,0.018),rgba(255,255,255,0.01));padding:18px;border-radius:12px;border:1px solid rgba(255,255,255,0.02);box-shadow:0 10px 30px rgba(2,6,23,0.6)}
        .card h4{margin:0 0 6px;color:var(--muted);font-weight:600}
        .card .value{font-size:26px;color:var(--neon);font-weight:800}

        /* TABLE */
        .table{margin-top:18px;background:linear-gradient(180deg,rgba(255,255,255,0.01),transparent);padding:14px;border-radius:12px;border:1px solid rgba(255,255,255,0.02)}
        .table table{width:100%;border-collapse:collapse;color:#dbeafe}
        .table th, .table td{padding:12px;text-align:left;border-bottom:1px dashed rgba(255,255,255,0.02)}
        .table th{color:var(--muted);font-weight:700;font-size:13px}

        footer{margin-top:28px;color:var(--muted);font-size:13px;text-align:center}

        /* responsive */
        @media (max-width:980px){.grid{grid-template-columns:repeat(2,1fr)}.sidebar{display:none}.main{padding:18px}}
        @media (max-width:560px){.grid{grid-template-columns:1fr}.hero{flex-direction:column;align-items:flex-start}.avatar{width:60px;height:60px}}
    </style>
</head>
<body>

    <div class="app">

        @include('partials.header')

        <div class="main">
            <div class="topbar">
                <div class="search" role="search">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" style="opacity:.7"><path d="M21 21l-4.35-4.35" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <input type="search" placeholder="Cari produk, order, atau pengguna..." aria-label="Cari">
                </div>

                <div class="user">
                    <div style="text-align:right">
                        <div class="name">{{ auth()->user()?->nama ?? 'User' }}</div>
                        <div style="font-size:12px;color:var(--muted)">{{ auth()->user()?->email ?? '-' }}</div>
                    </div>
                </div>
            </div>

            <section class="hero">
                <div class="hero-left">
                    <div class="avatar">{{ strtoupper(substr(auth()->user()?->nama ?? 'U',0,1)) }}</div>
                    <div>
                        <h2>Halo, {{ auth()->user()?->nama ?? 'User' }}</h2>
                        <p>Selamat datang di panel admin. Tema: Dark Grey + Neon Blue. Kelola produk Anda dengan mudah.</p>
                    </div>
                </div>

                <div class="hero-actions">
                    <a href="/products" class="btn btn-primary">Kelola Produk</a>
                    <a href="/logout" class="btn btn-ghost">Logout</a>
                </div>
            </section>

            <section class="grid">
                <div class="card">
                    <h4>Total Produk</h4>
                    <div class="value">{{ $totalProducts ?? '—' }}</div>
                    <div style="color:var(--muted);margin-top:8px">Jumlah produk yang terdaftar</div>
                </div>

                <div class="card">
                    <h4>Pesanan Hari Ini</h4>
                    <div class="value">{{ $todayOrders ?? '—' }}</div>
                    <div style="color:var(--muted);margin-top:8px">Ringkasan pesanan terbaru</div>
                </div>

                <div class="card">
                    <h4>Status Akun</h4>
                    <div class="value">{{ auth()->user()?->email ? 'Aktif' : 'Belum Lengkap' }}</div>
                    <div style="color:var(--muted);margin-top:8px">Email: {{ auth()->user()?->email ?? '-' }}</div>
                </div>
            </section>

            <section class="table">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Stock</th>
                            <th>Toko</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($recentProducts) && $recentProducts->count())
                            @foreach($recentProducts as $p)
                                <tr>
                                    <td>{{ $p->name }}</td>
                                    <td>Rp {{ number_format($p->price,0,',','.') }}</td>
                                    <td>{{ $p->stock }}</td>
                                    <td>{{ $p->store?->name ?? '-' }}</td>
                                    <td>
                                        <a href="{{ route('products.edit', $p->id) }}" style="color:var(--neon);text-decoration:none;margin-right:8px">Edit</a>
                                        <form action="{{ route('products.destroy', $p->id) }}" method="POST" style="display:inline">
                                            @csrf
                                            @method('DELETE')
                                            <button style="background:transparent;border:0;color:#ff7b7b;cursor:pointer" onclick="return confirm('Yakin mau hapus?')">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="5" class="muted">Tidak ada produk terbaru</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </section>

            <footer>© {{ date('Y') }} Pengwebb — Dark Neon Admin</footer>
        </div>
    </div>

</body>
</html>
