@extends('mail.es.layout')

@section('title', 'Relato recibido')

@section('body')
    Tu relato llegó a la torre de control y está en revisión, {{ $nickname }}.
    Te llega un correo cuando se apruebe o si la torre pide algún ajuste.
@endsection
