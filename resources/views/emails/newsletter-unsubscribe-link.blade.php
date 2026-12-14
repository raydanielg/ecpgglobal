<!DOCTYPE html>
<html>
<body style="font-family: sans-serif; color: #08234F; line-height: 1.6;">
    <h2 style="margin-bottom: 4px;">Unsubscribe request</h2>
    <p style="margin-top: 0; color: #666;">ECPG GLOBAL — Corporate Updates</p>

    <p>We received a request to unsubscribe {{ $subscriber->email }} from ECPG GLOBAL corporate updates.</p>
    <p>
        <a href="{{ $unsubscribeUrl }}" style="display: inline-block; background: #FF7900; color: #ffffff; padding: 10px 22px; border-radius: 6px; text-decoration: none; font-weight: 600;">Confirm Unsubscribe</a>
    </p>

    <p style="margin-top: 28px; font-size: 12px; color: #999;">
        If you did not request this, you can safely ignore this email — your subscription will remain active.
    </p>
</body>
</html>
