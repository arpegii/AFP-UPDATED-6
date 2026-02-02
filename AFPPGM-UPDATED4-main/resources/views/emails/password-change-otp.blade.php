<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Password Change Verification</title>
    <meta name="viewport" content="width=device-width">
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; line-height: 1.5; color: #374151; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #3b82f6; color: white; padding: 30px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { background: white; padding: 40px; border-radius: 0 0 8px 8px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }
        .code { background: #f3f4f6; font-size: 36px; font-weight: bold; letter-spacing: 10px; padding: 20px; text-align: center; border-radius: 8px; margin: 30px 0; color: #1f2937; }
        .footer { text-align: center; padding: 20px; color: #6b7280; font-size: 14px; }
        .button { background: #3b82f6; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; display: inline-block; font-weight: 500; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Document Tracking System</h1>
        </div>
        
        <div class="content">
            <h2 style="color: #1f2937; margin-bottom: 20px;">Password Change Verification</h2>
            
            <p style="margin-bottom: 30px;">
                You requested to change your password. Please use the verification code below to confirm this change:
            </p>
            
            <div class="code">
                {{ $token }}
            </div>
            
            <p style="margin-bottom: 20px;">
                <strong>This code expires in 10 minutes.</strong><br>
                If you didn't request this change, please ignore this email.
            </p>
        
        <div class="footer">
            <p>This is an automated message. Please do not reply to this email.</p>
            <p>&copy; {{ date('Y') }} Document Tracking System. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
