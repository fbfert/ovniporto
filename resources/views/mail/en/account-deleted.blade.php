@extends('mail.en.layout')

@section('eyebrow', 'Until the next skywatch')
@section('title', 'Account deleted')

@section('body')
    The account of <strong>{{ $nickname }}</strong> has been deleted, along with its reports and photos.
    If you ever want to come back, just sign in with Google again: we start from scratch.
@endsection
