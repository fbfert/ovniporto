@extends('mail.en.layout')

@section('title', 'Report not published')

@section('body')
    {{ $nickname }}, the tower read your report and decided not to publish it in the Logbook. The reason:
    <p style="margin:16px 0;padding:14px 18px;border-radius:14px;background:#061121;color:#F4F5E8;">{{ __($reason) }}</p>
    If you see something else in the sky, the way to report it is still open.
@endsection
