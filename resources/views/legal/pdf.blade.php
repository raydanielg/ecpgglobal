<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $policy->title }} — ECPG GLOBAL</title>
    <style>
        @page { margin: 22mm 18mm; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10.5pt; color: #333; line-height: 1.55; }
        .brand { border-bottom: 3px solid #FF7900; padding-bottom: 14px; margin-bottom: 22px; }
        .brand h1 { color: #08234F; font-size: 22pt; margin: 0 0 4px; font-weight: 600; }
        .brand .cat { color: #FF7900; font-size: 8pt; letter-spacing: 2px; text-transform: uppercase; margin: 0 0 8px; }
        .brand .meta { color: #777; font-size: 8.5pt; margin: 6px 0 0; }
        .intro { color: #555; margin-bottom: 20px; }
        h2 { color: #08234F; font-size: 13pt; margin: 20px 0 8px; font-weight: 600; }
        h2 .num { color: #FF7900; font-size: 9pt; margin-right: 6px; font-weight: normal; }
        h3 { color: #08234F; font-size: 11pt; margin: 14px 0 6px; }
        p { margin: 0 0 9px; }
        ul { margin: 0 0 9px 16px; padding: 0; }
        li { margin-bottom: 4px; }
        a { color: #08234F; }
        .footer-note { margin-top: 30px; padding-top: 12px; border-top: 1px solid #ddd; color: #999; font-size: 8pt; }
    </style>
</head>
<body>
    <div class="brand">
        <p class="cat">ECPG GLOBAL — {{ $policy->category }}</p>
        <h1>{{ $policy->title }}</h1>
        <p class="meta">
            E-Commerce, Courier and Postal Gateway · Simplifying Cross-Border Trade.
            @if ($policy->last_reviewed_at ?? $policy->updated_at)
                <br>Last updated: {{ ($policy->last_reviewed_at ?? $policy->updated_at)->format('d F Y') }}
            @endif
        </p>
    </div>

    @if ($policy->intro)
        <p class="intro"><em>{{ $policy->intro }}</em></p>
    @endif

    @foreach ($sections as $i => $section)
        <h2><span class="num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>{{ $section['heading'] }}</h2>
        {!! $section['html'] !!}
    @endforeach

    <p class="footer-note">
        &copy; {{ date('Y') }} ECPG GLOBAL — Xerin Logistics Limited, within Xerin Group Limited ·
        info@ecpgglobal.com · www.ecpgglobal.com · This document is subject to corporate legal review.
    </p>
</body>
</html>
