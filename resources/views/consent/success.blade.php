<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Consent Confirmed - Mini CRM</title>
    <style>
        html, body {
            height: 100%;
        }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f9fafb;
            color: #222;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
            max-width: 350px;
            width: 100%;
            padding: 32px 20px 16px 20px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .header {
            text-align: center;
        }
        .header h1 {
            font-size: 1.35rem;
            font-weight: 600;
            color: #38a169;
            margin-bottom: 10px;
            letter-spacing: 0.01em;
        }
        .header p {
            font-size: 1rem;
            color: #555;
        }
        .greeting {
            text-align: center;
            font-size: 1.1rem;
            font-weight: 500;
            margin-bottom: 2px;
        }
        .message {
            font-size: 0.98rem;
            text-align: center;
            color: #444;
            margin-bottom: 8px;
        }
        .details {
            font-size: 0.95rem;
            border-radius: 6px;
            background: #f6fefc;
            padding: 12px;
            border: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .details-row {
            display: flex;
            justify-content: space-between;
        }
        .details-label {
            color: #888;
            font-weight: 400;
        }
        .details-value {
            color: #222;
            font-weight: 500;
        }
        .badge {
            background: #e6fffa;
            color: #31827b;
            font-size: 0.80rem;
            padding: 2px 10px;
            border-radius: 99px;
            border: 1px solid #b2f5ea;
            font-weight: 600;
            letter-spacing: 0.04em;
        }
        .steps {
            font-size: 0.92rem;
            color: #555;
            background: #fff7ed;
            border-radius: 6px;
            border: 1px solid #fae1b3;
            padding: 10px 12px;
            margin-bottom: 2px;
        }
        .steps ul {
            margin: 0;
            padding-left: 18px;
        }
        .action-buttons {
            display: flex;
            gap: 8px;
            justify-content: center;
            margin-top: 4px;
        }
        .btn {
            background: none;
            border: none;
            border-radius: 6px;
            padding: 8px 16px;
            font-size: 0.98rem;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.2s;
        }
        .btn-primary {
            background: #38a169;
            color: #fff;
        }
        .btn-primary:hover {
            background: #2f855a;
        }
        .btn-secondary {
            background: #f3f3f3;
            color: #6c757d;
            border: 1px solid #e2e8f0;
        }
        .btn-secondary:hover {
            background: #e2e8f0;
        }
        .footer {
            text-align: center;
            font-size: 0.85rem;
            color: #aaa;
            margin-top: 14px;
        }
        .timestamp {
            font-size: 0.74rem;
            color: #ccc;
            margin-top: 4px;
        }
        @media (max-width: 420px) {
            .container {
                padding: 16px 6px 10px 6px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Consent Confirmed</h1>
            <p>Your agreement has been recorded</p>
        </div>
        <div class="greeting">
            Thank you, {{ $customer->first_name }},
        </div>
        <div class="message">
            We’ve received your consent.<br>
            Our team has been notified and will be in touch soon.
        </div>
        <div class="details">
            <div class="details-row">
                <span class="details-label">Name</span>
                <span class="details-value">{{ $customer->first_name }}</span>
            </div>
            @if($customer->business)
            <div class="details-row">
                <span class="details-label">Business</span>
                <span class="details-value">{{ $customer->business }}</span>
            </div>
            @endif
            @if($customer->email)
            <div class="details-row">
                <span class="details-label">Email</span>
                <span class="details-value">{{ $customer->email }}</span>
            </div>
            @endif
            <div class="details-row">
                <span class="details-label">Status</span>
                <span class="badge">CONFIRMED</span>
            </div>
        </div>
        <div class="steps">
            <ul>
                <li>Team notified</li>
                <li>Call history updated</li>
                <li>We’ll process your request</li>
                <li>Status updates will follow</li>
            </ul>
        </div>
        <div class="action-buttons">
            <a href="mailto:support@example.com" class="btn btn-primary">Contact Support</a>
            <button onclick="window.close()" class="btn btn-secondary">Close Page</button>
        </div>
        <div class="footer">
            Need help? Contact our support.
            <div class="timestamp">
                Confirmed on {{ now()->format('F j, Y \a\t g:i A') }}
            </div>
        </div>
    </div>
</body>
</html>