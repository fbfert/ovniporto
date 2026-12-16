@extends('mail.es.layout')

@section('title', 'Relato no publicado')

@section('body')
    {{ $nickname }}, la torre leyó tu relato y decidió no publicarlo en el Libro. El motivo:
    <p style="margin:16px 0;padding:14px 18px;border-radius:14px;background:#061121;color:#F4F5E8;">{{ __($reason) }}</p>
    Si viste otra cosa en el cielo, el camino para reportarla sigue abierto.
@endsection
