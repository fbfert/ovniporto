@extends('mail.en.layout')

@section('eyebrow', 'The control tower says thanks')
@section('title', 'Offer received')

@section('body')
    Hi, {{ $name }}. We got your offer to help with the origin research: the Atlas of UFO Ports and the Cachi dossier.
    The team reads every message and will reply to this email when there is a task that matches what you offered.
    If you change your mind, use the link at the end of this email: your offer and your data are erased.
@endsection

@section('unsubscribe', $unsubscribeUrl)
