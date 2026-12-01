<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Thank You for Contacting Us</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      line-height: 1.6;
      color: #333333;
      background-color: #f4f6f8;
      margin: 0;
      padding: 0;
    }
    .email-container {
      max-width: 600px;
      margin: 30px auto;
      background: #ffffff;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      border: 1px solid #e2e8f0;
    }
    .email-header {
      background: #1a4137;
      color: #ffffff;
      padding: 24px 30px;
      text-align: center;
    }
    .email-header h2 {
      margin: 0 0 6px;
      font-size: 22px;
      font-weight: 700;
      color: #ffffff;
    }
    .email-header p {
      margin: 0;
      font-size: 13px;
      color: #cbd5e1;
    }
    .email-body {
      padding: 30px;
    }
    .greeting {
      font-size: 16px;
      font-weight: 600;
      color: #1a4137;
      margin-bottom: 12px;
    }
    .summary-card {
      background: #f8fafc;
      border-radius: 6px;
      padding: 16px;
      margin: 20px 0;
      border: 1px solid #e2e8f0;
    }
    .summary-card p {
      margin: 6px 0;
      font-size: 13px;
      color: #475569;
    }
    .summary-card strong {
      color: #1e293b;
    }
    .contact-box {
      background: #f0f7f3;
      border-left: 4px solid #198754;
      padding: 14px 18px;
      margin-top: 24px;
      border-radius: 4px;
      font-size: 13px;
      color: #1a4137;
    }
    .email-footer {
      background: #f8fafc;
      padding: 18px 30px;
      text-align: center;
      font-size: 12px;
      color: #94a3b8;
      border-top: 1px solid #e2e8f0;
    }
  </style>
</head>
<body>
  <div class="email-container">
    <div class="email-header">
      <h2>{{ setting('app_name', 'Green Top Global') }}</h2>
      <p>Thank you for reaching out</p>
    </div>

    <div class="email-body">
      <div class="greeting">Dear {{ $contact->name }},</div>
      <p>Thank you for contacting <strong>{{ setting('app_name', 'Green Top Global') }}</strong>. We have successfully received your inquiry and our team is currently reviewing your message.</p>

      <p>One of our representatives will reach out to you as soon as possible.</p>

      <div class="summary-card">
        <strong style="display: block; margin-bottom: 8px; color: #1a4137; font-size: 14px;">Summary of your submission:</strong>
        <p><strong>Name:</strong> {{ $contact->name }}</p>
        <p><strong>Email:</strong> {{ $contact->email }}</p>
        @if($contact->phone)
          <p><strong>Phone:</strong> {{ $contact->phone }}</p>
        @endif
        <p><strong>Message:</strong></p>
        <p style="white-space: pre-line; background: #ffffff; padding: 10px; border-radius: 4px; border: 1px solid #e2e8f0;">{{ $contact->message }}</p>
      </div>

      <div class="contact-box">
        <strong>Need immediate assistance?</strong><br>
        Phone: {{ setting('phone', '+966 57 0075 993') }}<br>
        Email: {{ setting('email', 'contact@greentopit.com') }}<br>
        Working Hours: {{ setting('working_hours', '08:00 AM - 05:00 PM (Saturday - Thursday)') }}
      </div>
    </div>

    <div class="email-footer">
      <p style="margin: 0 0 4px;">&copy; {{ date('Y') }} {{ setting('app_name', 'Green Top Global') }}. All rights reserved.</p>
      <p style="margin: 0;">{!! format_address() !!}</p>
    </div>
  </div>
</body>
</html>
