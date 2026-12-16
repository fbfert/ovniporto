@extends('mail.es.layout')

@section('eyebrow', 'La torre te extraña')
@section('title', 'Tu cuenta va a ser anonimizada')

@section('body')
    {{ $nickname }}, hace tiempo que no entras al OVNIPORTO. Para no guardar datos de quien ya no usa
    el sitio, el día <strong>{{ $anonymizeOn }}</strong> tu cuenta va a ser anonimizada: se borran el nombre, el correo,
    la foto y el vínculo con Google. Los relatos publicados siguen en el Libro con tu apodo.<br><br>
    ¿Quieres conservar la cuenta? Solo tienes que entrar con Google antes de esa fecha.
@endsection

@section('button')
    <a href="{{ $url }}" style="display:inline-block;background:#54C933;color:#061121;font-weight:600;text-decoration:none;padding:14px 28px;border-radius:999px;">Entrar y conservar la cuenta</a>
@endsection
