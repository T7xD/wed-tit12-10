<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#dff5f1">
    <title>@yield('title', 'สุขสันต์วันคริสต์มาส')</title>
    <link rel="stylesheet" href="{{ asset('css/christmas.css') }}">
</head>
<body>
    <div class="snowfall" aria-hidden="true"></div>
    <div class="winter-page">
        <header class="site-header">
            <a class="brand" href="{{ route('card.index') }}" aria-label="กลับไปหน้าสร้างการ์ด">
                <span class="brand-mark" aria-hidden="true">✦</span>
                <span class="brand-copy">
                    <strong>Winter Wishes</strong>
                    <small>เทศกาลแห่งความสุข</small>
                </span>
            </a>
            <span class="season-note"><span aria-hidden="true">❄</span> คริสต์มาสนี้ ส่งความสุขถึงกัน</span>
        </header>

        <main class="content-shell">
            @yield('content')
        </main>

        <footer class="site-footer">ขอให้ฤดูหนาวนี้เต็มไปด้วยรอยยิ้มและความอบอุ่น</footer>
    </div>
</body>
</html>