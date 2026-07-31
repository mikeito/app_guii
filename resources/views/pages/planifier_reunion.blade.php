<?php

$user = Session::get('user');

?>
@extends('layouts.dashboard')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Gestion des Agréments</h4>
                <h6>Planification reunion</h6>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row">

                    <div class="col-lg-12 col-sm-12 col-12">

                        <br><br>

                        <form action="{{ route('/planifier_reunion/store') }}" method="post" enctype="multipart/form-data">
                            @csrf

                            
                            <div class="row">


                                    

                                <div class="form-group col-12">
                                    <label>Objet<span class="text-red">*</span></label>
                                    <input type="text" name="objet" required>

                                </div>


                            </div>
                            <div class="row">
                                <div class="form-group col-12">
                                    <label>Dossiers <span class="text-red">*</span></label>
                                        <select class="select" name="dossier" id="dossier">
                                            <option>Selectionnez un dossier</option>
                                            @foreach($dossiers as $dossier)
                                                <option value="{{ $dossier->id_dos }}">{{ $dossier->num_d }} :{{ $dossier->titre_proj }}</option>
                                            @endforeach
                                                
                                        </select>
                                </div>


                            </div>

                            <div class="col-lg-12 col-sm-12 col-12">

                                <div class="row">
                                    <div class="form-group col-6">
                                        <label>Date de début<span class="text-red">*</span></label>
                                        <input type="datetime-local" name="to" class="form-control" required>

                                    </div>
                                    <div class="form-group col-6">
                                        <label>Date de Fin<span class="text-red">*</span></label>
                                        <input type="datetime-local" name="from" class="form-control" required>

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
                                                        <th>N° Dossier</th>
                                                        <th>Titre du projet</th>
                                                        
                                                    </tr>
                                                </thead>
                                                <tbody id="dossiers">
            
            
                                                </tbody>
                                                
                                            </table>
                                        </div>
                                    </div>
                                    <br>
                                    <br>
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

                $('#min').click(function () {
                    $('.rem').each(function () {
                        if ($(this).is(':checked'))
                            $(this).parents('tr').remove();

                        $('#check').attr('checked', false);
                    });
                });

                $('#plus').on('click', function(){
                    var dossier = $('#dossier').val();

                    $.ajax({
                        url: "{{ url('/getDossier') }}",
                        method: 'get',
                        data: {
                            dossier: dossier
                        },
                        success: function (dossier) {
                            var line = '<tr>' +
                                '<td class="text-center" style="width: 5%"><input type="checkbox" class="rem"></td>' +
                                '<td><input type="hidden" name="dossiers[]" value="' + dossier.id_dos + '">' + dossier.num_d + '</td>' +
                                '<td>' + dossier.titre_proj + '</td>' +
                                '</tr>';

                            $('#dossiers').append(line);


                        
                        }
                    })
                });


            </script>
        @stop
