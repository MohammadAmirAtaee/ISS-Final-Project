<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>چاپ تذکره {{ $participantName }}</title>
    <style>
        body { margin: 24px; color: #17212b; font-family: Tahoma, sans-serif; }
        .toolbar { display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; }
        .images { display:grid; grid-template-columns:repeat(auto-fit,minmax(320px,1fr)); gap:18px; }
        figure { margin:0; break-inside:avoid; }
        figcaption { margin-bottom:8px; font-weight:700; }
        img { width:100%; max-height:75vh; object-fit:contain; border:1px solid #ddd; }
        button, a { padding:10px 16px; border:0; border-radius:6px; background:#10263a; color:white; text-decoration:none; cursor:pointer; }
        @media print { body { margin:0; } .toolbar { display:none; } .images { display:block; } figure { page-break-after:always; } img { max-height:92vh; border:0; } }
    </style>
</head>
<body>
    <div class="toolbar">
        <div><strong>{{ $participantRole }}</strong> — {{ $participantName }}</div>
        <button type="button" onclick="window.print()">چاپ تذکره</button>
    </div>
    <main class="images">
        @foreach ($images as $image)
            <figure>
                <figcaption>{{ $image['label'] }}</figcaption>
                <img src="{{ $image['url'] }}" alt="{{ $image['label'] }} {{ $participantName }}">
            </figure>
        @endforeach
    </main>
</body>
</html>
