@extends('layouts.emaildash')
@section('content')

<div class="content">
    <h1>VALIDATION AVENANT</h1>
<p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px">
    Cher(e), {{$inscrit->nom_dem}},<br>&nbsp; &nbsp;
    &nbsp;&nbsp;Suite a votre demande d'avenant du
    {{$avenant->created_at}}, concernant le dossier
    <strong>{{$dossier->num_d}}:{{$dossier->titre_proj}}</strong>,
    @if ($avenant->statut=='V')
        Nous avons le plaisir de vous informer que votre 
        demande a été acceptée. A cet effet elle passera à 
        la prochaine étape de traitement.
    @else
        Nous vous informons que la demande a été malheureusement refusée.
    @endif
.</p>
@stop
