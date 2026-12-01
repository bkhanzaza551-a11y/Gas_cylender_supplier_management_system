<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Your Account Credentials</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8fafc; color: #334155; margin: 0; padding: 20px; }
        .container { max-width: 560px; margin: 0 auto; background: #ffffff; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; }
        .header { background: #1e3a8a; color: #ffffff; padding: 25px; text-align: center; }
        .header h1 { margin: 0; font-size: 20px; font-weight: 700; letter-spacing: 0.5px; }
        .header p { margin: 5px 0 0 0; opacity: 0.85; font-size: 13px; }
        .content { padding: 30px 25px; }
        .credentials-box { background: #f1f5f9; border-left: 4px solid #3b82f6; border-radius: 6px; padding: 15px 20px; margin: 20px 0; }
        .cred-item { margin: 8px 0; font-size: 14px; }
        .cred-label { font-weight: 600; color: #475569; display: inline-block; width: 110px; }
        .cred-value { font-family: monospace; font-size: 15px; color: #0f172a; font-weight: bold; background: #e2e8f0; padding: 2px 8px; border-radius: 4px; }
        .btn-container { text-align: center; margin: 25px 0 15px 0; }
        .btn { display: inline-block; background-color: #2563eb; color: #ffffff !important; text-decoration: none; padding: 12px 28px; border-radius: 6px; font-weight: 600; font-size: 14px; }
        .footer { background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 15px; text-align: center; font-size: 12px; color: #64748b; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>{{ $companyName }}</h1>
            <p>Gas & Cylinder ERP Portal</p>
        </div>
        <div class="content">
            <h3 style="margin-top: 0; color: #1e293b;">Hello, {{ $name }}!</h3>
            <p>Your access account has been created for <strong>{{ $companyName }}</strong>. You can now login to manage cylinders, inventory, supplies, sales, and ledgers.</p>
            
            <div class="credentials-box">
                <div class="cred-item">
                    <span class="cred-label">Portal URL:</span>
                    <span class="cred-value">{{ $loginUrl }}</span>
                </div>
                <div class="cred-item">
                    <span class="cred-label">Role:</span>
                    <span style="font-weight: 600; color: #1e3a8a;">{{ $roleName }}</span>
                </div>
                <div class="cred-item">
                    <span class="cred-label">Email:</span>
                    <span class="cred-value">{{ $email }}</span>
                </div>
                <div class="cred-item">
                    <span class="cred-label">Password:</span>
                    <span class="cred-value">{{ $password }}</span>
                </div>
            </div>

            <div class="btn-container">
                <a href="{{ $loginUrl }}" class="btn">Login to Dashboard</a>
            </div>

            <p style="font-size: 13px; color: #64748b; margin-top: 25px;">
                <em>Note: Please change your password after logging in for the first time. Keep these credentials confidential.</em>
            </p>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} {{ $companyName }}. Powered by Gas & Cylinder ERP System.
        </div>
    </div>
</body>
</html>