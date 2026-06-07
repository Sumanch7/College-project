<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FEMEMS — @yield('title', 'Login')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: #f0f4f8;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .auth-card {
            width: 100%;
            max-width: 420px;
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
        }
        .auth-header {
            background: #1a56db;
            border-radius: 12px 12px 0 0;
            padding: 2rem;
            text-align: center;
            color: white;
        }
        .auth-header h4 {
            font-weight: 700;
            margin: 0;
            font-size: 1.3rem;
        }
        .auth-header p {
            margin: 0.3rem 0 0;
            opacity: 0.85;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
    <div class="auth-card card">
        <div class="auth-header">
            <h4><i class="bi bi-clipboard2-pulse me-2"></i>FEMEMS</h4>
            <p>Foreign Employment Medical Examination System</p>
        </div>
        <div class="card-body p-4">
            @yield('content')
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>