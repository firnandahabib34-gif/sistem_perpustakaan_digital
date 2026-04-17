<!DOCTYPE html>
<html>
<head>
    <title>Data Buku</title>
</head>
<body>
    <h1>Data Buku</h1>

    <ul>
        @foreach($buku as $item)
            <li>{{ $item['kode'] }} - {{ $item['nama'] }}</li>
        @endforeach
    </ul>
</body>
</html>