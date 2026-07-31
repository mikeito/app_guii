<?php

$user = Session::get('user');

?>
@extends('layouts.dashboard')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>@lang('sidebar.amendment_management')</h4>
                <h6>@lang('sidebar.amendment_request')</h6>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row">

                    <div class="col-lg-12 col-sm-12 col-12">

                        <br><br>

                        <form action="{{ route('/avenant/store') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            
                            <div class="row">
                                <div class="form-group col-6">
                                    <label>@lang('label.date') <span class="text-red"></span></label>
                                    <input type="date" class="form-control" name="date" id="date">

                                </div>

                            </div>

                            <div class="col-lg-12 col-sm-12 col-12">
                                <div class="row">
                                    <div class="form-group col-12">
                                        <label>@lang('label.dossiers') <span class="text-red">*</span></label>
                                        <select class="select" name="dossier" id="dossier">
                                            <option>@lang('label.select_dossier')</option>
                                            @foreach ($dossiers as $dossier)
                                                <option value="{{ $dossier->id_dos }}">{{ $dossier->inscrit }} :
                                                    DS000{{ $dossier->num_d }} : {{ $dossier->titre_proj }}</option>
                                            @endforeach
                                        </select>

                                    </div>


                                </div>
                                <div class="row">
                                    <div class="form-group col-12">
                                        <label>@lang('label.type_avenant') <span class="text-red">*</span></label>
                                        <select class="select" name="type" id="type">
                                            <option>@lang('label.select_type_avenant')</option>
                                            <option value="CS">@lang('label.cs')</option>
                                            <option value="CA">@lang('label.ca')</option>
                                            <option value="CD">@lang('label.cd')</option>
                                            <option value="CM">@lang('label.cm')</option>
                                        </select>

                                    </div>


                                </div>
                                <input type="hidden" value="{{$inscrit->activite}}" id="activite">
                                <input type="hidden" value="{{$inscrit->adresse}}" id="adresse">
                                <input type="hidden" id="delai">
                                <input type="hidden" id="montant">


                                <div class="row">
                                    <div class="form-group col-6">
                                        <label>@lang('label.ancienne_valeur')</label>
                                        <input type="text" id="last" readonly>

                                    </div>
                                    <div class="form-group col-6" id="value">
                                        <label>@lang('label.nouvelle_valeur') <span class="text-red">*</span></label>
                                        <input type="text" name="value" id="val1">

                                    </div>
                                    <div class="form-group col-6" id="value_num" style="display: none">
                                        <label>@lang('label.nouveau_montant') <span class="text-red">*</span></label>
                                        <input type="text" name="value" id="val2" class="amount">

                                    </div>

                                    <div class="form-group col-6" id="secteur" style="display: none">
                                        <label>@lang('label.secteur')<span class="text-red">*</span></label>
                                        <select class="form-select" name="value" id="val3">
                                            <option value="">@lang('label.select_secteur')</option>
                                            @foreach ($secteurs as $secteur)
                                                <option value="{{$secteur->id_secteur}}">{{$secteur->libelle}}</option>
                                            @endforeach
                                        </select>
                                    </div>


                                </div>
                                <div id="cm" style="display: none;">

                                    <div class="page-title">
                                        <h5 class="text-bold">@lang('label.equipements')</h5>
                                    </div>
                                    <br><br>

                                    <div class="col-lg-12 col-sm-12 col-12">
                                        <div class="row">
                                            <div class="form-group col-4">
                                                <label>Nom Commercial <span class="text-red">*</span></label>
                                                <input type="text" id="nom_com">
                                            </div>
                                            <div class="form-group col-4">
                                                <label>Code Douanier <span class="text-red">*</span></label>
                                                <input type="text" id="code_douane">
                                            </div>
                                            <div class="form-group col-4">
                                                <label>Libéllé Douanier <span class="text-red">*</span></label>
                                                <input type="text" id="lib_douane">
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-lg-12 col-sm-12 col-12">
                                        <div class="row">
                                            <div class="form-group col-4">
                                                <label>Quantité <span class="text-red">*</span></label>
                                                <input type="text" id="quantite">
                                            </div>
                                            <div class="form-group col-4">
                                                <label>Unité <span class="text-red">*</span></label>
                                                <input type="text" id="unite">
                                            </div>
                                            <div class="form-group col-4">
                                                <label>Prix unitaire <span class="text-red">*</span></label>
                                                <input type="text" class="amount" id="pu">
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-sm-12 col-12">
                                        <div class="row">
                                            <div class="form-group col-4">
                                                <label>Origine <span class="text-red">*</span></label>
                                                <input type="text" id="origine">
                                            </div>
                                            <div class="form-group col-4">
                                                <label>Montant FRET <span class="text-red">*</span></label>
                                                <input type="text" class="amount" name="montant_fret" id="montant_fret" >
                                            </div>
                                            <div class="form-group col-4" >
                                                <label>Devise<span class="text-red">*</span></label>
                                                <select class="form-select" id="val3">
                                                    <option value="">Selectionnez la devise</option>
                                                    @foreach ($currencies as $currency)
                                                        <option value="{{$currency['currency_code']}}">{{$currency['name_fr']}}</option>
                                                    @endforeach
                                                </select>
                                            </div>



                                        </div>

                                    </div>

                                    <div class="col-xl-1 col-lg-1 col-md-1 col-sm-2 col-xs-12 float-end">
                                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <div class="form-group">
                                                <div class="form-group">
                                                    <button type="button" id="equip_plus"
                                                        class="btn btn-sm bg-success text-light pull-right btn-raised fa fa-plus"></button>
                                                    <button type="button"
                                                        class="btn btn-sm bg-danger text-light pull-right btn-raised fa fa-minus"></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="table-responsive">
                                                <table class="table">
                                                    <thead>
                                                        <tr>

                                                            <th>Nom Commercial</th>
                                                            <th>Code Douanier</th>
                                                            <th>Libellé douaniers </th>
                                                            <th>Quantité</th>
                                                            <th>Unité</th>
                                                            <th>PU</th>
                                                            <th>Origine</th>
                                                            <th>Montant</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="equipements">


                                                    </tbody>
                                                    <tfoot>
                                                        <tr>
                                                            <td colspan="2">Total: </td>
                                                            <td id="total_dol"><input type="hidden" id="total_dollar"
                                                                    name="total_equip"></td>

                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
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

        $(document).on('change',function(){
            let type= $('#type').val();
            if(type=='CM'){
                $('#last').val($('#montant').val());
                $('#cm').show();
                $('#value_num').show();
                $('#value').hide();
                $("#val1").attr('disabled', true);
                $("#val2").attr('disabled', false);
                $("#val3").attr('disabled', true);

            }
            if(type=='CS'){
                $('#last').val($('#adresse').val());
                $("#val1").attr('disabled', false);
                $("#val2").attr('disabled', true);
                $("#val3").attr('disabled', true);
                $('#value').show();

            }
            if(type=='CD'){
                $('#last').val($('#delai').val());
                $("#val1").attr('disabled', false);
                $("#val2").attr('disabled', true);
                $("#val3").attr('disabled', true);
                $('#value').show();

            }
            if(type=='CA'){
                $('#last').val($('#activite').val());
                $('#value').hide();
                $('#secteur').show();
                $("#val1").attr('disabled', true);
                $("#val2").attr('disabled', true);
                $("#val3").attr('disabled', false);


            }else{
                $('#secteur').hide();

            }
            if(type!='CM'){
                $('#cm').hide();
                $("#new_val").removeClass("amount");
                $('#value_num').hide();


            }
        });
        $('#dossier').on('change', function(){
                    var dossier = $(this).val();

                    $.ajax({
                    url: "{{ url('/convention_info') }}",
                    method: 'get',
                    data: {
                        dossier: dossier
                    },
                    success: function (response) {

                        $('#delai').val(response.duree);
                        $('#montant').val(response.mt_invest);

                    }
                })
                })

        $('#equip_plus').click(function () {
        var nom_com = $('#nom_com').val();
        var code_douane = $('#code_douane').val();
        var libelle_douane = $('#lib_douane').val();
        var quantite = $('#quantite').val();
        var unite = $('#unite').val();
        var pu = $('#pu').val();
        var origines = $('#origine').val();
        var montant= parseInt(trimOver(pu, null))*parseInt(quantite);


        var line = '<tr>' +
            '<td><input type="hidden" name="noms_coms[]" value="' + nom_com + '">' + nom_com + '</td>' +
            '<td><input type="hidden" name="codes_douanes[]" value="' + code_douane + '">' + code_douane + '</td>' +
            '<td><input type="hidden" name="libelles_douanes[]" value="' + libelle_douane + '">' + libelle_douane + '</td>' +
            '<td><input type="hidden" name="quantites[]" value="' + quantite + '">' + quantite + '</td>' +
            '<td><input type="hidden" name="unites[]" value="' + unite + '">' + unite + '</td>' +
            '<td><input type="hidden" name="pus[]" value="' + pu + '">' + money(pu) + '</td>' +
            '<td><input type="hidden" name="origines[]" value="' + origines + '">' + origines + '</td>' +
            '<td class="amounts text-center"><input type="hidden" name="montants[]" value="' + montant + '">' + money(montant) + '</td>' +
            '</tr>';

        $('#equipements').append(line);
        $('#nom_com').val("");
        $('#code_douane').val("");
        $('#lib_douane').val("");
        $('#quantite').val("");
        $('#unite').val("");
        $('#pu').val("");
        $('#origine').val("");
        sumAmount();

    });

    $('#com_minus').hover(function () {
        if ($('#equipements tr').length === 1)
            $(this).attr('disabled', true);
    });

        function sumAmount() {
            var sumAmt = 0;

            $('.amounts').each(function() {
                var amount = trimOver($(this).text(), null);
                if (parseInt(amount)) {
                    sumAmt += parseInt(amount);
                }
            });

            $('#total_dollar').val(sumAmt);
            $('#total_dol').text(money(sumAmt) + ' $');

        }
    </script>
@stop
