<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>New Consultation Request – Sambhavya Wellness Clinic</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500&display=swap');

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background-color: #f0ede8;
      font-family: 'DM Sans', sans-serif;
      padding: 40px 16px;
      color: #1a1a2e;
    }

    .wrapper {
      max-width: 620px;
      margin: 0 auto;
    }

    /* ── Header ── */
    .header {
      background-color: #0d2137;
      border-radius: 12px 12px 0 0;
      padding: 36px 48px 28px;
      text-align: center;
      position: relative;
      overflow: hidden;
    }

    .header::before {
      content: '';
      position: absolute;
      top: -60px;
      right: -60px;
      width: 200px;
      height: 200px;
      border-radius: 50%;
      background: rgba(74, 124, 89, 0.15);
    }

    .header::after {
      content: '';
      position: absolute;
      bottom: -40px;
      left: -40px;
      width: 150px;
      height: 150px;
      border-radius: 50%;
      background: rgba(74, 124, 89, 0.1);
    }

    .logo-text {
      font-family: 'Cormorant Garamond', serif;
      font-size: 26px;
      font-weight: 700;
      color: #ffffff;
      letter-spacing: 2px;
      text-transform: uppercase;
      position: relative;
      z-index: 1;
    }

    .logo-sub {
      font-family: 'DM Sans', sans-serif;
      font-size: 11px;
      font-weight: 300;
      color: rgba(255, 255, 255, 0.55);
      letter-spacing: 3px;
      text-transform: uppercase;
      margin-top: 4px;
      position: relative;
      z-index: 1;
    }

    .badge {
      display: inline-block;
      margin-top: 20px;
      background: #2d6a4f;
      color: #fff;
      font-size: 11px;
      font-weight: 500;
      letter-spacing: 2px;
      text-transform: uppercase;
      padding: 6px 18px;
      border-radius: 20px;
      position: relative;
      z-index: 1;
    }

    /* ── Alert Banner ── */
    .alert-banner {
      background: #2d6a4f;
      color: #fff;
      text-align: center;
      padding: 14px 24px;
      font-size: 13px;
      font-weight: 500;
      letter-spacing: 0.5px;
    }

    .alert-banner span {
      opacity: 0.75;
      margin-right: 6px;
    }

    /* ── Body ── */
    .body {
      background: #ffffff;
      padding: 44px 48px;
    }

    .greeting {
      font-family: 'Cormorant Garamond', serif;
      font-size: 28px;
      font-weight: 600;
      color: #0d2137;
      line-height: 1.25;
      margin-bottom: 10px;
    }

    .greeting em {
      color: #2d6a4f;
      font-style: italic;
    }

    .subtext {
      font-size: 14px;
      color: #6b7280;
      line-height: 1.6;
      margin-bottom: 32px;
      padding-bottom: 32px;
      border-bottom: 1px solid #e8e4de;
    }

    /* ── Info Grid ── */
    .section-label {
      font-size: 10px;
      font-weight: 500;
      letter-spacing: 3px;
      text-transform: uppercase;
      color: #2d6a4f;
      margin-bottom: 16px;
    }

    .info-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
      margin-bottom: 28px;
    }

    .info-card {
      background: #f8f7f4;
      border: 1px solid #e8e4de;
      border-radius: 8px;
      padding: 16px 18px;
    }

    .info-card.full {
      grid-column: 1 / -1;
    }

    .info-card-label {
      font-size: 10px;
      font-weight: 500;
      letter-spacing: 2px;
      text-transform: uppercase;
      color: #9ca3af;
      margin-bottom: 5px;
    }

    .info-card-value {
      font-size: 15px;
      color: #0d2137;
      font-weight: 400;
      word-break: break-word;
    }

    .info-card-value a {
      color: #2d6a4f;
      text-decoration: none;
    }

    /* ── Message Box ── */
    .message-box {
      background: #f0f7f3;
      border-left: 3px solid #2d6a4f;
      border-radius: 0 8px 8px 0;
      padding: 20px 22px;
      margin-bottom: 32px;
    }

    .message-box p {
      font-size: 14.5px;
      color: #374151;
      line-height: 1.75;
    }

    /* ── CTA ── */
    .cta-area {
      text-align: center;
      padding: 28px 0 8px;
      border-top: 1px solid #e8e4de;
    }

    .cta-text {
      font-size: 13px;
      color: #9ca3af;
      margin-bottom: 16px;
    }

    .cta-btn {
      display: inline-block;
      background: #0d2137;
      color: #ffffff;
      text-decoration: none;
      font-size: 13px;
      font-weight: 500;
      letter-spacing: 1px;
      text-transform: uppercase;
      padding: 14px 36px;
      border-radius: 6px;
    }

    .cta-btn-secondary {
      display: inline-block;
      margin-left: 12px;
      border: 1.5px solid #2d6a4f;
      color: #2d6a4f;
      text-decoration: none;
      font-size: 13px;
      font-weight: 500;
      letter-spacing: 1px;
      text-transform: uppercase;
      padding: 13px 28px;
      border-radius: 6px;
    }

    /* ── Meta ── */
    .meta-strip {
      background: #f8f7f4;
      border: 1px solid #e8e4de;
      border-top: none;
      padding: 16px 48px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 11.5px;
      color: #9ca3af;
    }

    .meta-strip strong {
      color: #6b7280;
    }

    /* ── Footer ── */
    .footer {
      background: #0d2137;
      border-radius: 0 0 12px 12px;
      padding: 28px 48px;
      text-align: center;
    }

    .footer-links {
      margin-bottom: 12px;
    }

    .footer-links a {
      color: rgba(255, 255, 255, 0.55);
      text-decoration: none;
      font-size: 12px;
      margin: 0 10px;
    }

    .footer-divider {
      color: rgba(255, 255, 255, 0.2);
      margin: 0 4px;
    }

    .footer-copy {
      font-size: 11.5px;
      color: rgba(255, 255, 255, 0.3);
      line-height: 1.7;
    }

    .footer-copy a {
      color: rgba(255, 255, 255, 0.5);
      text-decoration: none;
    }

    /* ── Timestamp chip ── */
    .timestamp-chip {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: #fff8f0;
      border: 1px solid #fde8c8;
      color: #c27c2c;
      font-size: 11px;
      font-weight: 500;
      padding: 5px 12px;
      border-radius: 20px;
      margin-bottom: 28px;
    }

    .dot {
      width: 6px;
      height: 6px;
      border-radius: 50%;
      background: #c27c2c;
      flex-shrink: 0;
    }
  </style>
