@php

$validation = null;
if(Session::has('validation')) {
    $validation = Session::get('validation');
}
@endphp
@extends('layouts.dashboard')
@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Liste des Dossiers à traiter</h4>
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
                        @foreach ($demandes as $demande)

                            <tr>


                                <td>{{$demande->num_d}}</td>
                                <td>{{$demande->num}}</td>
                                <td>{{$demande->titre_proj}}</td>

                                <td>
                                    <a class="me-3" href="{{url('/demande/'.$demande->id_dos.'/preview')}}">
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
            @if($validation)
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
                        post("{{route('/demande/print_validation')}}", {dossier: '{{$validation}}', _token: '{{csrf_token()}}'});

                    }
                });
            @endif
        });
    </script>

@stop
