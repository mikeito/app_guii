@extends('layouts.dashboard')
@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Liste des Redevances à valider</h4>
            <h6>Gérer les Redevances</h6>
        </div>


    </div>

    <div class="card">
        <div class="card-body">


            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>

                            <th>N° Dossier</th>
                            <th>Titre du projet </th>
                            <th>Redevance </th>
                            <th>Pénalité </th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recettes as $recette)

                            <tr>


                                <td>0000{{$recette->dossier}}</td>
                                <td>{{$recette->titre}}</td>
                                <td>{{money((int)$recette->mt_apayer)}}</td>
                                <td>{{money((int)$recette->penalite)}}</td>

                                <td>
                                    <a class="me-3" href="{{url('/recette/'.$recette->id_rec.'/validation')}}">
                                        <img src="{{asset('img/icons/eye.svg')}}" alt="img">
                                    </a>


                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@stop
