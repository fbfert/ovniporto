@extends('mail.en.layout')

@section('eyebrow', 'The tower misses you')
@section('title', 'Your account will be anonymized')

@section('body')
    {{ $nickname }}, you haven't signed in to OVNIPORTO in a long time. So we don't keep data from people who no longer
    use the site, on <strong>{{ $anonymizeOn }}</strong> your account will be anonymized: your name, email,
    photo and the link to Google are erased. Your published reports stay in the Logbook under your nickname.<br><br>
    Want to keep the account? Just sign in with Google before that date.
@endsection

@section('button')
    <a href="{{ $url }}" style="display:inline-block;background:#54C933;color:#061121;font-weight:600;text-decoration:none;padding:14px 28px;border-radius:999px;">Sign in and keep my account</a>
@endsection
