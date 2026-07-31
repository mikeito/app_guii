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

                        <form action="{{ route('/note_de_service/archivage') }}" method="post" enctype="multipart/form-data">
                            @csrf


                            <div class="col-lg-12 col-sm-12 col-12">

                                <div class="form-group col-12">
                                    <label>N° <span class="text-red">*</span></label>
                                    <input type="text" value="{{ $note->num_nt }}" disabled>

                                </div>

                                <input type="hidden" name="note" value="{{$note->id_nt}}">

                                </div>

                                <div class="col-lg-12 col-sm-12 col-12">

                                    
                                    



                                        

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
                                                        <th>@lang('label.file')</th>

                                                    </tr>
                                                </thead>
                                                <tbody id="params_sg">

                                                    @foreach ($signataires as $param)
                                                        <tr>
                                                            <td class="text-center"><input type="checkbox" class="sg"></td>
                                                            <td class="fw-bold"> <input type="hidden" name="libelles[]" value="{{$param->libelle}}">{{$param->libelle}}</td>
                                                            <td class="fw-bold"> <input type="hidden" name="emails[]" value="{{$param->email}}">{{$param->email}}</td>
                                                            <td class="fw-bold"> <input type="file" name="files[]" value="" required></td>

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
