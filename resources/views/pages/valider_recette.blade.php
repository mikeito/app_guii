<?php

$user = Session::get('user');

?>
@extends('layouts.dashboard')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Gestion des Recette</h4>
                <h6>Validation</h6>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row">

                    <div class="col-lg-12 col-sm-12 col-12">

                        <br><br>

                        <form action="{{ route('/recette/valider') }}" method="post" enctype="multipart/form-data">
                            @csrf


                            <div class="row">
                                <div class="form-group col-12">
                                    <label>Dossier <span class="text-red">*</span></label>
                                    <input type="text" value="{{ $recette->inscrit }} : DS000{{ $recette->dossier }} : {{$recette->titre}}" disabled>

                                </div>


                            </div>
                            <div class="col-lg-12 col-sm-12 col-12">

                                <input type="hidden" name="recette" value="{{$recette->id_rec}}">
                                <div class="row">
                                    <div class="form-group col-12">
                                        <label>Montant Recette : <span class="text-red">*</span></label>
                                        <input type="text" value="{{money($recette->mt_apayer)}}" disabled>

                                    </div>

                                    <div class="form-group col-12">
                                        <label>Montant Pénalité : <span class="text-red">*</span></label>
                                        <input type="text" value="{{money($recette->penalite)}}" disabled>

                                    </div>


                                </div>

                                <div class="row">


                                    <div class="form-group col-12">
                                        <label class="col-form-label col-md-2">Reçu <span class="text-red">*</span></label>
                                        <div class="col-md-10">
                                            <a href="http://127.0.0.1:8000/storage/recette/{{$recette->f_recu}}" target="_blank" rel="noopener noreferrer"><i class="fa fa-download"></i></a>
                                        </div>
                                    </div>

                                    <div class="form-group col-6">
                                        <label>Valider ? <span class="text-red">*</span></label>
                                        <select class="select" name="statut">
                                            <option>Selectionnez un Statut</option>
                                                <option value="V">Valider</option>
                                                <option value="R">Rejeter</option>
                                        </select>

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
