@extends('mail.en.layout')

@section('title', 'Report received')

@section('body')
    Your report has reached the control tower and is under review, {{ $nickname }}.
    You'll get an email when it is approved or if the tower asks for a change.
@endsection
