
@extends('layouts.emaildash')
@section('content')

<div class="content">
    <h1>Bienvenue sur notre plateforme !</h1>
    <p>Cher/chère <span>{{$inscrit->nom_dem}}</span>,</p>
    <p>
        Vous avez été inscrit avec succès ! <br>
<br>
    Voici vos identifiants : <br>
    <i><br>
    * Numéro d'inscrit : {{ $inscrit->num_i }} <br>
    * Identifiant : {{ $user->username }} <br>
    * Mot de passe : {{$password }} <br>
    </i> <br>
    </p>
    
</div>
@stop





