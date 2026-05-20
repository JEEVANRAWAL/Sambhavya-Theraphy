<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>New Questionnaire Submission</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500&display=swap');

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background-color: #f0ede8;
      font-family: 'DM Sans', sans-serif;
      font-weight: 400;
      color: #1a1a1a;
      padding: 40px 16px;
    }

    .wrapper {
      max-width: 620px;
      margin: 0 auto;
    }

    /* ── Header ── */
    .header {
      background-color: #1c2b2b;
      border-radius: 16px 16px 0 0;
      padding: 36px 40px 32px;
      position: relative;
      overflow: hidden;
    }

    .header::before {
      content: '';
      position: absolute;
      top: -40px;
      right: -40px;
      width: 180px;
      height: 180px;
      border-radius: 50%;
      background: rgba(134, 195, 170, 0.12);
    }

    .header::after {
      content: '';
      position: absolute;
      bottom: -20px;
      left: 60px;
      width: 100px;
      height: 100px;
      border-radius: 50%;
      background: rgba(134, 195, 170, 0.07);
    }

    .header-tag {
      display: inline-block;
      background: rgba(134, 195, 170, 0.2);
      color: #86c3aa;
      font-size: 11px;
      font-weight: 500;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      padding: 5px 12px;
      border-radius: 20px;
      margin-bottom: 16px;
    }

    .header h1 {
      font-family: 'DM Serif Display', serif;
      font-size: 30px;
      color: #ffffff;
      line-height: 1.25;
      font-weight: 400;
    }

    .header h1 em {
      font-style: italic;
      color: #86c3aa;
    }

    .header-meta {
      margin-top: 20px;
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
    }

    .header-meta span {
      font-size: 12px;
      color: rgba(255, 255, 255, 0.45);
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .header-meta span b {
      color: rgba(255, 255, 255, 0.75);
      font-weight: 500;
    }

    /* ── Body ── */
    .body {
      background: #ffffff;
      padding: 0 40px;
    }

    /* ── Contact card ── */
    .contact-card {
      background: #f7f5f1;
      border-radius: 12px;
      padding: 24px 28px;
      margin: 32px 0 0;
      border-left: 3px solid #1c2b2b;
    }

    .contact-card-label {
      font-size: 10px;
      font-weight: 500;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      color: #888;
      margin-bottom: 16px;
    }

    .contact-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px 24px;
    }

    .contact-field label {
      display: block;
      font-size: 11px;
      color: #888;
      margin-bottom: 3px;
      font-weight: 500;
      letter-spacing: 0.05em;
      text-transform: uppercase;
    }

    .contact-field p {
      font-size: 14px;
      color: #1a1a1a;
      font-weight: 400;
    }

    .contact-field.full {
      grid-column: 1 / -1;
    }

    /* ── Section heading ── */
    .section-heading {
      display: flex;
      align-items: center;
      gap: 10px;
      margin: 32px 0 16px;
    }

    .section-heading span {
      font-size: 10px;
      font-weight: 500;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      color: #888;
    }

    .section-heading::after {
      content: '';
      flex: 1;
      height: 1px;
      background: #ebebeb;
    }

    /* ── Q&A rows ── */
    .qa-list {
      display: flex;
      flex-direction: column;
      gap: 0;
    }

    .qa-row {
      padding: 18px 0;
      border-bottom: 1px solid #f0ede8;
      display: grid;
      grid-template-columns: 24px 1fr;
      gap: 0 14px;
      align-items: start;
    }

    .qa-row:last-child {
      border-bottom: none;
    }

    .qa-num {
      width: 24px;
      height: 24px;
      background: #1c2b2b;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 10px;
      font-weight: 500;
      color: #86c3aa;
      flex-shrink: 0;
      margin-top: 1px;
    }

    .qa-content {}

    .qa-question {
      font-size: 12px;
      color: #888;
      margin-bottom: 6px;
      font-weight: 400;
      line-height: 1.4;
    }

    .qa-answer {
      font-size: 14px;
      color: #1a1a1a;
      font-weight: 500;
      line-height: 1.5;
    }

    .qa-answer.multi {
      display: flex;
      flex-wrap: wrap;
      gap: 6px;
      font-weight: 400;
    }

    .tag {
      display: inline-block;
      background: #eef7f2;
      color: #1c6b4a;
      font-size: 12px;
      font-weight: 500;
      padding: 4px 10px;
      border-radius: 20px;
      border: 1px solid #c5e4d5;
    }

    .qa-unanswered {
      font-size: 13px;
      color: #bbb;
      font-style: italic;
      font-weight: 400;
    }

    /* ── Footer ── */
    .footer {
      background: #1c2b2b;
      border-radius: 0 0 16px 16px;
      padding: 28px 40px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 16px;
    }

    .footer-brand {
      font-family: 'DM Serif Display', serif;
      font-size: 16px;
      color: #ffffff;
      font-weight: 400;
    }

    .footer-brand span {
      color: #86c3aa;
    }

    .footer-note {
      font-size: 11px;
      color: rgba(255, 255, 255, 0.35);
      text-align: right;
      line-height: 1.6;
    }

    /* ── Divider between header and body ── */
    .header-body-divider {
      height: 4px;
      background: linear-gradient(90deg, #86c3aa 0%, #1c2b2b 100%);
    }

    /* ── Body bottom padding ── */
    .body-bottom {
      height: 32px;
    }

    @media (max-width: 480px) {

      .header,
      .body,
      .footer {
        padding-left: 24px;
        padding-right: 24px;
      }

      .contact-grid {
        grid-template-columns: 1fr;
      }

      .footer {
        flex-direction: column;
      }

      .footer-note {
        text-align: left;
      }
    }
  </style>
</head>

<body>
  <div class="wrapper">

    <!-- Header -->
    <div class="header">
      <div class="header-tag">New submission</div>
      <h1>A new client has<br>completed the <em>questionnaire</em></h1>
      <div class="header-meta">
        <span>
          Submitted
          <b>{{ \Carbon\Carbon::now('Asia/Kathmandu')->format('d M Y, h:i A') }}</b>
        </span>
        <span>
          Ref
          <b>#{{ strtoupper(substr(md5($payload['email'] . now()), 0, 8)) }}</b>
        </span>
      </div>
    </div>

    <div class="header-body-divider"></div>

    <!-- Body -->
    <div class="body">

      <!-- Contact card -->
      <div class="contact-card">
        <div class="contact-card-label">Client details</div>
        <div class="contact-grid">
          <div class="contact-field">
            <label>Full name</label>
            <p>{{ $payload['name'] }}</p>
          </div>
          <div class="contact-field">
            <label>Phone</label>
            <p>{{ $payload['phone'] }}</p>
          </div>
          <div class="contact-field">
            <label>Email</label>
            <p>{{ $payload['email'] }}</p>
          </div>
          @if (!empty($payload['address']))
            <div class="contact-field">
              <label>Location</label>
              <p>{{ $payload['address'] }}</p>
            </div>
          @endif
        </div>
      </div>

      <!-- Q&A section -->
      <div class="section-heading">
        <span>Questionnaire responses</span>
      </div>

      <div class="qa-list">
        @foreach ($payload['report'] as $index => $item)
          <div class="qa-row">
            <div class="qa-num">{{ $index + 1 }}</div>
            <div class="qa-content">
              <div class="qa-question">{{ $item['question'] }}</div>
              @if (is_null($item['answer']))
                <div class="qa-unanswered">No answer provided</div>
              @elseif(is_array($item['answer']))
                <div class="qa-answer multi">
                  @foreach ($item['answer'] as $tag)
                    <span class="tag">{{ $tag }}</span>
                  @endforeach
                </div>
              @else
                <div class="qa-answer">{{ $item['answer'] }}</div>
              @endif
            </div>
          </div>
        @endforeach
      </div>

      <div class="body-bottom"></div>
    </div>

    <!-- Footer -->
    <div class="footer">
      <div class="footer-brand">Sambhavya<span>Questionaire</span></div>
      <div class="footer-note">
        This is an automated notification.<br>
        Do not reply to this email.
      </div>
    </div>

  </div>
</body>

</html>
