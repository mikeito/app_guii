@extends('layouts.dashboard')
@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>@lang("sidebar.amendment_management")</h4>
            <h6>@lang("sidebar.amendment_generated")</h6>
        </div>


    </div>

    <div class="card">
        <div class="card-body">


            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>

                            <th>@lang("label.num_avenant")</th>
                            <th>@lang("label.num_dossier")</th>
                            <th>@lang("label.promoteur")</th>
                            <th>Type</th>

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
                                        <a class="me-3" href="{{url('/avenant/'.$avenant->id_av.'/imprimer')}}"> Imprimer
                                            <img src="{{asset('img/icons/printer.svg')}}" alt="img">
                                        </a>
                                        <a class="me-3" href="{{url('/avenant/'.$avenant->id_av.'/archiver')}}"> Archiver
                                            <img src="{{asset('img/icons/notification-bing.svg')}}" alt="img">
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
