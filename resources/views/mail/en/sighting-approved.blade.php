@extends('mail.en.layout')

@section('eyebrow', 'Cleared by the tower')
@section('title', 'Your report is in the Logbook')

@section('body')
    {{ $nickname }}, the tower checked your report and it is now in the Sightings Logbook,
    with its point on the map and only your nickname. Send the postcard to someone else who looks up at the sky over Lages.
@endsection

@section('button')
    <a href="{{ $url }}" style="display:inline-block;background:#54C933;color:#061121;font-weight:600;text-decoration:none;padding:14px 28px;border-radius:999px;">See it in the Logbook</a>
@endsection
