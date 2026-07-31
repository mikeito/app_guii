@extends('layouts.dashboard')
@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>@lang('sidebar.agreement_management')</h4>
            <h6>@lang('sidebar.request_relaunch')</h6>
        </div>


    </div>

    <div class="card">
        <div class="card-body">


            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>

                            <th>@lang('label.num_dossier')</th>
                            <th>@lang('label.num_promoteur')</th>
                            <th>@lang('label.titre_projet') </th>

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
                                    <a class="me-3" href="{{url('/dossier/'.$dossier->id_dos.'/relancer')}}">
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
