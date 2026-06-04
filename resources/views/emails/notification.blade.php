<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $subject ?? 'Notification' }}</title>
    <!-- Most email clients ignore <style>, so keep critical styles inline below -->
    <meta name="viewport" content="width=device-width, initial-scale=1" />
</head>
<body style="margin:0;padding:0;background:#f3f4f6;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f3f4f6;">
    <tr>
        <td align="center" style="padding:24px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:620px;background:#ffffff;border-radius:8px;box-shadow:0 1px 3px rgba(0,0,0,.06);">
                <tr>
                    <td style="padding:24px 28px 8px 28px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Helvetica Neue', Arial, 'Noto Sans', 'Apple Color Emoji','Segoe UI Emoji','Segoe UI Symbol';">
                        <h1 style="margin:0 0 8px 0;font-size:20px;line-height:1.3;color:#111827;">
                            {{ $title ?? 'Heads up!' }}
                        </h1>
                        @isset($intro)
                            <p style="margin:0 0 16px 0;font-size:14px;line-height:1.6;color:#374151;">
                                {!! nl2br(e($intro)) !!}
                            </p>
                        @endisset

                        @isset($snippet)
                            <p style="margin:0 0 6px 0;font-size:13px;line-height:1.6;color:#6b7280;">Snippet:</p>
                            <pre style="background:#f6f8fa;padding:12px;border-radius:6px;white-space:pre-wrap;word-wrap:break-word;overflow:auto;margin:0 0 16px 0;
                           font-family: ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,'Liberation Mono','Courier New',monospace; font-size:12px; line-height:1.55;">
                                <code>{{ $snippet }}</code>
                          </pre>
                        @endisset

                        @isset($body)
                            <p style="margin:0 0 16px 0;font-size:14px;line-height:1.6;color:#374151;">
                                {!! nl2br(e($body)) !!}
                            </p>
                        @endisset

                        @isset($actionUrl)
                            <div style="margin:24px 0 8px 0;">
                                <a href="{{ $actionUrl }}"
                                   style="display:inline-block;background:#111827;color:#ffffff;text-decoration:none;padding:10px 16px;border-radius:8px;font-size:14px;">
                                    {{ $actionText ?? 'Open' }}
                                </a>
                            </div>
                        @endisset

                        <p style="margin:24px 0 0 0;font-size:12px;line-height:1.6;color:#9ca3af;">
                            — {{ $appName ?? config('app.name') }}
                        </p>
                    </td>
                </tr>

                @isset($footer)
                    <tr>
                        <td style="padding:0 28px 24px 28px;font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Helvetica Neue', Arial;">
                            <hr style="border:none;border-top:1px solid #e5e7eb;margin:16px 0;">
                            <p style="margin:0;font-size:11px;line-height:1.6;color:#9ca3af;">
                                {{ $footer }}
                            </p>
                        </td>
                    </tr>
                @endisset
            </table>
        </td>
    </tr>
</table>
</body>
</html>
