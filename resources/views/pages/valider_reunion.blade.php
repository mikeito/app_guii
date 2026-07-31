<?php

$user = Session::get('user');

?>
@extends('layouts.dashboard')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Gestion des Agréments</h4>
                <h6>Reunion</h6>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row">

                    <div class="col-lg-12 col-sm-12 col-12">

                        <br><br>

                        <form action="{{ route('/valider_reunion/store') }}" method="post" enctype="multipart/form-data">
                            @csrf

                            <input type="hidden" name="reunion" value="{{$reunion->id_re}}">
                            
                            <div class="row">
                                <div class="form-group col-12">
                                        <label>Objet<span class="text-red">*</span></label>
                                        <input type="text" value="{{$reunion->object}}" disabled>
    
                                </div>


                            </div>

                            
                            <div class="col-lg-12 col-sm-12 col-12">

                                <div class="row">
                                    <div class="form-group col-6">
                                        <label>Date de début<span class="text-red">*</span></label>
                                        <input type="text" value="{{$reunion->date_to}}" class="form-control" disabled>

                                    </div>
                                    <div class="form-group col-6">
                                        <label>Date de Fin<span class="text-red">*</span></label>
                                        <input type="text"  value="{{$reunion->date_fr}}" class="form-control" disabled>

                                    </div>

                                    

                                </div>

                                <div class="card">
                                    <div class="card-body">
                            
                            
                                        <div class="table-responsive">
                                            <table class="table">
                                                <thead>
                                                    <tr>
                            
                                                        <th>N° Dossier</th>
                                                        <th>titre projet</th>
                                                       
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($dossiers as $dossier)
                            
                                                        <tr>
                            
                            
                                                            <td>{{$dossier->num_d}}</td>
                                                            <td>{{$dossier->titre_proj}}</td>
                                                            
                                                        </tr>
                                                    @endforeach
                            
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                

                                <div class="form-group row">
                                    <label class="col-form-label col-md-2">Rapport de reunion<span class="text-red">*</span></label>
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
                const checkboxes = $('input[type="checkbox"]');
                checkboxes.on('change', function() {

                    function areAllCheckboxesChecked() {
                        return checkboxes.filter(':checked').length === checkboxes.length;
                    }

                    // Example usage:
                    if (areAllCheckboxesChecked()) {
                        $('#conformite').val("CONFORME");
                    } else {
                        $('#conformite').val("NON CONFORME");
                    }
                });
            </script>
        @stop
