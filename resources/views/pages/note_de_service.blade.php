<?php

$user = Session::get('user');

?>
@extends('layouts.dashboard')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>@lang('label.gestion_agrements')</h4>
                <h6>@lang('label.note_service')</h6>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row">

                    <div class="col-lg-12 col-sm-12 col-12">

                        <br><br>

                        <form action="{{ route('/note_de_service/store') }}" method="post" enctype="multipart/form-data">
                            @csrf


                            <div class="col-lg-12 col-sm-12 col-12">

                                    <div class="form-group col-6">
                                        <label>@lang('label.annee_validite')</label>
                                        <input type="text" value="{{date('Y')}}" disabled>

                                    </div>


                                </div>

                                <div class="col-lg-12 col-sm-12 col-12">

                                    <div class="row">
                                        <div class="form-group col-6">
                                            <label>@lang('label.from')<span class="text-red">*</span></label>
                                            <input type="date" name="from" class="form-control" required>

                                        </div>
                                        <div class="form-group col-6">
                                            <label>@lang(('label.to'))<span class="text-red">*</span></label>
                                            <input type="date" name="to" class="form-control" required>

                                        </div>



                                    </div>

                                    <div class="row">
                                        <div class="form-group col-12">
                                            <label>@lang('label.dossiers') <span class="text-red">*</span></label>
                                                <select class="select" name="dossier" id="dossier">
                                                    <option>@lang('label.select_dossier')</option>
                                                    @foreach($dossiers as $dossier)
                                                        <option value="{{ $dossier->id_dos }}">{{ $dossier->num_d }} :{{ $dossier->titre_proj }}</option>
                                                    @endforeach

                                                </select>
                                        </div>


                                    </div>

                                    <div class="col-lg-12 col-sm-12 col-12">


                                        <div class="col-xl-1 col-lg-1 col-md-1 col-sm-2 col-xs-12 float-end">
                                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <button type="button" id="plus" class="btn btn-sm bg-success text-light pull-right btn-raised fa fa-plus"></button>
                                                        <button type="button" id="min" class="btn btn-sm bg-danger text-light pull-right btn-raised fa fa-minus"></button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="data-table table-responsive">
                                                    <table class="table">
                                                        <thead>
                                                            <tr>
                                                                <th></th>
                                                                <th>@lang('label.numero_dossier')</th>
                                                                <th>@lang('label.project_title')</th>

                                                            </tr>
                                                        </thead>
                                                        <tbody id="dossiers">


                                                        </tbody>

                                                    </table>
                                                </div>
                                            </div>
                                            <br>
                                            <br>
                                            </div>



                                        <br><br>

                                <div class="page-header">
                                    <div class="page-title">
                                        <h4>@lang('label.name_sign')</h4>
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

                                    </div>
                                </div>
                                <div class="row">
                                    <br>
                                    <br>
                                </div>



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
                $('#min').click(function () {
                    $('.rem').each(function () {
                        if ($(this).is(':checked'))
                            $(this).parents('tr').remove();

                        $('#check').attr('checked', false);
                    });
                });

                $('#plus').on('click', function(){
                    var dossier = $('#dossier').val();

                    $.ajax({
                        url: "{{ url('/getDossier') }}",
                        method: 'get',
                        data: {
                            dossier: dossier
                        },
                        success: function (dossier) {
                            var line = '<tr>' +
                                '<td class="text-center" style="width: 5%"><input type="checkbox" class="rem"></td>' +
                                '<td><input type="hidden" name="dossiers[]" value="' + dossier.id_dos + '">' + dossier.num_d + '</td>' +
                                '<td>' + dossier.titre_proj + '</td>' +
                                '</tr>';

                            $('#dossiers').append(line);


                        
                        }
                    })
                });

            </script>
        @stop
