<div style="padding-top:28px;">
  <a class="email-button" href="mailto:{{ $payload['email'] }}?subject={{ rawurlencode($replySubject) }}"
    style="display:inline-block; margin:0 8px 0 0; padding:12px 24px; background-color:#2c7a55; border:1px solid #2c7a55; border-radius:6px; font-size:15px; font-weight:600; color:#ffffff; text-decoration:none;">Reply
    by email</a>
  <a class="email-button" href="tel:{{ preg_replace('/[^\d+]/', '', $payload['phone']) }}"
    style="display:inline-block; margin:0; padding:12px 24px; background-color:#ffffff; border:1px solid #2c7a55; border-radius:6px; font-size:15px; font-weight:600; color:#2c7a55; text-decoration:none;">Call</a>
</div>
