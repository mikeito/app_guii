@extends('layouts.dashboard')
@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>@lang('sidebar.agreement_management')</h4>
            <h6>@lang('sidebar.my_requests')</h6>
        </div>


    </div>

    <div class="card">
        <div class="card-body">


            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>

                            <th>@lang('label.num_demande')</th>
                            <th>@lang('label.num_promoteur')</th>
                            <th>@lang('label.titre_projet') </th>

                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($demandes as $demande)

                            <tr>


                                <td>{{$demande->num_d}}</td>
                                <td>{{$demande->num}}</td>
                                <td>{{$demande->titre_proj}}</td>

                                <td>
                                    <a class="me-3" href="{{url('/demande/'.$demande->id_dos.'/preview')}}">
                                        <img src="{{asset('img/icons/eye.svg')}}" alt="img">
                                    </a>
                                    <a class="me-3" href="{{url('/demande/'.$demande->id_dos.'/rescipisse')}}" title="imprimer le rescipisse">
                                        <img src="{{asset('img/icons/printer.svg')}}" alt="img">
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