</head>

<body>
  <div class="wrapper">

    <!-- Header -->
    <div class="header">
      <div class="logo-text">Sambhavya</div>
      <div class="logo-sub">Wellness Clinic</div>
      <div class="badge">New Consultation Request</div>
    </div>

    <!-- Alert Banner -->
    <div class="alert-banner">
      <span>🔔</span> A new patient has submitted a consultation form on your website
    </div>

    <!-- Body -->
    <div class="body">

      <div class="greeting">A new <em>journey</em> begins.</div>
      <p class="subtext">
        Someone has reached out through the "Connect With Us" form on sambhavya wellness clinic.
        Please review their details below and follow up within 24 hours.
      </p>

      <!-- Timestamp -->
      <div class="timestamp-chip">
        <div class="dot"></div>
        Submitted: <strong id="timestamp">{{ \Carbon\Carbon::now('Asia/Kathmandu')->format('d M Y, h:i A') }}</strong>
      </div>

      <!-- Patient Info -->
      <div class="section-label">Patient Information</div>
      <div class="info-grid">
        <div class="info-card">
          <div class="info-card-label">Full Name</div>
          <div class="info-card-value">{{ $payload['name'] }}</div>
        </div>
        <div class="info-card">
          <div class="info-card-label">Phone Number</div>
          <div class="info-card-value"><a href="tel:{{ $payload['phone'] }}">{{ $payload['phone'] }}</a></div>
        </div>
        <div class="info-card full">
          <div class="info-card-label">Email Address</div>
          <div class="info-card-value"><a href="mailto:{{ $payload['email'] }}">{{ $payload['email'] }}</a></div>
        </div>
        <div class="info-card full">
          <div class="info-card-label">Subject</div>
          <div class="info-card-value">{{ $payload['subject'] }}</div>
        </div>
      </div>

      <!-- Message -->
      <div class="section-label">Message from Patient</div>
      <div class="message-box">
        <p>{{ $payload['message'] }}</p>
      </div>

      <!-- CTA -->
      <div class="cta-area">
        <p class="cta-text">Take action — respond to this consultation request promptly</p>
        <a href="mailto:{{ $payload['email'] }}" class="cta-btn">Reply to Patient</a>
        <a href="tel:{{ $payload['phone'] }}" class="cta-btn-secondary">Call Now</a>
      </div>

    </div>

    <!-- Meta Strip -->
    <div class="meta-strip">
      <span>Source: <strong>Sambhavya Wellness Clinic</strong></span>
      <span>Form: <strong>Connect With Us</strong></span>
    </div>

    <!-- Footer -->
    <div class="footer">
      <div class="footer-links">
        <a href="#">Website</a><span class="footer-divider">|</span>
        <a href="#">Admin Panel</a><span class="footer-divider">|</span>
      </div>
      <div class="footer-copy">
        Sambhavya Wellness Clinic<br>
      </div>
    </div>

  </div>
</body>

</html>
