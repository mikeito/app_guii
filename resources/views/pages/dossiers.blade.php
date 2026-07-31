@extends('layouts.dashboard')
@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>@lang("sidebar.reports")</h4>
            <h6>@lang("label.dossiers")</h6>
        </div>


    </div>

    <div class="card">
        <div class="card-body">


            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>

                            <th>@lang("label.num_dossier")</th>
                            <th>@lang("label.promoteur")</th>
                            <th>@lang("label.titre_projet")</th>
                            <th>@lang("label.statut")</th>
                            <th>Type</th>

*                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dossiers as $dossier)

                            <tr>
                                <td>{{$dossier->num_d}}</td>
                                <td>{{$dossier->nump}}</td>
                                <td>{{$dossier->titre_proj}}</td>
                                <td>{{$dossier->statut}}</td>
                                <td>{{$dossier->type_d}}</td>



                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@stop
