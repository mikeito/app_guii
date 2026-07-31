
<?php

$user = Session::get('user');

?>
@extends('layouts.dashboard')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>@lang('sidebar.setting')</h4>
                <h6>Params</h6>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row">

                    <div class="col-lg-12 col-sm-12 col-12">

                        <br><br>

                        <form action="{{ route('/settings/store') }}" method="post" enctype="multipart/form-data">
                            @csrf


                            <div class="row">
                                <div class="form-group col-6">
                                    <label>@lang('label.temps_blocage_inscrits')<span class="text-red">*</span></label>
                                    <input type="number" name="time_block" value="{{ $param->temps_inscrits }}" class="form-control">

                                </div>

                                <div class="form-group col-6">
                                    <label>@lang('label.taux_penalite') <span class="text-red">*</span></label>
                                    <input type="number" name="penalite_rate" value="{{ $param->penalite_rate }}" class="form-control">

                                </div>



                            </div>

                            <div class="row">
                                <div class="form-group col-6">
                                    <label>@lang('label.redevance') APME (%) <span class="text-red">*</span></label>
                                    <input type="number" name="apme_rate" value="{{ $param->apme_recette_rate }}" class="form-control">

                                </div>

                                <div class="form-group col-6">
                                    <label>@lang('label.redevance') CRC (%) <span class="text-red">*</span></label>
                                    <input type="number" name="crc_rate" value="{{ $param->crc_recette_rate }}" class="form-control">

                                </div>


                            </div>
                            <div class="row">
                                <div class="form-group col-6">
                                    <label>@lang('label.init_conv') <span class="text-red">*</span></label>
                                    <input type="number" name="apme_rate" value="{{ $param->init_conv }}" class="form-control">

                                </div>

                                

                            </div>

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead>
                                                <tr>

                                                    <th></th>
                                                    <th>@lang('label.start')</th>
                                                    <th>@lang('label.end')</th>
                                                    <th>@lang('label.amount')</th>

                                                </tr>
                                            </thead>
                                            <tbody id="params">
                                                <tr>
                                                    <td></td>
                                                    <td>
                                                        <input type="number" id="debut" class="form-control">
                                                    </td><td>
                                                        <input type="number" id="fin" class="form-control">
                                                    </td><td>
                                                        <input type="number" id="montant" class="form-control">
                                                    </td>
                                                </tr>
                                                @foreach ($recette_params as $param)
                                                    <tr>
                                                        <td class="text-center"><input type="checkbox" class="rem"></td>
                                                        <td class="fw-bold"> <input type="hidden" name="starts[]" value="{{(int)$param->debut}}">{{money((int)$param->debut)}} FCFA</td>
                                                        <td class="fw-bold"><input type="hidden" name="ends[]" value="{{(int)$param->fin}}">{{money((int)$param->fin)}} FCFA</td>
                                                        <td class="fw-bold"><input type="hidden" name="amounts[]" value="{{(int)$param->montant}}">{{money((int)$param->montant)}} FCFA</td>

                                                    </tr>
                                                @endforeach

                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="col-xl-1 col-lg-1 col-md-1 col-sm-2 col-xs-12 float-end">
                                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <div class="form-group">
                                                <div class="form-group">
                                                    <button type="button" id="equip_plus" class="btn btn-sm bg-success text-light pull-right btn-raised fa fa-plus"></button>
                                                    <button type="button" id="equip_min" class="btn btn-sm bg-danger text-light pull-right btn-raised fa fa-minus"></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="page-header">
                                <div class="page-title">
                                    <h4>@lang('label.sign')</h4>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead>
                                                <tr>

                                                    <th></th>
                                                    <th>@lang('label.libelle')</th>
                                                    <th>@lang('label.@')</th>

                                                </tr>
                                            </thead>
                                            <tbody id="params_sg">
                                                <tr>
                                                    <td></td>
                                                    <td>
                                                        <input type="text" id="libelle" class="form-control">
                                                    </td><td>
                                                        <input type="email" id="email" class="form-control">
                                                    </td>
                                                </tr>
                                                @foreach ($signataires as $param)
                                                    <tr>
                                                        <td class="text-center"><input type="checkbox" class="sg"></td>
                                                        <td class="fw-bold"> <input type="hidden" name="libelles[]" value="{{$param->libelle}}">{{$param->libelle}}</td>
                                                        <td class="fw-bold"> <input type="hidden" name="emails[]" value="{{$param->email}}">{{$param->email}}</td>

                                                    </tr>
                                                @endforeach

                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="col-xl-1 col-lg-1 col-md-1 col-sm-2 col-xs-12 float-end">
                                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <div class="form-group">
                                                <div class="form-group">
                                                    <button type="button" id="sign_plus" class="btn btn-sm bg-success text-light pull-right btn-raised fa fa-plus"></button>
                                                    <button type="button" id="sign_min" class="btn btn-sm bg-danger text-light pull-right btn-raised fa fa-minus"></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="col-lg-12 col-sm-12 col-12">


                                <div class="col-lg-12">
                                    <button class="btn btn-submit me-2">@lang('label.save')</button>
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


$('#equip_plus').click(function () {
        var debut = $('#debut').val();
        var fin = $('#fin').val();
        var montant = $('#montant').val();


        var line = '<tr>' +
            '<td class="text-center" style="width: 5%"><input type="checkbox" class="rem"></td>' +

            '<td class="fw-bold"><input type="hidden" name="starts[]" value="' + debut + '">' + money(debut) + ' FCFA</td>' +
            '<td class="fw-bold"><input type="hidden" name="ends[]" value="' + fin + '">' + money(fin) + ' FCFA</td>' +
            '<td class="fw-bold"><input type="hidden" name="amounts[]" value="' + montant + '">' + money(montant) + ' FCFA</td>' +

            '</tr>';

        $('#params').append(line);
        $('#debut').val("");
        $('#fin').val("");
        $('#montant').val("");


    });

    $('#equip_min').click(function () {
            $('.rem').each(function () {
                if ($(this).is(':checked'))
                    $(this).parents('tr').remove();

                $('#check').attr('checked', false);
            });
        });

        $('#sign_plus').click(function () {
        var email = $('#email').val();
        var libelle = $('#libelle').val();


        var line = '<tr>' +
            '<td class="text-center" style="width: 5%"><input type="checkbox" class="sg"></td>' +

            '<td class="fw-bold"><input type="hidden" name="libelles[]" value="' + libelle + '">' + libelle + '</td>' +
            '<td class="fw-bold"><input type="hidden" name="emails[]" value="' + email + '">' + email + '</td>' +

            '</tr>';

        $('#params_sg').append(line);
        $('#email').val("");
        $('#libelle').val("");


    });

    $('#sign_min').click(function () {
            $('.sg').each(function () {
                if ($(this).is(':checked'))
                    $(this).parents('tr').remove();

                $('#check').attr('checked', false);
            });
        });

            </script>
        @stop
