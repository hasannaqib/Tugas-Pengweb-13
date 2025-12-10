<style>
    :root{
        --bg-900:#0b0f17;
        --bg-800:#0f1724;
        --card:#0f1724;
        --muted:#9aa6b2;
        --neon:#00c2ff;
        --neon-2:#3dd3ff;
        --radius:12px;
    }

    html,body{height:100%;margin:0;font-family:Inter,Segoe UI,Roboto,Arial;background:linear-gradient(180deg,var(--bg-900),#071026);color:#e6eef6}

    .site-header{display:flex;align-items:center;justify-content:space-between;padding:12px 24px;background:linear-gradient(90deg,var(--bg-800),rgba(0,0,0,0.18));border-bottom:1px solid rgba(255,255,255,0.03);position:fixed;top:0;left:0;right:0;z-index:100}
    .site-header .brand{display:flex;align-items:center;gap:12px}
    .site-header .brand .logo{width:44px;height:44px;border-radius:10px;background:linear-gradient(135deg,var(--neon),var(--neon-2));display:flex;align-items:center;justify-content:center;color:#071426;font-weight:800}
    .site-header .main-nav{display:flex;gap:18px;align-items:center}
    .site-header .main-nav a{color:var(--muted);text-decoration:none;font-weight:700;padding:8px 12px;border-radius:8px}
    .site-header .main-nav a.active{color:var(--neon);background:linear-gradient(90deg,rgba(0,194,255,0.06),rgba(61,211,255,0.03));box-shadow:0 6px 18px rgba(0,194,255,0.03)}

    /* ensure main content sits below fixed header */
    .main{padding-top:76px}

    /* reusable components */
    .card{background:linear-gradient(180deg,rgba(255,255,255,0.018),rgba(255,255,255,0.01));padding:18px;border-radius:var(--radius);box-shadow:0 10px 30px rgba(2,6,23,0.6);border:1px solid rgba(255,255,255,0.02)}
    .muted{color:var(--muted)}
    .btn-primary{background:linear-gradient(90deg,var(--neon),var(--neon-2));color:#071426;padding:8px 12px;border-radius:8px;text-decoration:none;font-weight:800}
    .btn-ghost{background:transparent;border:1px solid rgba(255,255,255,0.04);color:var(--muted);padding:8px 12px;border-radius:8px;text-decoration:none}
    table{width:100%;border-collapse:collapse;color:#dbeafe}
    th,td{padding:12px;text-align:left;border-bottom:1px dashed rgba(255,255,255,0.02)}
    th{color:var(--muted);font-weight:700;font-size:13px}

    @media(max-width:600px){.site-header{padding:10px}.site-header .main-nav a{padding:6px 8px}.main{padding-top:88px}}
</style>

<header class="site-header">
    <div class="brand">
        <div class="logo">P</div>
        <div style="font-weight:800;color:#e6eef6">Pengwebb</div>
    </div>

    <nav class="main-nav" aria-label="Main Navigation">
        <a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="/products" class="{{ request()->is('products*') ? 'active' : '' }}">Produk</a>
        <a href="/stores" class="{{ request()->is('stores*') ? 'active' : '' }}">Toko</a>
        <a href="/stocks" class="{{ request()->is('stocks*') ? 'active' : '' }}">Stok</a>
        <a href="/logout">Logout</a>
    </nav>
</header>
