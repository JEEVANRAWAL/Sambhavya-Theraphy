@extends('emails.layout')

@section('title', 'New questionnaire submission')
@section('preview', $payload['name'] . ' completed the questionnaire and is waiting to be contacted.')
@section('heading', 'New questionnaire submission')
@section('intro', $payload['name'] . ' completed the questionnaire and is waiting to be contacted.')

@section('content')
  @include('emails.partials.section-title', ['title' => 'Client details'])
  @include('emails.partials.details', [
      'details' => [
          ['label' => 'Name', 'value' => $payload['name']],
          ['label' => 'Email', 'value' => $payload['email'], 'href' => 'mailto:' . $payload['email']],
          ['label' => 'Phone', 'value' => $payload['phone'], 'href' => 'tel:' . preg_replace('/[^\d+]/', '', $payload['phone'])],
          ['label' => 'Address', 'value' => $payload['address'] ?? null],
          ['label' => 'Therapy type', 'value' => Str::ucfirst($payload['booking_type'] ?? '')],
      ],
  ])

  @include('emails.partials.section-title', ['title' => 'Answers'])
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-top:1px solid #e6ece8;">
    @foreach ($payload['report'] as $item)
      <tr>
        <td valign="top" width="28"
          style="width:28px; padding:14px 0; border-bottom:1px solid #e6ece8; font-size:14px; line-height:1.5; color:#6b7a73;">
          {{ $loop->iteration }}.
        </td>
        <td valign="top"
          style="padding:14px 0; border-bottom:1px solid #e6ece8; word-break:break-word; overflow-wrap:anywhere;">
          <div style="font-size:14px; line-height:1.5; color:#52635b;">{{ $item['question'] }}</div>
          @if (blank($item['answer']))
            <div style="padding-top:4px; font-size:15px; line-height:1.5; color:#6b7a73;">Not answered</div>
          @else
            @foreach ((array) $item['answer'] as $answer)
              <div style="padding-top:4px; font-size:15px; line-height:1.5; font-weight:600; color:#1f332b;">
                {{ $answer }}</div>
            @endforeach
          @endif
        </td>
      </tr>
    @endforeach
  </table>

  @include('emails.partials.actions', ['replySubject' => 'Your questionnaire with ' . config('mail.from.name')])
@endsection
