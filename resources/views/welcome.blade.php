<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>بخدمتك — إعلان المنصة</title>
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
            line-height: 1.45;
        }

        .page-center {
            height: 100dvh;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 14px 16px;
        }

        .ad-card {
            width: 100%;
            max-width: 820px;
            max-height: 100%;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 18px 20px;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.07);
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .badge {
            display: inline-block;
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
            font-size: 12px;
            font-weight: 700;
            padding: 3px 12px;
            border-radius: 999px;
        }

        .ad-title {
            margin: 0;
            font-size: clamp(20px, 2.8vw, 26px);
            font-weight: 800;
            color: #0f172a;
        }

        .ad-subtitle {
            margin: 0;
            max-width: 620px;
            font-size: clamp(13px, 1.5vw, 14px);
            color: #475569;
        }

        .video-wrapper {
            width: 100%;
            max-width: 680px;
            background: #090d16;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #1e293b;
        }

        .video-wrapper video {
            display: block;
            width: 100%;
            height: clamp(190px, 42dvh, 360px);
            object-fit: contain;
            margin: 0 auto;
            background: #000000;
        }

        .crafts-bar {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 6px;
            max-width: 740px;
        }

        .craft-pill {
            font-size: 11.5px;
            font-weight: 600;
            background: #f1f5f9;
            color: #334155;
            border: 1px solid #e2e8f0;
            padding: 3px 10px;
            border-radius: 999px;
        }

        .ad-footer {
            margin: 0;
            font-size: 12.5px;
            font-weight: 600;
            color: #64748b;
        }

        @media (max-width: 600px) {
            .ad-card {
                padding: 14px 12px;
                border-radius: 14px;
                gap: 8px;
            }

            .video-wrapper video {
                height: clamp(170px, 34dvh, 260px);
            }
        }
    </style>
</head>
<body>
    <main class="page-center">
        <section class="ad-card" aria-label="إعلان منصة بخدمتك">
            <span class="badge">تواصل مباشر بدون وسيط</span>
            <h1 class="ad-title">منصة بخدمتك</h1>
            <p class="ad-subtitle">
                ابحث عن الحرفي المتاح في منطقتك وتواصل معه مباشرة لبناء أو صيانة بيتك ومشروعك بسهولة وسرعة.
            </p>

            <div class="video-wrapper">
                <video controls preload="metadata" playsinline>
                    <source src="{{ asset('videos/promo-bakhdmatak.mp4') }}" type="video/mp4">
                    متصفحك لا يدعم تشغيل الفيديو المباشر.
                </video>
            </div>

            <div class="crafts-bar">
                <span class="craft-pill">كهربائي منزل</span>
                <span class="craft-pill">صحية</span>
                <span class="craft-pill">طيان</span>
                <span class="craft-pill">معمرجي</span>
                <span class="craft-pill">معلم سيراميك و رخام</span>
                <span class="craft-pill">معلم جبسون بورد</span>
                <span class="craft-pill">كهربائي طاقة شمسية</span>
            </div>

            <p class="ad-footer">
                بخدمتك — أسرع وأقرب لبيتك
            </p>
        </section>
    </main>
</body>
</html>