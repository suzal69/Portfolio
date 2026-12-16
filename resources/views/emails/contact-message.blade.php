<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>New contact message</title>
</head>
<body style="margin:0; padding:0; background-color:#faf8f5; color:#292524; font-family:Figtree, Arial, sans-serif;">
    <div style="max-width:600px; margin:0 auto; padding:32px 24px;">
        <div style="border-bottom:2px solid #9a6240; padding-bottom:12px; margin-bottom:20px;">
            <p style="margin:0; font-size:12px; letter-spacing:0.22em; text-transform:uppercase; color:#9a6240;">Sujal Sthapit · Portfolio</p>
            <h1 style="margin:8px 0 0; font-size:22px; color:#1c1917;">New contact message</h1>
        </div>

        <table role="presentation" style="width:100%; border-collapse:collapse; font-size:14px;">
            <tr>
                <td style="padding:6px 0; width:96px; color:#78716c;">From</td>
                <td style="padding:6px 0; font-weight:600;">{{ $contactMessage->name }} &lt;{{ $contactMessage->email }}&gt;</td>
            </tr>
            <tr>
                <td style="padding:6px 0; color:#78716c;">Subject</td>
                <td style="padding:6px 0; font-weight:600;">{{ $contactMessage->subject }}</td>
            </tr>
            <tr>
                <td style="padding:6px 0; color:#78716c;">Received</td>
                <td style="padding:6px 0;">{{ $contactMessage->created_at->format('M j, Y · H:i') }}</td>
            </tr>
        </table>

        <div style="margin-top:20px; padding:20px; background:#ffffff; border:1px solid #d8d0c3; border-left:4px solid #b47b56; border-radius:12px;">
            <p style="margin:0; font-size:14px; line-height:1.7; white-space:pre-line;">{{ $contactMessage->message }}</p>
        </div>

        <p style="margin-top:24px; font-size:12px; color:#78716c;">
            Reply directly to this email to answer {{ $contactMessage->name }}.
        </p>
    </div>
</body>
</html>
