@extends('layouts.emaildash')
@section('content')

<div class="content">
    <h1>Demande Validée !</h1>

      Cher/chère {{$promoteur->nom_dem}}, Votre demande à été validé avec succès. <br>
      A cet effet, vous êtes désormais Utilisateur. <br>
      <ul>
          <li>Numero d'utilisateur: {{ $promoteur->nump }}</li>
          <li>Numero de votre dossier: {{ $dossier->num_d }}</li>
      </ul>

    </div>
    @stop
