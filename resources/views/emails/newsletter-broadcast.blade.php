<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $broadcastSubject }}</title>
    <style>
        html, body { margin: 0; padding: 0; background: #f3f4f6; }
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; line-height: 1.6; color: #0f172a; }
        a { color: #2563eb; text-decoration: none; }
        .wrap { width: 100%; background: #f3f4f6; padding: 32px 12px; }
        .card { width: 100%; max-width: 640px; margin: 0 auto; background: #ffffff; border-radius: 18px; overflow: hidden; border: 1px solid #e5e7eb; box-shadow: 0 20px 40px rgba(15, 23, 42, 0.08); }
        .top { padding: 28px 28px 20px; background: radial-gradient(1200px 300px at 20% 0%, rgba(59,130,246,0.28), rgba(255,255,255,0)), linear-gradient(135deg, #0f172a, #111827); color: #ffffff; }
        .brand { font-size: 16px; letter-spacing: 0.2px; font-weight: 700; }
        .brand span { color: #60a5fa; }
        .subject { margin: 14px 0 0; font-size: 24px; line-height: 1.25; font-weight: 800; letter-spacing: -0.5px; }
        .meta { margin: 10px 0 0; font-size: 13px; color: rgba(255,255,255,0.72); }
        .content { padding: 26px 28px 10px; font-size: 15px; color: #0f172a; }
        .content p { margin: 0 0 14px; }
        .content .body { color: #0f172a; }
        .cta { padding: 18px 28px 26px; }
        .cta-inner { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 16px; padding: 18px 18px; }
        .cta-title { margin: 0; font-size: 14px; font-weight: 800; color: #0f172a; }
        .cta-sub { margin: 6px 0 0; font-size: 13px; color: #475569; }
        .btn { display: inline-block; padding: 11px 16px; border-radius: 999px; background: #2563eb; color: #ffffff !important; font-size: 13px; font-weight: 800; letter-spacing: 0.2px; }
        .btn-secondary { background: #0f172a; }
        .footer { padding: 20px 28px 26px; border-top: 1px solid #eef2f7; font-size: 12px; color: #64748b; }
        .footer p { margin: 0 0 10px; }
        .muted { color: #94a3b8; }
        @media (max-width: 640px) {
            .wrap { padding: 18px 10px; }
            .top, .content, .cta, .footer { padding-left: 18px; padding-right: 18px; }
            .subject { font-size: 20px; }
        }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="card" role="article" aria-roledescription="email">
            <div class="top">
                <div class="brand">QFS-<span>DailyNews</span></div>
                <h1 class="subject">{{ $broadcastSubject }}</h1>
                <div class="meta">A quick update from the team</div>
            </div>

            <div class="content">
                <div class="body">
                    {!! nl2br(e($broadcastContent)) !!}
                </div>
            </div>

            <div class="cta">
                <div class="cta-inner">
                    <p class="cta-title">Manage your subscription</p>
                    <p class="cta-sub">If you no longer want these updates, you can unsubscribe anytime.</p>
                    <div style="margin-top: 14px;">
                        <a class="btn btn-secondary" href="{{ $unsubscribeUrl }}" target="_blank" rel="noopener noreferrer">Unsubscribe</a>
                    </div>
                </div>
            </div>

            <div class="footer">
                <p>You received this email because you subscribed to QFS-DailyNews.</p>
                <p class="muted">&copy; {{ date('Y') }} QFS-DailyNews. All rights reserved.</p>
            </div>
        </div>
    </div>
</body>
</html>
