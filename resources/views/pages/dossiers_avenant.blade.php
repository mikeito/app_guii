@extends('layouts.dashboard')
@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h6>Gestion Des Avenants</h6>
            <h4>Génération Avenant</h4>
        </div>


    </div>

    <div class="card">
        <div class="card-body">


            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>

                            <th>N° Avenant</th>
                            <th>N° Dossier</th>
                            <th>Utilisateur</th>
                            <th>type</th>

                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($avenants as $avenant)

                            <tr>


                                <td>{{$avenant->num_a}}</td>
                                <td>{{$avenant->dossier}}</td>
                                <td>{{$avenant->inscrit}}</td>
                                <td>{{$avenant->type}}</td>

                                <td>
                                    <a class="me-3" href="{{url('/avenant/'.$avenant->id_av.'/generer')}}">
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
