<?php

$user = Session::get('user');

?>
@extends('layouts.dashboard')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>@lang("label.gestion_avenants")</h4>
                <h6>@lang("label.archives")</h6>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row">

                    <div class="col-lg-12 col-sm-12 col-12">

                        <br><br>

                        <form action="{{ route('/avenant/archiverAvenant') }}" method="post" enctype="multipart/form-data">
                            @csrf


                            <div class="row">
                                <div class="form-group col-12">
                                    <label>@lang("label.dossier") <span class="text-red">*</span></label>
                                    <input type="text" value="{{ $dossier->inscrit }} : {{ $dossier->num_d }} : {{$dossier->titre_proj}}" disabled>

                                </div>


                            </div>
                            <div class="col-lg-12 col-sm-12 col-12">
                                
                                <input type="hidden" name="avenant" value="{{$avenant->id_av}}">
                                
                                <div class="form-group row">
                                    <label class="col-form-label col-md-2">@lang("label.archives")<span class="text-red">*</span></label>
                                    <div class="col-md-10">
                                        <input class="form-control" type="file" required name="file">
                                    </div>
                                </div>
                                <br><br>

                                <div class="col-lg-12">
                                    
                                    <button class="btn btn-submit me-2"><i class="fa fa-save"></i>@lang('label.save')</button>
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
