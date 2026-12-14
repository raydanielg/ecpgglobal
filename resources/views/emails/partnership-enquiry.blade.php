<!DOCTYPE html>
<html>
<body style="font-family: sans-serif; color: #08234F; line-height: 1.6;">
    <h2 style="margin-bottom: 4px;">New Partnership Enquiry</h2>
    <p style="margin-top: 0; color: #666;">ECPG GLOBAL — website enquiry #{{ $enquiry->id }}</p>

    <table style="border-collapse: collapse; margin-top: 16px;">
        <tr><td style="padding: 6px 16px 6px 0; color: #666;">Full Name</td><td><strong>{{ $enquiry->full_name }}</strong></td></tr>
        <tr><td style="padding: 6px 16px 6px 0; color: #666;">Company</td><td>{{ $enquiry->company_name }}</td></tr>
        <tr><td style="padding: 6px 16px 6px 0; color: #666;">Position</td><td>{{ $enquiry->position ?: '—' }}</td></tr>
        <tr><td style="padding: 6px 16px 6px 0; color: #666;">Country</td><td>{{ $enquiry->country }}</td></tr>
        <tr><td style="padding: 6px 16px 6px 0; color: #666;">Email</td><td><a href="mailto:{{ $enquiry->email }}">{{ $enquiry->email }}</a></td></tr>
        <tr><td style="padding: 6px 16px 6px 0; color: #666;">Telephone</td><td>{{ $enquiry->phone }}</td></tr>
        <tr><td style="padding: 6px 16px 6px 0; color: #666;">Area of Interest</td><td><strong>{{ $enquiry->interest }}</strong></td></tr>
    </table>

    <h3 style="margin-top: 24px;">Message</h3>
    <p style="white-space: pre-wrap; background: #f5f6f8; padding: 16px; border-radius: 6px;">{{ $enquiry->message }}</p>

    <p style="margin-top: 24px; font-size: 12px; color: #999;">
        Submitted {{ $enquiry->created_at->toDayDateTimeString() }} · IP {{ $enquiry->ip_address }}
    </p>
</body>
</html>
