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
            min-height: 100vh;
            width: 100%;
            background-color: #f8fafc;
            color: #0f172a;
            font-family: system-ui, -apple-system, "Segoe UI", Tahoma, Arial, sans-serif;
            line-height: 1.6;
        }

        .page-center {
            min-height: 100vh;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }

        .ad-card {
            width: 100%;
            max-width: 780px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 28px 24px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08);
            text-align: center;
        }

        .badge {
            display: inline-block;
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
            font-size: 13px;
            font-weight: 700;
            padding: 5px 14px;
            border-radius: 999px;
            margin-bottom: 12px;
        }

        .ad-title {
            margin: 0 0 8px;
            font-size: 28px;
            font-weight: 800;
            color: #0f172a;
        }

        .ad-subtitle {
            margin: 0 auto 22px;
            max-width: 600px;
            font-size: 15px;
            color: #475569;
        }

        .video-wrapper {
            width: 100%;
            background: #090d16;
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid #1e293b;
        }

        .video-wrapper video {
            display: block;
            width: 100%;
            max-height: 440px;
            margin: 0 auto;
            background: #000000;
        }

        .crafts-bar {
            margin-top: 18px;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 8px;
        }

        .craft-pill {
            font-size: 12px;
            font-weight: 600;
            background: #f1f5f9;
            color: #334155;
            border: 1px solid #e2e8f0;
            padding: 5px 11px;
            border-radius: 999px;
        }

        .ad-footer {
            margin-top: 20px;
            font-size: 13px;
            color: #64748b;
        }

        @media (max-width: 600px) {
            .ad-card {
                padding: 20px 16px;
                border-radius: 16px;
            }

            .ad-title {
                font-size: 22px;
            }

            .ad-subtitle {
                font-size: 14px;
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