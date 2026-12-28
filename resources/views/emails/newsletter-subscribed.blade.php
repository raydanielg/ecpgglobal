<!DOCTYPE html>
<html>
<body style="font-family: sans-serif; color: #08234F; line-height: 1.6;">
    <h2 style="margin-bottom: 4px;">You're subscribed.</h2>
    <p style="margin-top: 0; color: #666;">ECPG GLOBAL — Corporate Updates</p>

    <p>Thank you for subscribing to corporate announcements, development updates and insights from ECPG GLOBAL.</p>
    <p style="color: #666; font-size: 14px;">E-Commerce, Courier and Postal Gateway · Simplifying Cross-Border Trade.</p>

    <p style="margin-top: 28px; font-size: 12px; color: #999;">
        You received this email because {{ $subscriber->email }} was subscribed at ecpgglobal.com.
        If this wasn't you, or you no longer wish to receive updates, you can
        <a href="{{ $unsubscribeUrl }}" style="color: #FF7900;">unsubscribe at any time</a>.
    </p>
</body>
</html>
