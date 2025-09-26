<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Consent Notification - Mini CRM</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f9fafb;
            color: #222;
            margin: 0;
        }
        .email-wrapper {
            max-width: 520px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }
        h1 {
            color: #3182ce;
            font-size: 1.5rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 0.5rem;
            letter-spacing: 0.01em;
        }
        .subtitle {
            text-align: center;
            color: #555;
            font-size: 1rem;
            margin-bottom: 1.2rem;
        }
        .summary {
            font-size: 1rem;
            color: #333;
            text-align: left;
            margin-bottom: 1.5rem;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1.2rem;
        }
        .details-table th, .details-table td {
            padding: 0.45em 0.7em;
            text-align: left;
        }
        .details-table th {
            color: #888;
            font-weight: 500;
            background: none;
            font-size: 0.98rem;
            width: 35%;
        }
        .details-table td {
            color: #222;
            font-size: 0.98rem;
            font-weight: 500;
            background: none;
        }
        .badge {
            background: #e6fffa;
            color: #31827b;
            font-size: .88rem;
            padding: 2px 12px;
            border-radius: 99px;
            border: 1px solid #b2f5ea;
            font-weight: 600;
            letter-spacing: 0.05em;
            display: inline-block;
        }
        .steps {
            font-size: .97rem;
            color: #555;
            border-left: 3px solid #90cdf4;
            background: #ebf8ff;
            padding: 0.7em 1em;
            margin-bottom: 1.2em;
        }
        .steps ul {
            margin: 0;
            padding-left: 1.2em;
        }
        .footer {
            text-align: center;
            font-size: .92rem;
            color: #aaa;
            margin-top: 2em;
        }
        .timestamp {
            font-size: .8rem;
            color: #ccc;
            margin-top: 0.2em;
        }
        @media (max-width: 540px) {
            .email-wrapper {
                padding: 1rem 0.4rem;
            }
            .details-table th, .details-table td {
                padding: 0.4em 0.3em;
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <h1>Customer Consent Received</h1>
        <div class="subtitle">
            The customer has clicked "I agree" and confirmed their consent.
        </div>
        <div class="summary">
            Please review the customer details below. This action has been automatically logged in the system.<br>
            You may now proceed with the next steps in the workflow.
        </div>
        <table class="details-table">
            <tbody>
                <tr>
                    <th>Name</th>
                    <td>{{ $customer->first_name }}</td>
                </tr>
                @if($customer->business)
                <tr>
                    <th>Business</th>
                    <td>{{ $customer->business }}</td>
                </tr>
                @endif
                @if($customer->email)
                <tr>
                    <th>Email</th>
                    <td>{{ $customer->email }}</td>
                </tr>
                @endif
                <tr>
                    <th>Status</th>
                    <td><span class="badge">CONSENT CONFIRMED</span></td>
                </tr>
            </tbody>
        </table>
        <div class="steps">
            <ul>
                <li>The customer’s consent has been recorded</li>
                <li>This interaction is logged in call history</li>
                <li>Continue with your workflow for this customer</li>
                <li>Contact the customer if follow-up is needed</li>
            </ul>
        </div>
        <div class="footer">
            For support, <a href="mailto:support@example.com" style="color:#3182ce;">contact the CRM team</a>.<br>
            <div class="timestamp">
                Consent received on {{ now()->format('F j, Y \a\t g:i A') }}
            </div>
        </div>
    </div>
</body>
</html>