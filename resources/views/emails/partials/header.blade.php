{{-- Email Header Partial --}}
{{-- $subtitle (string) - text shown below the hotel name --}}
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $subject ?? 'Casa Rafael' }}</title>
</head>
<body style="margin:0;padding:0;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background:#f5f6f8;color:#333;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#f5f6f8;padding:24px 0;">
  <tr><td align="center">
    <table width="600" cellpadding="0" cellspacing="0" style="background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.1);">

      {{-- Header --}}
      <tr>
        <td style="background:linear-gradient(135deg,#0d3d22,#2d7a4f);padding:32px 28px;text-align:center;">
          <h1 style="color:#fff;margin:0 0 6px;font-size:22px;font-weight:700;line-height:1.3;">Casa Rafael Business Inn and Events Place</h1>
          <p style="color:rgba(255,255,255,.85);margin:0 0 12px;font-size:14px;">{{ $subtitle ?? '' }}</p>
          <p style="color:rgba(255,255,255,.7);margin:0;font-size:12px;">
            📍 16 South Osmeña Avenue, Barangay Dadiangas South, General Santos, 9500
          </p>
          <p style="color:rgba(255,255,255,.7);margin:4px 0 0;font-size:12px;">
            📞 0943 063 0512 &nbsp;|&nbsp; ✉️ casarafael.gensan@gmail.com &nbsp;|&nbsp; 📘 facebook.com/casarafaelinn
          </p>
        </td>
      </tr>
