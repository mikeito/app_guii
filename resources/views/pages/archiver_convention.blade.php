<?php

$user = Session::get('user');

?>
@extends('layouts.dashboard')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>@lang("sidebar.agreement_management")</h4>
                <h6>@lang("sidebar.archives")</h6>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row">

                    <div class="col-lg-12 col-sm-12 col-12">

                        <br><br>

                        <form action="{{ route('/dossier/archiverConvention') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="form-group col-6">
                                    <label>@lang('label.date') <span class="text-red"></span></label>
                                    <input type="date" class="form-control" name="date" id="date">

                                </div>
                                
                            </div>

                            <div class="row">
                                <div class="form-group col-12">
                                    <label>@lang("label.dossier") <span class="text-red">*</span></label>
                                    <input type="text" value="{{ $dossier->inscrit }} : {{ $dossier->num_d }} : {{$dossier->titre_proj}}" disabled>

                                </div>


                            </div>
                            <div class="col-lg-12 col-sm-12 col-12">

                                <input type="hidden" name="convention" value="{{$convention->id_conv}}">
                                <div class="row">
                                    <div class="form-group col-6">
                                        <label>@lang("label.type_promoteur") <span class="text-red">*</span></label>
                                        <input type="text" value="{{$type}}" disabled>

                                    </div>

                                    <div class="form-group col-6">
                                        <label>@lang("label.duration") <span class="text-red">*</span></label>
                                        <input type="number" class="form-control" value="{{$convention->duree}}" disabled>

                                    </div>



                                </div>
                                <div class="form-group row">
                                    <label class="col-form-label col-md-2">@lang("sidebar.archives")<span class="text-red">*</span></label>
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
