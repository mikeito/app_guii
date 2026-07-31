@extends('layouts.dashboard')
@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Liste des dossiers à traiter /MINFI</h4>
            <h6>Gérer les Dossiers</h6>
        </div>


    </div>

    <div class="card">
        <div class="card-body">


            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>

                            <th>N° Dossier</th>
                            <th>N° Utilisateur</th>
                            <th>Titre du projet </th>

                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dossiers as $dossier)

                            <tr>


                                <td>{{$dossier->num_d}}</td>
                                <td>{{$dossier->nump}}</td>
                                <td>{{$dossier->titre_proj}}</td>

                                <td>
                                    <a class="me-3" href="{{url('/dossier/'.$dossier->id_dos.'/avis_minfi')}}">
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
