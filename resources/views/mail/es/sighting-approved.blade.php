@extends('mail.es.layout')

@section('eyebrow', 'Aprobado por la torre')
@section('title', 'Tu relato está en el Libro')

@section('body')
    {{ $nickname }}, la torre revisó tu relato y ya está en el Libro de avistamientos,
    con el punto en el mapa y solo tu apodo. Envía la postal a quien también mira el cielo de Lages.
@endsection

@section('button')
    <a href="{{ $url }}" style="display:inline-block;background:#54C933;color:#061121;font-weight:600;text-decoration:none;padding:14px 28px;border-radius:999px;">Ver en el Libro</a>
@endsection
