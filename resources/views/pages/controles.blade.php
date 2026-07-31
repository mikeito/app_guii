@extends('layouts.dashboard')
@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Rapports</h4>
            <h6>Controles</h6>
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
                            <th>@lang('label.statut') </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($controles as $controle)

                            <tr>


                                <td>{{$controle->num_c}}</td>
                                <td>{{$controle->libelle}}</td>
                                <td>{{$controle->date_to}}</td>
                                <td>{{$controle->date_fr}}</td>

                                @if ($controle->date_eff===NULL)
                                <td class="text-warning">Planifié</td>
                                @else
                                <td class="text-success">Effectué</td>

                                @endif
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@stop
