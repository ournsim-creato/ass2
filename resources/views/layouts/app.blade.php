<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>iPhone Shop</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: #f5f5f7;
            color: #111;
        }

        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; }
        a { color: inherit; text-decoration: none; }
        .container { width: min(1200px, calc(100% - 2rem)); margin: 0 auto; }
        header { background: #ffffff; border-bottom: 1px solid #e5e5ea; }
        header .container { display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: 1rem 0; }
        .brand { font-weight: 700; font-size: 1.2rem; letter-spacing: -.02em; }
        nav { display: flex; flex-wrap: wrap; gap: 1rem; }
        nav a { display: inline-flex; align-items: center; gap: .35rem; font-size: .96rem; padding: .5rem .75rem; border-radius: .75rem; transition: background .2s ease; }
        nav a:hover { background: #f3f3f5; }
        main { padding: 2rem 0; }
        .page-hero { background: linear-gradient(180deg, #111827 0%, #1f2937 100%); color: #fff; border-radius: 1.5rem; overflow: hidden; }
        .hero-inner { display: grid; gap: 1.5rem; padding: 2.5rem; }
        .hero-actions { display: flex; flex-wrap: wrap; gap: 1rem; }
        .btn { display: inline-flex; align-items: center; justify-content: center; font-weight: 600; border-radius: .85rem; padding: .95rem 1.5rem; border: 1px solid transparent; cursor: pointer; }
        .btn-primary { background: #111827; color: #fff; }
        .btn-secondary { background: #fff; color: #111827; }
        .section { background: #fff; border-radius: 1.25rem; padding: 1.75rem; margin-top: 1.75rem; box-shadow: 0 18px 45px rgba(15, 23, 42, .06); }
        .grid-3 { display: grid; grid-template-columns: repeat(1, minmax(0, 1fr)); gap: 1.5rem; }
        .card { border: 1px solid #e5e5ea; border-radius: 1.25rem; overflow: hidden; background: #fff; display: flex; flex-direction: column; }
        .card img { width: 100%; aspect-ratio: 4 / 3; object-fit: cover; }
        .card-body { padding: 1.25rem; display: flex; flex-direction: column; gap: .75rem; }
        .card-title { font-size: 1.05rem; font-weight: 700; margin: 0; }
        .card-text { color: #4b5563; margin: 0; line-height: 1.6; }
        .card-price { font-size: 1rem; font-weight: 700; }
        .footer { padding: 2rem 0 1rem; color: #6b7280; font-size: .94rem; }
        .badge { display: inline-flex; align-items: center; gap: .4rem; background: #f3f4f6; color: #111827; border-radius: .75rem; padding: .55rem .85rem; font-weight: 600; font-size: .85rem; }
        .page-subtitle { color: #6b7280; letter-spacing: .02em; text-transform: uppercase; font-size: .76rem; font-weight: 700; margin-bottom: .75rem; }
        .highlight { color: #2563eb; }
        .form-field { display: grid; gap: .5rem; }
        .input, .textarea { width: 100%; border: 1px solid #d1d5db; border-radius: .9rem; padding: .95rem 1rem; font-size: 1rem; }
        .textarea { min-height: 160px; resize: vertical; }
        .field-row { display: grid; gap: 1rem; grid-template-columns: repeat(1, minmax(0, 1fr)); }
        @media (min-width: 768px) {
            .hero-inner { grid-template-columns: repeat(2, minmax(0, 1fr)); align-items: center; }
            .grid-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .field-row { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
    </style>
</head>
<body>
    <header>
        @include('components.nav')
    </header>

    <main class="container">
        @yield('content')
    </main>

    <footer>
        @include('components.footer')
    </footer>
</body>
</html>
