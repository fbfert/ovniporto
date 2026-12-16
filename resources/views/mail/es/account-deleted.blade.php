@extends('mail.es.layout')

@section('eyebrow', 'Hasta la próxima vigilia')
@section('title', 'Cuenta eliminada')

@section('body')
    La cuenta de <strong>{{ $nickname }}</strong> fue eliminada, junto con los relatos y las fotos.
    Si algún día quieres volver, solo tienes que entrar de nuevo con Google: empezamos de cero.
@endsection
