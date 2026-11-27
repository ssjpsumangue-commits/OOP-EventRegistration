<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Certificate of Attendance — Seminarly</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <style>
        *{box-sizing:border-box}body{margin:0;background:#eef2f7;color:#182b47;font-family:Georgia,'Times New Roman',serif}.toolbar{display:flex;justify-content:center;gap:12px;padding:22px;font-family:Arial,sans-serif}.toolbar a,.toolbar button{border:0;border-radius:6px;padding:11px 16px;background:#193b69;color:#fff;font-size:14px;text-decoration:none;cursor:pointer}.toolbar a{background:#fff;color:#193b69;border:1px solid #cbd7e7}.certificate{position:relative;width:min(1100px,calc(100% - 40px));min-height:740px;margin:0 auto 36px;padding:64px;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;background:#fff;border:1px solid #d5dfeb;box-shadow:0 22px 60px #193b6918;outline:2px solid #193b69;outline-offset:-15px}.certificate:before,.certificate:after{content:'✦';position:absolute;color:#193b69;font-size:28px}.certificate:before{top:39px;left:45px}.certificate:after{bottom:39px;right:45px}.brand{font:700 13px Arial,sans-serif;letter-spacing:.22em;text-transform:uppercase;color:#193b69}.eyebrow{margin:37px 0 12px;color:#69809e;font:600 11px Arial,sans-serif;letter-spacing:.28em;text-transform:uppercase}.certificate h1{margin:0;color:#193b69;font-size:clamp(40px,6vw,66px);font-weight:400;letter-spacing:.04em}.intro{margin:22px 0 8px;color:#536982;font:16px Arial,sans-serif}.attendee{margin:8px 0 13px;padding:0 24px 9px;border-bottom:1px solid #bdcce0;color:#142d50;font-size:clamp(32px,5vw,52px);font-style:italic}.copy{max-width:700px;margin:6px auto;color:#536982;font:16px/1.8 Arial,sans-serif}.event{margin:8px auto 0;color:#193b69;font-size:clamp(22px,3vw,32px)}.meta{margin-top:12px;color:#6e8095;font:13px Arial,sans-serif}.thanks{margin-top:24px;color:#536982;font:italic 16px Arial,sans-serif}.signatures{width:min(720px,100%);display:grid;grid-template-columns:1fr 1fr;gap:60px;margin-top:56px}.signature{padding-top:10px;border-top:1px solid #8395aa;color:#193b69;font:600 14px Arial,sans-serif}.signature small{display:block;margin-top:5px;color:#8493a5;font:11px Arial,sans-serif}.code{position:absolute;bottom:39px;left:0;right:0;color:#8b9bad;font:10px Arial,sans-serif;letter-spacing:.12em}.print-hint{text-align:center;margin:0 0 30px;color:#61748c;font:12px Arial,sans-serif}
        @page{size:A4 landscape;margin:0}@media print{body{background:#fff}.toolbar,.print-hint{display:none}.certificate{width:297mm;height:210mm;min-height:0;margin:0;padding:18mm;border:0;outline:2px solid #193b69;outline-offset:-9mm;box-shadow:none;break-inside:avoid}.certificate:before{top:20mm;left:20mm}.certificate:after{bottom:20mm;right:20mm}.eyebrow{margin-top:24px}.signatures{margin-top:38px}.code{bottom:18mm}}
        @media(max-width:650px){.certificate{min-height:680px;padding:54px 28px}.signatures{gap:24px}.copy{font-size:14px}}
    </style>
</head>
<body>
    <div class="toolbar"><a href="{{ route('tickets.show',$ticket) }}">← Back to pass</a><button onclick="window.print()">Print / Save as PDF</button></div>
    <p class="print-hint">Choose “Save as PDF” in your browser’s print window to download a certificate.</p>
    <main class="certificate">
        <div class="brand">Seminarly · Room for curious minds</div>
        <p class="eyebrow">Certificate of</p>
        <h1>Attendance</h1>
        <p class="intro">This certificate is proudly presented to</p>
        <div class="attendee">{{ $ticket->registration->user->name }}</div>
        <p class="copy">In appreciation of your participation and for attending</p>
        <h2 class="event">{{ $ticket->registration->event->title }}</h2>
        <p class="meta">{{ $ticket->registration->event->start_date->format('F j, Y') }} · {{ $ticket->registration->event->venue }}</p>
        <p class="thanks">Thank you for sharing your time, curiosity, and ideas with us.</p>
        <div class="signatures">
            <div class="signature">{{ $ticket->attendance->staff->name }}<small>Event staff · Verified check-in</small></div>
            <div class="signature">Seminarly Team<small>Event organizer</small></div>
        </div>
        <div class="code">CERTIFICATE {{ $ticket->attendance->certificate->certificate_code }} · ISSUED {{ $ticket->attendance->certificate->issued_at->format('F j, Y') }}</div>
    </main>
</body>
</html>
