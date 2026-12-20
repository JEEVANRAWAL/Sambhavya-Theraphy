{{-- Email clients ignore most modern CSS, so this layout uses tables and inline styles only. --}}
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="color-scheme" content="light">
  <meta name="supported-color-schemes" content="light">
  <title>@yield('title')</title>
  <style>
    @media only screen and (max-width: 480px) {
      .email-outer {
        padding: 0 !important;
      }

      .email-padding {
        padding-left: 20px !important;
        padding-right: 20px !important;
      }

      .email-card {
        border-radius: 0 !important;
      }

      .email-button {
        display: block !important;
        margin: 0 0 10px !important;
        text-align: center !important;
      }
    }
  </style>
</head>

<body style="margin:0; padding:0; background-color:#f2f5f3; -webkit-text-size-adjust:100%;">
  <div style="display:none; max-height:0; overflow:hidden; font-size:1px; line-height:1px; color:#f2f5f3;">
    @yield('preview')
  </div>

  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f2f5f3;">
    <tr>
      <td class="email-outer" align="center" style="padding:32px 16px;">
        <!--[if mso]><table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0"><tr><td><![endif]-->
        <table role="presentation" class="email-card" width="100%" cellpadding="0" cellspacing="0" border="0"
          style="max-width:600px; background-color:#ffffff; border:1px solid #dfe7e2; border-radius:10px; overflow:hidden; font-family:'Segoe UI', Helvetica, Arial, sans-serif; text-align:left;">

          <tr>
            <td class="email-padding" bgcolor="#2c4a3e" style="background-color:#2c4a3e; padding:22px 32px; font-size:18px; font-weight:600; color:#ffffff;">
              {{ config('mail.from.name') }}
            </td>
          </tr>

          <tr>
            <td class="email-padding" style="padding:32px 32px 8px;">
              <h1 style="margin:0 0 8px; font-size:22px; line-height:1.35; font-weight:600; color:#1f332b;">@yield('heading')</h1>
              <p style="margin:0; font-size:15px; line-height:1.6; color:#52635b;">@yield('intro')</p>
              <p style="margin:8px 0 0; font-size:13px; line-height:1.6; color:#6b7a73;">
                Received {{ now('Asia/Kathmandu')->format('d M Y, h:i A') }} (Nepal time)
              </p>
            </td>
          </tr>

          <tr>
            <td class="email-padding" style="padding:16px 32px 32px;">
              @yield('content')
            </td>
          </tr>

          <tr>
            <td class="email-padding" bgcolor="#f7faf8"
              style="background-color:#f7faf8; border-top:1px solid #dfe7e2; padding:18px 32px; font-size:12px; line-height:1.6; color:#6b7a73;">
              Sent automatically from the {{ config('mail.from.name') }} website. Replying to this email will reply to
              {{ $payload['name'] }}.
            </td>
          </tr>
        </table>
        <!--[if mso]></td></tr></table><![endif]-->
      </td>
    </tr>
  </table>
</body>

</html>
