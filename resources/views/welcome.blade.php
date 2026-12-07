<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>بخدمتك</title>
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            height: 100dvh;
            width: 100%;
            overflow: hidden;
            background-color: #f8fafc;
            color: #0f172a;
            font-family: system-ui, -apple-system, "Segoe UI", Tahoma, Arial, sans-serif;
        }

        .screen {
            height: 100dvh;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 16px;
            padding: 16px;
        }

        .title {
            margin: 0;
            font-size: clamp(22px, 3vw, 30px);
            font-weight: 800;
            text-align: center;
        }

        .video-box {
            width: 100%;
            max-width: 860px;
            background: #000000;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12);
        }

        .video-box video {
            display: block;
            width: 100%;
            height: clamp(240px, 60dvh, 520px);
            object-fit: contain;
            margin: 0 auto;
            background: #000000;
        }

        .site-link {
            font-size: clamp(14px, 1.8vw, 17px);
            font-weight: 700;
            color: #0f172a;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 999px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .site-link:hover {
            background: #fef3c7;
            border-color: #f59e0b;
        }
    </style>
</head>
<body>
    <main class="screen">
        <h1 class="title">منصة بخدمتك</h1>

        <div class="video-box">
            <video controls preload="metadata" playsinline>
                <source src="{{ asset('videos/promo-bakhdmatak.mp4') }}" type="video/mp4">
                متصفحك لا يدعم تشغيل الفيديو المباشر.
            </video>
        </div>

        <a
            class="site-link"
            href="https://warsha-web.zaheralmattrud.workers.dev/"
            target="_blank"
            rel="noopener noreferrer"
        >
            https://warsha-web.zaheralmattrud.workers.dev/
        </a>
    </main>
</body>
</html>