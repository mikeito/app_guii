<?php

$user = Session::get('user');

?>
@extends('layouts.dashboard')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>@lang('sidebar.agreement_management')</h4>
                <h6>@lang('sidebar.print_note')</h6>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row">

                    <div class="col-lg-12 col-sm-12 col-12">

                        <br><br>

                        <form action="{{ route('/note_de_service/impression') }}" method="post" enctype="multipart/form-data">
                            @csrf


                            <div class="row">
                                <div class="form-group col-12">
                                    <label>N° <span class="text-red">*</span></label>
                                    <input type="text" value="{{ $note->num_nt }}" disabled>

                                </div>


                            </div>
                            <div class="col-lg-12 col-sm-12 col-12">
                                <div class="row">
                                    <div class="form-group col-12">
                                        <label>@lang('label.sign') <span class="text-red">*</span></label>
                                        <select class="select" name="signataire" required>
                                            <option value=""></option>
                                            @foreach($signataires as $sign)
                                            <option value="{{$sign->id_sg}}">{{$sign->libelle}}</option>

                                            @endforeach
                                        </select>

                                    </div>


                                </div>
                                <input type="hidden" name="note" value="{{$note->id_nt}}">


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
