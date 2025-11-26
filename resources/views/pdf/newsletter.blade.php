<!doctype html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="utf-8">
  <style>
    @font-face {
      font-family: 'DejaVuSans';
      src: local('DejaVu Sans'), local('DejaVuSans');
    }
    body { font-family: DejaVuSans, sans-serif; direction: rtl; line-height:1.5; font-size:14px; color:#222; }
    .header { text-align: center; margin-bottom: 14px; }
    .logo { max-height:56px; display:block; margin:0 auto 8px; }
    .title { font-size:20px; font-weight:700; margin-bottom:4px; }
    .variant { font-size:12px; color:#666; margin-bottom:12px; }
    .post { margin-bottom: 18px; border-bottom:1px solid #eee; padding-bottom:10px; }
    .post h2 { font-size:16px; margin-bottom:8px; }
    .cta { background:#007bff; color:white; padding:10px; text-align:center; margin:18px 0; display:block; text-decoration:none; border-radius:4px; }
    .footer { font-size:12px; color:#666; margin-top:18px; text-align:center; }
    .footer .row { display:flex; align-items:center; justify-content:center; gap:10px; }
    .unsubscribe { font-size:11px; color:#333; }
    .qr { width:80px; height:80px; }
  </style>
</head>
<body>
  <div class="header">
    {{-- logoLocalPath is a local path provided by the system --}}
    <img src="{{ $logoLocalPath }}" alt="logo" class="logo" />
    <div class="title">{{ $title }}</div>
    <div class="variant">version {{ $variant }}</div>
  </div>

  @foreach($posts as $p)
    <div class="post">
      <h2>{{ $p['title'] }}</h2>
      <div>{!! nl2br(e($p['body'])) !!}</div>
    </div>
  @endforeach

  <div>
    <a href="{{ $cta['url'] }}" class="cta">{{ $cta['text'] }}</a>
  </div>

  <div class="footer">
    <div class="row">
      <div><img src={{$qr}} alt="QR" class="qr" /></div>
      <div class="unsubscribe">
       Scan to unsubscribe or visit the link below:<br/>
        <a href="{{ $unsubscribeUrl }}">{{ $unsubscribeUrl }}</a>
      </div>
    </div>

    <div style="margin-top:10px;">© {{ date('Y') }} Example Company</div>
  </div>
</body>
</html>
