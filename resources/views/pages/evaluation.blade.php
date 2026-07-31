<?php

$user = Session::get('user');

?>
@extends('layouts.dashboard')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Gestion des Evaluations</h4>
                <h6>Evaluation</h6>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row">

                    <div class="col-lg-12 col-sm-12 col-12">

                        <br><br>

                        <form action="{{ route('/dossier/evaluation/store') }}" method="post" enctype="multipart/form-data">
                            @csrf

                            <input type="hidden" name="evaluation" value="{{$evaluation->id_eval}}">

                            <div class="row">
                                <div class="form-group col-12">
                                        <label>Libelle<span class="text-red">*</span></label>
                                        <input type="text" value="{{$evaluation->libelle}}" readonly>

                                </div>


                            </div>


                            <div class="col-lg-12 col-sm-12 col-12">

                                <div class="row">
                                    <div class="form-group col-6">
                                        <label>Date de début<span class="text-red">*</span></label>
                                        <input type="text" value="{{$evaluation->date_to}}" class="form-control" disabled>

                                    </div>
                                    <div class="form-group col-6">
                                        <label>Date de Fin<span class="text-red">*</span></label>
                                        <input type="text"  value="{{$evaluation->date_fr}}" class="form-control" disabled>

                                    </div>



                                </div>
                                <div class="page-title">
                                    <h4>Ajouter une note</h4>
                                </div>
                                <div class="row">
                                    <div class="form-group col-6">
                                        <label>Utilisateur <span class="text-red">*</span></label>
                                            <select class="select" id="promoteur">
                                                <option>Selectionnez un Utilisateur</option>
                                                @foreach($promoteurs as $promoteur)
                                                    <option value="{{ $promoteur->id_promo }}">{{ $promoteur->nump }} :{{ $promoteur->nom_dem }}</option>
                                                @endforeach

                                            </select>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="card">
                                            <div class="card-header">
                                                <h5 class="card-title">Note (Facultative)</h5>
                                            </div>
                                            <div class="card-body">
                                                <div id="summernote"></div>
                                            </div>
                                        </div>
                                        <input type="hidden" name="note" id="note">
                                    </div>

                                </div>

                                <div class="col-xl-1 col-lg-1 col-md-1 col-sm-2 col-xs-12 float-end">
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <div class="form-group">
                                            <div class="form-group">
                                                <button type="button" id="plus" class="btn btn-sm bg-success text-light pull-right btn-raised fa fa-plus"></button>
                                                <button type="button" id="min" class="btn btn-sm bg-danger text-light pull-right btn-raised fa fa-minus"></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                <div class="col-lg-12">
                                    <div class="data-table table-responsive">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th></th>
                                                    <th>N° Utilisateur</th>
                                                    <th>Nom</th>
                                                    <th>Note</th>

                                                </tr>
                                            </thead>
                                            <tbody id="investisseurs">


                                            </tbody>

                                        </table>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-2">Rapport de contrôle<span class="text-red">*</span></label>
                                    <div class="col-md-10">
                                        <input class="form-control" type="file" required name="file">
                                    </div>
                                </div>



                                <br><br>

                                <div class="col-lg-12">
                                    <button class="btn btn-submit me-2">ENREGISTRER</button>
                                </div>
                            </div>
                        </form>
                    </div>


                </div>

            </div>

        </div>
    </div>
        @stop

        @section('script')
            <script>

               $('#summernote').on('summernote.change', function() {
                    var content = $('#summernote').summernote('code');
                    $('#note').val(content);
                });
                $('#min').click(function () {
                    $('.rem').each(function () {
                        if ($(this).is(':checked'))
                            $(this).parents('tr').remove();

                        $('#check').attr('checked', false);
                    });
                });

                $('#plus').on('click', function(){
                    var promoteur = $('#promoteur').val();
                    var note = $('#note').val();

                    $.ajax({
                        url: "{{ url('/getPromoteur') }}",
                        method: 'get',
                        data: {
                            promoteur: promoteur
                        },
                        success: function (promoteur) {
                            var line = '<tr>' +
                                '<td class="text-center" style="width: 5%"><input type="checkbox" class="rem"></td>' +
                                '<td><input type="hidden" name="promoteurs[]" value="' + promoteur.id_promo + '">' + promoteur.nump + '</td>' +
                                '<td>' + promoteur.nom_dem + '</td>' +
                                '<td><input type="hidden" name="notes[]" value="' + note + '">' + note + '</td>' +
                                '</tr>';

                            $('#investisseurs').append(line);



                        }
                    })
                });
            </script>
        @stop
