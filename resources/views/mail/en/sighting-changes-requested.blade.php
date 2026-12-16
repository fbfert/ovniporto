@extends('mail.en.layout')

@section('title', 'A change to your report')

@section('body')
    {{ $nickname }}, the tower read your report and asked for a change before publishing it:
    <p style="margin:16px 0;padding:14px 18px;border-radius:14px;background:#061121;color:#F4F5E8;">{{ $note }}</p>
    The report stays out of the Logbook until you resubmit it. Your details are already filled in on the form.
@endsection

@section('button')
    <a href="{{ $url }}" style="display:inline-block;background:#54C933;color:#061121;font-weight:600;text-decoration:none;padding:14px 28px;border-radius:999px;">Edit and resubmit</a>
@endsection
