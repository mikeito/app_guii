<?php

$user = Session::get('user');

?>
@extends('layouts.dashboard')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>@lang('sidebar.agreement_management')</h4>
                <h6>@lang('label.brouillon')</h6>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row">

                    <div class="col-lg-12 col-sm-12 col-12">

                        <br><br>

                        <form action="{{ route('/dossier/printDraft') }}" method="post" enctype="multipart/form-data">
                            @csrf


                            <div class="row">
                                <div class="form-group col-12">
                                    <label>@lang('label.dossier') <span class="text-red">*</span></label>
                                    <input type="text" value="{{ $dossier->inscrit }} : {{ $dossier->num_d }} : {{$dossier->titre_proj}}" disabled>

                                </div>


                            </div>
                            <div class="col-lg-12 col-sm-12 col-12">
                                <div class="row">
                                    <div class="form-group col-12">
                                        <label>@lang('label.langue') <span class="text-red">*</span></label>
                                        <select class="select" name="lang" required>
                                            <option>@lang('label.select_langue')</option>
                                                <option value="fr">@lang('label.francais')</option>
                                                <option value="en">@lang('label.anglais')</option>
                                        </select>

                                    </div>


                                </div>
                                <input type="hidden" name="dossier" value="{{$dossier->id_dos}}">
                                <div class="row">
                                    <div class="form-group col-6">
                                        <label>@lang('label.type_promoteur') <span class="text-red">*</span></label>
                                        <input type="text" value="{{$type}}" disabled>

                                    </div>

                                    <div class="form-group col-6">
                                        <label>@lang('label.duree') <span class="text-red">*</span></label>
                                        <input type="number" class="form-control" name="duree" required>

                                    </div>



                                </div>
                                @if ($dossier->type_conv=="N")
                                <div class="row">
                                    <div class="form-group col-12">
                                        <label>@lang('label.category') <span class="text-red">*</span></label>
                                        <select class="select" name="categorie">
                                            <option>Selectionnez une catégorie</option>
                                            <option value="A">@lang('label.category') A</option>
                                            <option value="B">@lang('label.category') B</option>
                                            <option value="C">@lang('label.category') C</option>
                                        </select>

                                    </div>


                                </div>

                                @endif

                                <br><br>

                                <div class="col-lg-12">

                                    <button class="btn btn-submit me-2"><i class="fa fa-save"></i>@lang('label.print')</button>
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
