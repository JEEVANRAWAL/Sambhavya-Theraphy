@extends('emails.layout')

@section('title', 'New contact message')
@section('preview', $payload['name'] . ': ' . Str::limit($payload['message'], 90))
@section('heading', 'New contact message')
@section('intro', $payload['name'] . ' sent a message through the contact form on your website.')

@section('content')
  @include('emails.partials.section-title', ['title' => 'Contact details'])
  @include('emails.partials.details', [
      'details' => [
          ['label' => 'Name', 'value' => $payload['name']],
          ['label' => 'Email', 'value' => $payload['email'], 'href' => 'mailto:' . $payload['email']],
          ['label' => 'Phone', 'value' => $payload['phone'], 'href' => 'tel:' . preg_replace('/[^\d+]/', '', $payload['phone'])],
          ['label' => 'Subject', 'value' => $payload['subject']],
      ],
  ])

  @include('emails.partials.section-title', ['title' => 'Message'])
  <div
    style="padding:16px 18px; background-color:#f7faf8; border:1px solid #e6ece8; border-radius:6px; font-size:15px; line-height:1.7; color:#1f332b; word-break:break-word; overflow-wrap:anywhere;">
    {!! nl2br(e($payload['message'])) !!}</div>

  @include('emails.partials.actions', ['replySubject' => 'Re: ' . $payload['subject']])
@endsection
