@extends('layouts.dashboard')
@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Génération Convention</h4>
            <h6>Gérer les Dossiers</h6>
        </div>


    </div>

    <div class="card">
        <div class="card-body">


            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>

                            <th>N° @lang('label.convention')</th>
                            <th>N° @lang('label.dossier')</th>
                            <th>Expiration</th>

                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($conventions as $convention)

                            <tr>


                                <td>{{$convention->num_conv}}</td>
                                <td>{{$convention->dossier}}</td>
                                <td>{{$convention->expiration}}</td>

                                <td>
                                        <a class="me-3" href="{{url('/dossier/'.$convention->id_conv.'/imprimer')}}"> @lang('label.print')
                                            <img src="{{asset('img/icons/printer.svg')}}" alt="img">
                                        </a>
                                        <a class="me-3" href="{{url('/dossier/'.$convention->id_conv.'/archiver')}}"> Archives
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
