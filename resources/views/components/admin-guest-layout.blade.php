@props(['title' => 'Login'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} · Admin · {{ config('app.name') }}</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/img/favicon-32.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1e1b4b, #4338ca);
            font-family: 'Segoe UI', system-ui, sans-serif;
        }
        .auth-card {
            width: 100%;
            max-width: 420px;
            border: none;
            border-radius: 1rem;
            box-shadow: 0 20px 45px rgba(0,0,0,.25);
        }
        .btn-primary { background-color: #4338ca; border-color: #4338ca; }
        .btn-primary:hover { background-color: #3730a3; border-color: #3730a3; }
    </style>
</head>
<body>
    <div class="card auth-card p-4">
        <div class="text-center mb-3">
            <i class="fa-solid fa-certificate fs-1 text-primary"></i>
            <h4 class="mt-2 mb-0">{{ config('app.name') }}</h4>
            <span class="text-muted small">Admin Panel</span>
        </div>
        {{ $slot }}
    </div>
</body>
</html>
