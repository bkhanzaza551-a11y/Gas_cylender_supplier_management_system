<!DOCTYPE html>
<html>
<head>
    <title>Employee Registration Confirmation</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; }
        .container { max-width: 600px; margin: auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .header { background: #4361ee; color: white; padding: 15px; text-align: center; border-radius: 10px 10px 0 0; }
        .content { padding: 20px; line-height: 1.6; }
        .footer { text-align: center; padding-top: 20px; color: #888; font-size: 12px; }
        .button { display: inline-block; background: #4361ee; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Employee Registration Confirmation</h2>
        </div>
        <div class="content">
            <p>Dear <strong>{{ $name }}</strong>,</p>
            <p>Thank you for registering with us. Your employee registration has been successfully submitted and is currently under review.</p>
            <p><strong>Registration Details:</strong></p>
            <ul>
                <li>Email: {{ $email }}</li>
                <li>SIN Number: {{ $sin }}</li>
                <li>Status: {{ ucfirst($status) }}</li>
            </ul>
            <p>Our team will review your information and contact you shortly regarding the next steps.</p>
            <p>If you have any questions, please contact HR.</p>
            <p>Thank you,<br>HR Team</p>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} Your Company. All rights reserved.
        </div>
    </div>
</body>
</html>