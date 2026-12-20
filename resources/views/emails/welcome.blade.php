<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome to {{ config('app.name') }}</title>
</head>
<body style="margin: 0; background-color: #f1f5f9; color: #0f172a; font-family: Arial, sans-serif;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="padding: 40px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width: 560px; overflow: hidden; border-radius: 20px; background: #ffffff;">
                    <tr>
                        <td style="padding: 36px 32px; background: #312e81; color: #ffffff;">
                            <p style="margin: 0; font-size: 13px; font-weight: bold; letter-spacing: 2px; text-transform: uppercase;">{{ config('app.name') }}</p>
                            <h1 style="margin: 22px 0 0; font-size: 30px; line-height: 1.2;">Welcome, {{ $userName }}!</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 32px; font-size: 16px; line-height: 1.7;">
                            <p style="margin: 0 0 16px;">We’re glad you’re here. Your account is ready, and you can sign in whenever you’re ready to get started.</p>
                            <p style="margin: 0;">Thanks for joining {{ config('app.name') }}.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
