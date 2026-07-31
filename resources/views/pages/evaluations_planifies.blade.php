@extends('layouts.dashboard')
@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Liste Evaluations planifiées</h4>
            <h6>Gestion des Evaluations</h6>
        </div>


    </div>

    <div class="card">
        <div class="card-body">


            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>

                            <th>N°</th>
                            <th>libelle</th>
                            <th>Début </th>
                            <th>Fin </th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($evaluations as $evaluation)

                            <tr>


                                <td>{{$evaluation->num_ev}}</td>
                                <td>{{$evaluation->libelle}}</td>
                                <td>{{$evaluation->date_to}}</td>
                                <td>{{$evaluation->date_fr}}</td>

                                <td>
                                    <a class="me-3" href="{{url('/dossier/'.$evaluation->id_eval.'/evaluation')}}">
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
