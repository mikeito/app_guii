<?php

$user = Session::get('user');

?>
@extends('layouts.dashboard')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>@lang('sidebar.agreement_management')</h4>
                <h6>@lang('sidebar.annual_report')</h6>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row">

                    <div class="col-lg-12 col-sm-12 col-12">

                        <br><br>

                        <form action="{{ route('/rapport_annuel/store') }}" method="post" enctype="multipart/form-data">
                            @csrf


                            <div class="row">
                                <div class="form-group col-6">
                                    <label>@lang('label.dossiers') <span class="text-red">*</span></label>
                                    <select class="select" name="dossier" id="dossier" required>
                                        <option>@lang('label.select_dossier')</option>
                                        @foreach ($dossiers as $dossier)
                                            <option value="{{ $dossier->id_dos }}">{{ $dossier->inscrit }} : {{ $dossier->num_d }} : {{$dossier->titre_proj}}</option>
                                        @endforeach
                                    </select>

                                </div>
                                <div class="form-group col-6">
                                    <label>@lang('label.annee_validite')</label>
                                    <input type="text" value="{{date('Y')}}" disabled>

                                </div>


                            </div>


                                <div class="form-group row">
                                    <label class="col-form-label col-md-2">@lang('label.annual_report') <span class="text-red">*</span></label>
                                    <div class="col-md-10">
                                        <input class="form-control" type="file" required name="rapport">
                                    </div>
                                </div>
                                <br><br>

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


                $(document).on('change', function(){
                    if($("#redevance_paye").val()== "" && $('#penalite_paye').val()=="" || $("#redevance_paye").val()!= "" && $('#penalite_paye').val()=="" || $("#redevance_paye").val()== "" && $('#penalite_paye').val()!=""){
                        $('#recu').attr('disabled', 'true');
                    }else{
                        $('#recu').removeAttr('disabled');
                    }
                });

                $('#penalite_paye').on('change', function(){
                    var penalite = trimOver($('#penalite_paye').val(), null);
                    var redevance = trimOver($('#redevance_paye').val(), null);

                    if(parseInt(penalite) != parseInt(trimOver($('#penalite_du').val(), null))){
                        $(this).val('');
                        $('#span_pen').show();
                        $('#total_paye').val(money(parseInt(redevance)+parseInt(trimOver($(this).val(), null))))
                    }else{
                        $('#span_pen').hide();

                        $('#total_paye').val(money(parseInt(redevance)+parseInt(trimOver($(this).val(), null))))

                    }


                });

                $('#redevance_paye').on('change', function(){
                    var penalite = trimOver($('#penalite_paye').val(), null);
                    var redevance = trimOver($('#redevance_paye').val(), null);


                    if(parseInt(redevance) != parseInt(trimOver($('#redevance_du').val(), null))){
                        $(this).val('');
                        $('#span_red').show();
                        $('#total_paye').val(money(parseInt(penalite)+parseInt(trimOver($(this).val(), null))))
                    }else{
                        $('#span_red').hide();

                        $('#total_paye').val(money(parseInt(penalite)+parseInt(trimOver($(this).val(), null))))
                    }

                });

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

                $('#dossier').on('change', function(){
                    var dossier = $(this).val();

                    $.ajax({
                    url: "{{ url('/recette_info') }}",
                    method: 'get',
                    data: {
                        dossier: dossier
                    },
                    success: function (response) {
                        $('#impaye').append('<option value= "2024">Année 2024:'+ response.total +'</option> ')
                        $('#total').val(response.total);
                        $('#redevance_du').val(response.redevance);
                        $('#penalite_du').val(response.penalite);

                    }
                })
                })
            </script>
        @stop
