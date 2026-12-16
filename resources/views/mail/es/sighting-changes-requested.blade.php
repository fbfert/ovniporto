@extends('mail.es.layout')

@section('title', 'Un ajuste en el relato')

@section('body')
    {{ $nickname }}, la torre leyó tu relato y pidió un ajuste antes de publicarlo:
    <p style="margin:16px 0;padding:14px 18px;border-radius:14px;background:#061121;color:#F4F5E8;">{{ $note }}</p>
    El relato queda fuera del Libro hasta que lo reenvíes. Tus datos ya están cargados en el formulario.
@endsection

@section('button')
    <a href="{{ $url }}" style="display:inline-block;background:#54C933;color:#061121;font-weight:600;text-decoration:none;padding:14px 28px;border-radius:999px;">Ajustar y reenviar</a>
@endsection
