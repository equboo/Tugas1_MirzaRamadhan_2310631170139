<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>

    <style>
        body {
            font-family: 'Roboto', sans-serif;
        }
        .laravel-link{
            display: inline-block;
            margin-top: 10px;
            padding: 8px 12px;
            background-color: #117233FF;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }
        .laravel-link:hover{
            background-color: #42D375FF;
        }
    </style>
</head>
<body>
    
    <h1>Framework Web</h1>
    <p>
        Framework web adalah erangka kerja yang membantu developer membangun website atau aplikasi web dengan lebih cepat, terstruktur, dan mudah dipelihara. Ibaratnya seperti pondasi dan peralatan siap pakai, sehingga tidak perlu membuat semuanya dari nol.
    </p>
    
    <h2>Manfaat Framework Web</h2>
    <ul>
        <li><strong>Memepercepat pengemembangan</strong> - sudah ada fitur dasar seperti routing, autentikasi, dan koneksi database.</li>
        <li><strong>Kode lebih terstruktur</strong> - mudah dibaca, dipahami, dan dipelihara</li>
        <li><strong>Keamanan lebih baik</strong> - banyak framework melindungi dari SQL injection, XSS, CSRF, dll.</li>
        <li><strong>Mendukung kerja tim</strong> - standar penulisan kode jelas sehingga memudahkan kolaborasi.</li>
    </ul>

    <h2>Contoh Framework web Populer</h2>
    <ul>
        <li>Laravel (PHP)</li>
        <li>Django (Python)</li>
        <li>Express (Node.js)</li>
        <li>Spring Boot (Java)</li>
        <li>React.js (JavaScript - Frontend)</li>
    </ul>
    <hr>

    <h2>Klik gambar atau link dibawah ini untuk pergi ke halaman Laravel.</h2>
    <p>
        <a href="/laravel" onclick="return confirmLaravel()">
            <img src="{{ asset('/logo-laravel.png') }}" alt="Laravel Logo" width="140">
        </a>
    </p>

    <p>
        <a href="/laravel" class="laravel-link" onclick="return confirmLaravel()">
            Pergi ke laravel
        </a>
    </p>

    <p>
        <a href="/home">kembali ke Welcome</a>
    </p>

    <script>
        function confirmLaravel() {
            return confirm('Kamu yakin ingin pergi ke halaman laravel?');
        }
    </script>
</body>
</html>