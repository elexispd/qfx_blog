<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $newsletter->subject }}</title>
    <style>
        html, body { margin: 0; padding: 0; background: #f6f7fb; }
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; color: #111827; line-height: 1.6; }
        a { color: #0f172a; text-decoration: underline; }
        .wrap { width: 100%; padding: 28px 12px; background: #f6f7fb; }
        .card { width: 100%; max-width: 680px; margin: 0 auto; background: #ffffff; border: 1px solid #e5e7eb; border-radius: 14px; overflow: hidden; }
        .header { padding: 22px 26px; border-bottom: 1px solid #eef2f7; }
        .brand { font-size: 14px; font-weight: 800; letter-spacing: 0.2px; color: #0f172a; }
        .subject { margin: 10px 0 0; font-size: 22px; line-height: 1.25; font-weight: 800; letter-spacing: -0.4px; color: #111827; }
        .rule { height: 3px; background: #111827; }
        .content { padding: 24px 26px 10px; font-size: 15px; color: #111827; }
        .content h1, .content h2, .content h3 { color: #0f172a; margin: 18px 0 10px; }
        .content p { margin: 0 0 14px; }
        .content img { max-width: 100%; height: auto; border-radius: 10px; }
        .footer { padding: 18px 26px 22px; border-top: 1px solid #eef2f7; font-size: 12px; color: #6b7280; }
        .footer p { margin: 0 0 10px; }
        .btn { display: inline-block; padding: 10px 14px; border-radius: 999px; background: #111827; color: #ffffff !important; text-decoration: none; font-weight: 800; font-size: 12px; letter-spacing: 0.2px; }
        @media (max-width: 680px) {
            .wrap { padding: 16px 10px; }
            .header, .content, .footer { padding-left: 18px; padding-right: 18px; }
            .subject { font-size: 20px; }
        }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="card" role="article" aria-roledescription="email">
            <div class="rule"></div>
            <div class="header">
                <div class="brand">QFS-DailyNews</div>
                <h1 class="subject">{{ $newsletter->subject }}</h1>
            </div>

            <div class="content">
                {!! $newsletter->content !!}
            </div>

            <div class="footer">
                <p>Thank you for reading QFS-DailyNews.</p>
                <p>If you no longer want these emails, you can unsubscribe here:</p>
                <p><a class="btn" href="{{ $unsubscribeUrl }}" target="_blank" rel="noopener noreferrer">Unsubscribe</a></p>
                <p>&copy; {{ date('Y') }} QFS-DailyNews. All rights reserved.</p>
            </div>
        </div>
    </div>
</body>
</html>

