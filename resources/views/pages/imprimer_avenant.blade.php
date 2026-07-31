<?php

$user = Session::get('user');

?>
@extends('layouts.dashboard')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Gestion des Avenants</h4>
                <h6>Impression avenant</h6>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row">

                    <div class="col-lg-12 col-sm-12 col-12">

                        <br><br>

                        <form action="{{ route('/avenant/printAvenant') }}" method="post" enctype="multipart/form-data">
                            @csrf


                            <div class="row">
                                <div class="form-group col-12">
                                    <label>Dossier <span class="text-red">*</span></label>
                                    <input type="text" value="{{ $dossier->inscrit }} : {{ $dossier->num_d }} : {{$dossier->titre_proj}}" disabled>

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
                                <input type="hidden" name="avenant" value="{{$avenant->id_av}}">
                               
                                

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
                
            </script>
        @stop
