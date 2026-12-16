@extends('mail.es.layout')

@section('eyebrow', 'La torre de control agradece')
@section('title', 'Oferta recibida')

@section('body')
    Hola, {{ $name }}. Recibimos tu oferta para ayudar en la investigación del origen: el Atlas de los Ovnipuertos y el dossier de Cachi.
    El equipo lee cada mensaje y responde a este correo cuando haya una tarea que encaje con lo que ofreciste.
    Si cambias de idea, usa el enlace al final de este correo: tu oferta y tus datos se borran.
@endsection

@section('unsubscribe', $unsubscribeUrl)
