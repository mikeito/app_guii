<?php

$user = Session::get('user');

?>
@extends('layouts.dashboard')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Gestion des agréments</h4>
                <h6>Relance</h6>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row">

                    <div class="col-lg-12 col-sm-12 col-12">

                        <br><br>

                        <form action="{{ route('/dossiers/relance/store') }}" method="post" enctype="multipart/form-data">
                            @csrf


                            <div class="row">
                                <div class="form-group col-12">
                                    <label>Dossier <span class="text-red">*</span></label>
                                    <input type="text" value="{{ $dossier->promoteur }} : {{ $dossier->num_d }} : {{$dossier->titre_proj}}" disabled>

                                </div>


                            </div>
                            <div class="col-lg-12 col-sm-12 col-12">

                                <div class="form-group row">
                                    <label class="col-form-label col-md-2">Fiche dees transmission MINFI <span class="text-red">*</span></label>
                                    <div class="col-md-10">
                                        <a href="http://127.0.0.1:8000/storage/demandes/{{$dossier->fr_minfi}}" target="_blank" rel="noopener noreferrer"><i class="fa fa-download"></i></a>
                                    </div>
                                </div>
                                <input type="hidden" name="dossier" value="{{$dossier->id_dos}}">
                                <div class="row">

                                    <div class="col-md-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h5 class="card-title">Motif de la relance</h5>
                                            </div>
                                            <div class="card-body">
                                                <div id="summernote"></div>
                                            </div>
                                        </div>
                                        <input type="hidden" name="justif" id="justif">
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
                    $('#justif').val(content);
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
