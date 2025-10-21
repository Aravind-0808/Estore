<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject ?? 'EStore Notification' }}</title>
    <style>
        body {
            font-family: 'Poppins', Arial, sans-serif;
            background: #f6f8fa;
            margin: 0;
            padding: 0;
        }
        .email-container {
            max-width: 600px;
            margin: 40px auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
            overflow: hidden;
        }
        .email-header {
            background: #007bff;
            color: #fff;
            padding: 32px 24px 16px 24px;
            text-align: center;
        }
        .email-header h1 {
            margin: 0;
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: 1px;
        }
        .email-body {
            padding: 32px 24px;
            color: #333;
        }
        .email-body h2 {
            color: #007bff;
            font-size: 1.25rem;
            margin-top: 0;
        }
        .email-footer {
            background: #f1f3f6;
            color: #888;
            text-align: center;
            padding: 20px 24px;
            font-size: 0.95rem;
        }
        .btn-primary {
            display: inline-block;
            background: #007bff;
            color: #fff !important;
            padding: 12px 28px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            margin-top: 24px;
        }
        a {
            color: #007bff;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <h1>EStore</h1>
        </div>
        <div class="email-body">
            <h2>{{ $greeting ?? 'Hello!' }}</h2>
            <p>{{ $message ?? 'Thank you for being a valued customer. We are excited to have you with us.' }}</p>
            @isset($actionUrl)
                <a href="{{ $actionUrl }}" class="btn-primary">{{ $actionText ?? 'View Details' }}</a>
            @endisset
        </div>
        <div class="email-footer">
            &copy; {{ date('Y') }} EStore. All rights reserved.<br>
            Need help? <a href="mailto:support@estore.com">Contact Support</a>
        </div>
    </div>
</body>
</html>
