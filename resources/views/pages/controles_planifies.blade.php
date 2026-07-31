@extends('layouts.dashboard')
@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>@lang('sidebar.control_management')</h4>
            <h6>@lang('sidebar.list_of_planned_controls')</h6>
        </div>


    </div>

    <div class="card">
        <div class="card-body">


            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>

                            <th>N°</th>
                            <th>@lang('label.libelle')</th>
                            <th>@lang('label.debut') </th>
                            <th>@lang('label.finn') </th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($controles as $controle)

                            <tr>


                                <td>{{$controle->num_c}}</td>
                                <td>{{$controle->libelle}}</td>
                                <td>{{$controle->date_to}}</td>
                                <td>{{$controle->date_fr}}</td>

                                <td>
                                    <a class="me-3" href="{{url('/dossier/'.$controle->id_cont.'/controle')}}">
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
