@extends('layouts.emaildash')
@section('content')

<div class="content">
    <h1>RELANCE !</h1>
    <p>Cher/chère <span>{{$inscrit->nom_dem}}</span>,</p>
    Suite au processus d'avis du minfi concernant
        votre Dossier {{$dossier->num_d}}/{{$dossier->titre_proj}}, a reçu un avis <i class="warn">défavorable. </i><br>
    <p>Le motif du rejet est le suivant:</p>
    <i class="warn">{!!$justif!!}</i></i>
    
</div>
@stop