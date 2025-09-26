<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Consent Confirmation - Mini CRM</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #1a202c;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .email-wrapper {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            position: relative;
        }
        .email-wrapper::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2, #f093fb, #f5576c);
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
            position: relative;
        }
        .header::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 0;
            border-left: 15px solid transparent;
            border-right: 15px solid transparent;
            border-top: 15px solid #764ba2;
        }
        .logo {
            font-size: 24px;
            margin-bottom: 10px;
            font-weight: 700;
            letter-spacing: 1px;
        }
        .header h1 {
            font-size: 28px;
            font-weight: 600;
            margin: 0;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .header p {
            margin-top: 8px;
            opacity: 0.9;
            font-size: 16px;
        }
        .content {
            padding: 40px 30px;
        }
        .greeting {
            font-size: 20px;
            margin-bottom: 25px;
            color: #2d3748;
            font-weight: 600;
        }
        .message {
            font-size: 16px;
            margin-bottom: 30px;
            color: #4a5568;
            line-height: 1.7;
        }
        .cta-container {
            text-align: center;
            margin: 40px 0;
        }
        .cta-button {
            display: inline-block;
            background: #22c55e !important;
            color: white !important;
            padding: 16px 32px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            font-size: 16px;
            text-align: center;
            transition: all 0.2s ease;
            border: none;
            cursor: pointer;
        }
        .cta-button:hover {
            background: #16a34a !important;
            color: white !important;
        }
        .note-section {
            background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%);
            border: 1px solid #e2e8f0;
            border-left: 5px solid #4299e1;
            padding: 25px;
            margin: 35px 0;
            border-radius: 12px;
            position: relative;
        }
        .note-section::before {
            content: 'NOTE';
            position: absolute;
            top: -10px;
            left: 20px;
            background: white;
            padding: 0 10px;
            font-size: 10px;
            font-weight: 600;
            color: #4299e1;
            letter-spacing: 1px;
        }
        .note-section h3 {
            margin: 0 0 15px 0;
            color: #2b6cb0;
            font-size: 18px;
            font-weight: 600;
        }
        .note-content {
            color: #4a5568;
            font-size: 15px;
            line-height: 1.6;
        }
        .note-content img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin: 10px 0;
        }
        .security-badge {
            background: #f0fff4;
            border: 1px solid #9ae6b4;
            border-radius: 8px;
            padding: 15px;
            margin: 25px 0;
            text-align: center;
        }
        .security-badge .icon {
            font-size: 16px;
            margin-bottom: 8px;
            font-weight: 600;
        }
        .security-badge p {
            color: #22543d;
            font-size: 14px;
            margin: 0;
            font-weight: 500;
        }
        .customer-info {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            margin: 25px 0;
            border: 1px solid #e9ecef;
        }
        .customer-info h3 {
            color: #495057;
            font-size: 14px;
            margin-bottom: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .customer-info p {
            margin: 5px 0;
            color: #6c757d;
            font-size: 14px;
        }
        .footer {
            background: #f8f9fa;
            padding: 30px;
            text-align: center;
            color: #718096;
            font-size: 14px;
            border-top: 1px solid #e2e8f0;
        }
        .footer p {
            margin: 8px 0;
        }
        .footer .contact-info {
            background: white;
            border-radius: 8px;
            padding: 15px;
            margin: 15px 0;
            border: 1px solid #e2e8f0;
        }
        .footer .contact-info strong {
            color: #2d3748;
        }
        @media (max-width: 600px) {
            body {
                padding: 10px;
            }
            .header {
                padding: 30px 20px;
            }
            .content {
                padding: 30px 20px;
            }
            .cta-button {
                padding: 14px 28px;
                font-size: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <div class="header">
            <div class="logo">MINI CRM</div>
            <h1>Consent Confirmation</h1>
            <p>Service Agreement</p>
        </div>
        
        <div class="content">
            <div class="greeting">
                Hello {{ $customer->first_name }}{{ $customer->business ? ' from ' . $customer->business : '' }},
            </div>
            
            <div class="message">
                Thank you for choosing our services! We're excited to work with you and provide the best possible support for your business needs.
            </div>
            
            <div class="customer-info">
                <h3>Your Information</h3>
                <p><strong>Name:</strong> {{ $customer->first_name }}</p>
                @if($customer->business)
                    <p><strong>Business:</strong> {{ $customer->business }}</p>
                @endif
                @if($customer->email)
                    <p><strong>Email:</strong> {{ $customer->email }}</p>
                @endif
            </div>
            
            <div class="message">
                To proceed with your request and ensure we can deliver the highest quality service, we need your explicit consent to process your information according to our service agreement.
            </div>
            
            <div class="cta-container">
                <a href="{{ $url }}" class="cta-button">
                    I agree - confirm consent
                </a>
            </div>
            
            <div class="security-badge">
                <div class="icon">SECURE</div>
                <p>Your information is secure and will only be used for service delivery purposes</p>
            </div>
            
            @if($noteHtml)
            <div class="note-section">
                <h3>Personal Note</h3>
                <div class="note-content">
                    {!! $noteHtml !!}
                </div>
            </div>
            @endif
            
            <div class="message">
                <strong>What happens next?</strong><br>
                Once you confirm your consent, our team will be notified and we'll begin processing your request. You'll receive updates on your service status and our team will be in touch shortly.
            </div>
        </div>
        
        <div class="footer">
            <div class="contact-info">
                <p><strong>Need assistance?</strong></p>
                <p>Our support team is here to help you every step of the way.</p>
            </div>
            <p>This is an automated message from Mini CRM. Please do not reply to this email.</p>
            <p style="margin-top: 15px; font-size: 12px; color: #a0aec0;">
                © {{ date('Y') }} Mini CRM. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>