@php

$avt = null;

if(Session::has('avt')) {
    $avenant = Session::get('avt');
}
@endphp
@extends('layouts.dashboard')
@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h6>Gestion Des Avenants</h6>
            <h4>Liste des Avenants à valider</h4>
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
                                    <a class="me-3" href="{{url('/avenant/'.$avenant->id_av.'/valider')}}">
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
@section('script')
    <script>
        $(document).ready(function () {
            @if($avt)
                swal({
                    icon: 'warning',
                    title: "@lang('label.print')",
                    text: "Voulez vous imprimer la notification",
                    closeOnClickOutside: false,
                    allowOutsideClick: false,
                    closeOnEsc: false,
                    buttons: {
                        cancel: {
                            text: " @lang('confirm.no')",
                            value: false,
                            visible: true,
                            closeModal: true,
                            className: "btn bg-red fa fa-close"
                        },
                        confirm: {
                            text: " @lang('confirm.yes')",
                            value: true,
                            visible: true,
                            closeModal: true,
                            className: "btn bg-green fa fa-check"
                        },
                    },
                }).then(function (isConfirm) {
                    if (isConfirm) {
                        post("{{route('/dossier/print_avenant')}}", {avenant: '{{$avt}}', _token: '{{csrf_token()}}'});

                    }
                });
            @endif
        });
    </script>

@stop
