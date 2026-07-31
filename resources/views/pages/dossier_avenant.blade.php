<?php

$user = Session::get('user');

?>
@extends('layouts.dashboard')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Gestion des Avenants</h4>
                <h6>Génération</h6>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row">

                    <div class="col-lg-12 col-sm-12 col-12">

                        <br><br>

                        <form action="{{ route('/avenant/printConvention') }}" method="post" enctype="multipart/form-data">
                            @csrf

                            <div class="row">
                                <div class="form-group col-6">
                                    <label>@lang('label.date') <span class="text-red"></span></label>
                                    <input type="date" class="form-control" name="date" id="date">
                        
                                </div>
                            </div>

                            <div class="row">
                                <div class="form-group col-12">
                                    <label>Dossier <span class="text-red">*</span></label>
                                    <input type="text" value="{{ $dossier->inscrit }} : DS000{{ $dossier->num_d }} : {{$dossier->titre_proj}}" disabled>

                                </div>


                            </div>
                            <div class="col-lg-12 col-sm-12 col-12">
                                <div class="row">
                                    <div class="form-group col-12">
                                        <label>Langue <span class="text-red">*</span></label>
                                        <select class="select" name="lang">
                                            <option>Selectionnez une langue</option>
                                                <option value="fr">Français</option>
                                                <option value="en">Anglais</option>
                                        </select>

                                    </div>


                                </div>
                                <input type="hidden" name="dossier" value="{{$dossier->id_dos}}">
                                <div class="row">
                                    <div class="form-group col-12">
                                        <label>Type de promoteur <span class="text-red">*</span></label>
                                        <input type="text" value="{{$type}}" disabled>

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
                
            </script>
        @stop
