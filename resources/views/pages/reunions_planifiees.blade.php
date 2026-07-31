@extends('layouts.dashboard')
@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Liste Réunions planifiées</h4>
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
                            <th>Objet</th>
                            <th>Début </th>
                            <th>Fin </th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($reunions as $reunion)

                            <tr>


                                <td>{{$reunion->num_re}}</td>
                                <td>{{$reunion->object}}</td>
                                <td>{{$reunion->date_to}}</td>
                                <td>{{$reunion->date_fr}}</td>

                                <td>
                                    <a class="me-3" href="{{url('/reunion/'.$reunion->id_re.'/valider')}}">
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
