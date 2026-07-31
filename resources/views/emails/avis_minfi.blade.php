@extends('layouts.emaildash')
@section('content')

<div class="content">
        <h1>AVIS MINFI</h1>
    <p>Cher/chère <span>{{$inscrit->nom_dem}}</span>,</p>
    <p>
        Suite au processus d'avis du minfi concernant
        votre Dossier {{$dossier->num_d}}/{{$dossier->titre_proj}}, <br>
        <strong>
            @if ($dossier->avis_minfi=='F')
                Vous avez reçu un avis favorable
            @endif 
            @if ($dossier->avis_minfi=='D')
                Vous avez reçu un avis Défavorable
            @endif
        </strong>
    </p>
    
</div>
