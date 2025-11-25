<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $artikel->judul }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; line-height: 1.8; margin: 40px; }
        h1 { color: #333; border-bottom: 3px solid #007bff; padding-bottom: 10px; }
        .meta { background: #f8f9fa; padding: 15px; margin: 20px 0; border-left: 4px solid #007bff; }
        .meta p { margin: 5px 0; color: #666; }
        .content { margin-top: 30px; text-align: justify; font-size: 14px; }
        img { max-width: 100%; height: auto; margin: 20px 0; }
    </style>
</head>
<body>
    <h1>{{ $artikel->judul }}</h1>
    
    <div class="meta">
        <p><strong>Penulis:</strong> {{ $artikel->user->name }}</p>
        <p><strong>Kategori:</strong> {{ $artikel->kategori->nama_kategori }}</p>
        <p><strong>Tanggal:</strong> {{ $artikel->created_at->format('d F Y') }}</p>
    </div>
    
    @if($artikel->foto)
    <div style="text-align: center;">
        <img src="{{ public_path('storage/' . $artikel->foto) }}" alt="{{ $artikel->judul }}">
    </div>
    @endif
    
    <div class="content">
        {!! nl2br(e($artikel->isi)) !!}
    </div>
</body>
</html>
