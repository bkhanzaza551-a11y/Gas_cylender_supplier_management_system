<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gas & Cylinder Distribution System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: #fff; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .hero-card { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 16px; padding: 40px; max-width: 600px; text-align: center; }
    </style>
</head>
<body>
    <div class="hero-card shadow-lg">
        <div class="avatar bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
            <i class="fas fa-burn fa-2x"></i>
        </div>
        <h2 class="fw-bolder mb-2 text-white">Gas & Cylinder Management System</h2>
        <p class="text-light opacity-75 mb-4">Enterprise Industrial Gas & LPG Cylinder Distribution ERP Platform</p>
        <div class="d-flex justify-content-center gap-3">
            @auth
            <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg px-4"><i class="fas fa-gauge me-2"></i>Open Dashboard</a>
            @else
            <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-4"><i class="fas fa-sign-in-alt me-2"></i>Sign In to ERP</a>
            @endauth
        </div>
    </div>
</body>
</html>