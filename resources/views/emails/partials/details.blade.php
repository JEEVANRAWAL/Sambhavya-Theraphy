{{-- $details: list of ['label' => string, 'value' => string|null, 'href' => string (optional)]; empty values are skipped --}}
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-top:1px solid #e6ece8;">
  @foreach ($details as $detail)
    @if (filled($detail['value'] ?? null))
      <tr>
        <td width="30%" valign="top"
          style="width:30%; padding:12px 12px 12px 0; border-bottom:1px solid #e6ece8; font-size:14px; line-height:1.5; color:#6b7a73;">
          {{ $detail['label'] }}
        </td>
        <td valign="top"
          style="padding:12px 0; border-bottom:1px solid #e6ece8; font-size:15px; line-height:1.5; color:#1f332b; word-break:break-word; overflow-wrap:anywhere;">
          @isset($detail['href'])
            <a href="{{ $detail['href'] }}" style="color:#2c7a55; text-decoration:underline;">{{ $detail['value'] }}</a>
          @else
            {{ $detail['value'] }}
          @endisset
        </td>
      </tr>
    @endif
  @endforeach
</table>
