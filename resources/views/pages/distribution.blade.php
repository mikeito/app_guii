<?php

$user = Session::get('user');

?>
@extends('layouts.dashboard')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Gestion des agréments</h4>
                <h6>Distribution</h6>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row">

                    <div class="col-lg-12 col-sm-12 col-12">

                        <br><br>

                        <form action="{{ route('/distribution/store') }}" method="post" enctype="multipart/form-data">
                            @csrf


                            <div class="col-lg-12 col-sm-12 col-12">
                                <div class="row">
                                    <div class="form-group col-6">
                                        <label>@lang('label.date') <span class="text-red"></span></label>
                                        <input type="date" class="form-control" name="date" id="date">

                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-12">
                                        <label>Dossiers <span class="text-red">*</span></label>
                                        <select class="select" name="dossier" id="nat_jur">
                                            <option>Selectionnez un dossier</option>
                                            @foreach ($dossiers as $dossier)
                                                <option value="{{ $dossier->id_dos }}">{{ $dossier->inscrit }} : {{ $dossier->num_d }} : {{$dossier->titre_proj}}</option>
                                            @endforeach
                                        </select>

                                    </div>


                                </div>
                                <div class="row">
                                    <div class="form-group col-12">
                                        <label>Evaluateur <span class="text-red">*</span></label>
                                        <select class="select" name="traitant">
                                            <option>Selectionnez Un Evaluateur</option>
                                            @foreach ($users as $traitant)
                                                <option value="{{ $traitant->iduser }}">{{$traitant->username}}</option>
                                            @endforeach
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
