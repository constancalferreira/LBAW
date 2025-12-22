<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form Submission</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 8px 8px 0 0;
            text-align: center;
        }
        .content {
            background: #ffffff;
            padding: 30px;
            border: 1px solid #e5e7eb;
            border-top: none;
        }
        .field {
            margin-bottom: 20px;
        }
        .field-label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 5px;
            display: block;
        }
        .field-value {
            color: #6b7280;
            padding: 10px;
            background: #f9fafb;
            border-radius: 6px;
            border: 1px solid #e5e7eb;
        }
        .message-content {
            white-space: pre-wrap;
            word-wrap: break-word;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            color: #6b7280;
            font-size: 14px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1 style="margin: 0; font-size: 24px;">New Contact Form Submission</h1>
        <p style="margin: 10px 0 0 0; opacity: 0.9;">Bid 'n Buy Support</p>
    </div>
    
    <div class="content">
        <p>You have received a new message from the Bid 'n Buy contact form.</p>
        
        <div class="field">
            <span class="field-label">From:</span>
            <div class="field-value">{{ $mailData['name'] }}</div>
        </div>
        
        <div class="field">
            <span class="field-label">Email:</span>
            <div class="field-value">
                <a href="mailto:{{ $mailData['email'] }}" style="color: #2563eb; text-decoration: none;">
                    {{ $mailData['email'] }}
                </a>
            </div>
        </div>
        
        <div class="field">
            <span class="field-label">Subject:</span>
            <div class="field-value">{{ $mailData['subject'] }}</div>
        </div>
        
        <div class="field">
            <span class="field-label">Message:</span>
            <div class="field-value message-content">{{ $mailData['message'] }}</div>
        </div>
        
        <div class="footer">
            <p>This email was sent from the Bid 'n Buy contact form.</p>
            <p>Reply directly to this email to respond to {{ $mailData['name'] }}.</p>
        </div>
    </div>
</body>
</html>