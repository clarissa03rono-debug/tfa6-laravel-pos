<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About - Point of Sale</title>
    <style>
        :root { --green:#18392f; --cream:#f3f4ec; --card:#fefef9; --line:#dfe3d6; --head:#e6ece0; --red:#c2410c; }
        * { box-sizing: border-box; }
        body { margin:0; background:var(--cream); color:var(--green); font-family: system-ui, sans-serif; }
        header { background:var(--green); }
        .bar, main { max-width:1100px; margin:0 auto; padding:0 1.5rem; }
        .bar { display:flex; justify-content:space-between; align-items:center; height:76px; color:#fff; }
        .brand { font-size:.7rem; letter-spacing:.08em; text-transform:uppercase; }
        nav a { color:#fff; text-decoration:none; padding:.6rem .9rem; border-radius:6px; font-size:.9rem; }
        nav a.active { background:rgba(255,255,255,.15); }
        main { padding-top:3.5rem; padding-bottom:3rem; }
        .eyebrow { color:var(--red); font-size:.75rem; font-weight:700; letter-spacing:.05em; text-transform:uppercase; }
        .title { display:flex; justify-content:space-between; align-items:flex-end; margin:.5rem 0 2rem; }
        h1 { font-family: Georgia, serif; font-weight:400; font-size:3rem; margin:0; }
        .count { font-size:.9rem; color:#4a5a52; }
        table { width:100%; border-collapse:collapse; background:var(--card); border:1px solid var(--line); border-radius:8px; overflow:hidden; }
        th { background:var(--head); text-align:left; font-size:.8rem; padding:1rem 1.2rem; }
        td { padding:1.1rem 1.2rem; border-top:1px solid var(--line); font-size:.9rem; }
        td a { color:var(--green); }
    </style>
</head>
<body>
    <header>
        <div class="bar">
            <span class="brand">Point of Sale</span>
            <nav>
            <a href="/">Home</a>
            <a href="/about" class="active">About</a>
            <a href="/customers">Customers</a>
            <a href="/users">Users</a>
            </nav>
        </div>
    </header>
    <main>
        <div class="eyebrow">About</div>
        <div class="title"><h1>About this app</h1></div>
        <p>A Laravel Point of Sale application for IT0049 (Web System Technologies). Customers and users are stored in a database and retrieved with Eloquent.</p>
        <p>Developed by <strong>Clarissa Rono</strong>.</p>
    </main>
</body>
</html>
