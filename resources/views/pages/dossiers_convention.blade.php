@php

$relance = null;
if(Session::has('relance')) {
    $relance = Session::get('relance');
}
@endphp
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

                            <th>N° Dossier</th>
                            <th>N° Utilisateur</th>
                            <th>Titre du projet </th>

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
                                    @if($dossier->avis_minfi=='F')
                                        <a class="me-3" href="{{url('/dossier/'.$dossier->id_dos.'/convention')}}">Convention
                                            <img src="{{asset('img/icons/printer.svg')}}" alt="img">
                                        </a>
                                        <a class="me-3" href="{{url('/dossier/'.$dossier->id_dos.'/draft')}}">Brouillon
                                            <img src="{{asset('img/icons/printer.svg')}}" alt="img">
                                        </a>
                                    @else
                                        <a class="me-3" href="{{url('/dossier/'.$dossier->id_dos.'/relance')}}">
                                            <img src="{{asset('img/icons/notification-bing.svg')}}" alt="img">
                                        </a>
                                    @endif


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
            @if($relance)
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
                        post("{{route('/dossier/print_relance')}}", {dossier: '{{$relance}}', _token: '{{csrf_token()}}'});

                    }
                });
            @endif
        });
    </script>

@stop
