<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('furniture.name'))</title>
</head>
<body style="margin:0;padding:0;background:#f4f4f5;font-family:Segoe UI,system-ui,sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f4f5;padding:32px 16px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,0.06);">
                    <tr>
                        <td style="background:linear-gradient(135deg,#ff7a18,#ff4d00);padding:24px 32px;">
                            <h1 style="margin:0;color:#fff;font-size:22px;">{{ config('furniture.name') }}</h1>
                            <p style="margin:6px 0 0;color:rgba(255,255,255,0.9);font-size:14px;">{{ config('furniture.tagline') }}</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px;">
                            @yield('content')
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:20px 32px;background:#faf9f7;border-top:1px solid #eee;font-size:13px;color:#6b7280;">
                            {{ config('furniture.address') }}<br>
                            {{ config('furniture.phone') }} ·
                            <a href="mailto:{{ config('furniture.email') }}" style="color:#ff4d00;">{{ config('furniture.email') }}</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
