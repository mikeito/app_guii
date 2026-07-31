<?php

$user=Session::get('user');

?>
@extends('layouts.dashboard')
@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>@lang("label.equipment_management")</h4>
            <h6>@lang("label.add_equipment")</h6>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <form action="{{route("/equipement/store")}}" id="myForm" method="post" enctype="multipart/form-data" novalidate>
                    @csrf
                    <div class="col-lg-12 col-sm-12 col-12">

                        <div class="row">
                            <div class="form-group col-12">
                                <label>@lang("label.dossiers") <span class="text-red">*</span></label>
                                <select class="select" name="dossier" id="dossier" required>
                                    <option>@lang("label.select_dossier")</option>
                                    @foreach ($dossiers as $dossier)
                                        <option value="{{ $dossier->id_dos }}">{{ $dossier->num_d }} : {{$dossier->titre_proj}}</option>
                                    @endforeach
                                </select>

                            </div>
                        </div>

                        <div class="col-lg-12 col-sm-12 col-12">
                            <div class="row">
                                <div class="form-group col-4">
                                    <label>@lang("label.nom_commercial") <span class="text-red">*</span></label>
                                    <input type="text" id="nom_com" >
                                </div>
                                <div class="form-group col-4">
                                    <label>@lang("label.code_douanier") <span class="text-red">*</span></label>
                                    <input type="number" class="form-control" id="code_douane" >
                                </div>
                                <div class="form-group col-4">
                                    <label>@lang("label.libelle_douanier") <span class="text-red">*</span></label>
                                    <input type="text" id="lib_douane" >
                                </div>

                            </div>
                        </div>

                        <div class="col-lg-12 col-sm-12 col-12">
                            <div class="row">
                                <div class="form-group col-4">
                                    <label>@lang("label.quantite") <span class="text-red">*</span></label>
                                    <input type="number" class="form-control" id="quantite" >
                                </div>
                                <div class="form-group col-4">
                                    <label>@lang("label.unite") <span class="text-red">*</span></label>
                                    <input type="text" id="unite" >
                                </div>
                                <div class="form-group col-4">
                                    <label>@lang("label.pu") <span class="text-red">*</span></label>
                                    <input type="text" class="amount" id="pu" >
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-12 col-sm-12 col-12">
                            <div class="row">
                                <div class="form-group col-4">
                                    <label>@lang("label.origine") <span class="text-red">*</span></label>
                                    <input type="text" id="origine" >
                                </div>
                                <div class="form-group col-4">
                                    <label>@lang("label.montant_fret") <span class="text-red">*</span></label>
                                    <input type="text" class="amount" name="montant_fret" id="montant_fret" required>
                                </div>
                                <div class="form-group col-4">
                                    <label>@lang("label.devise") <span class="text-red">*</span></label>
                                    <select class="select" name="currency" id="currency" required>
                                        <option>@lang("label.select_devise")</option>
                                        @foreach ($currencies as $currency)
                                            <option value="{{ $currency['currency_code'] }}">{{ $currency['name_fr'] }}</option>
                                        @endforeach
                                    </select>

                                </div>


                            </div>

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

                        <div class="row">
                        <div class="col-lg-12">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th>@lang("label.nom_commercial")</th>
                                            <th>@lang("label.code_douanier")</th>
                                            <th>@lang("label.libelle_douanier") </th>
                                            <th>@lang("label.quantite")</th>
                                            <th>@lang("label.unite")</th>
                                            <th>@lang("label.pu")</th>
                                            <th>@lang("label.origine")</th>
                                            <th>@lang("label.devise")</th>
                                            <th>@lang("label.amount")</th>
                                            <th>@lang("label.amount") /@lang("label.devise")</th>
                                        </tr>
                                    </thead>
                                    <tbody id="equipements">


                                    </tbody>
                                    <tfoot>
                                        <tr>
                                          <td colspan="2">Total : </td>
                                          <td id="total_dol"><input type="hidden" id="total_dollar" name="total_equip"></td>
                                          <td colspan="2">Total / @lang("label.devise") : </td>
                                          <td colspan="2" id="total_cur"></td>

                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                        <br>
                        <br>
                        </div>
                        <br>
                        <br>
                        <br>
                        <br>




                    </div>

                    <br><br>

                    <div class="col-lg-12">
                        <button class="btn btn-submit me-2">@lang("label.save")</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

</div>
@stop

@section('script')
<script>
     $('#equip_min').click(function () {
        console.log('min');
            $('.rem').each(function () {
                if ($(this).is(':checked'))
                    $(this).parents('tr').remove();

                $('#check').attr('checked', false);
            });
        });

        $('#dossier').on('change', function(){
            var dossier = $(this).val();

            $.ajax({
                url: "{{ url('/get_equipements') }}",
                method: 'get',
                data: {
                    dossier: dossier
                },
                success: function (response) {
                    $.each(response, function(index, equipement){
                        $.ajax({
                            url: "{{ url('/toXAF') }}",
                            method: 'get',
                            data: {
                                currency: equipement.currency,
                                amount: equipement.mont_dev
                            },
                            success: function (response) {
                                var line = '<tr>' +
                                    '<td class="text-center" style="width: 5%"><input type="checkbox" class="rem"></td>' +
                                    '<td><input type="hidden" name="noms_coms[]" value="' + equipement.nom_com + '">' + equipement.nom_com + '</td>' +
                                    '<td><input type="hidden" name="codes_douanes[]" value="' + equipement.code_dou + '">' + equipement.code_dou + '</td>' +
                                    '<td><input type="hidden" name="libelles_douanes[]" value="' + equipement.libelle_dou + '">' + equipement.libelle_dou + '</td>' +
                                    '<td><input type="hidden" name="quantites[]" value="' + equipement.quantite + '">' + equipement.quantite + '</td>' +
                                    '<td><input type="hidden" name="unites[]" value="' + equipement.unite + '">' + equipement.unite + '</td>' +
                                    '<td><input type="hidden" name="pus[]" value="' + equipement.prix_unit + '">' + money(equipement.prix_unit) + '</td>' +
                                    '<td><input type="hidden" name="origines[]" value="' + equipement.origine + '">' + equipement.origine + '</td>' +
                                    '<td><input type="hidden" name="currency[]" value="' + equipement.currency + '">' + equipement.currency + '</td>' +
                                    '<td class="amounts text-center"><input type="hidden" name="montants[]" value="' + equipement.mont_dev + '">' + money(equipement.mont_dev) + '</td>' +
                                    '<td class="cur text-center">' + money(parseInt(response)) + '</td>' +
                                    '</tr>';

                                $('#equipements').append(line);
                                sumAmount();
                            }
                        });


                    });

                    $('#nom_com').val("");
                    $('#code_douane').val("");
                    $('#lib_douane').val("");
                    $('#quantite').val("");
                    $('#unite').val("");
                    $('#pu').val("");
                    $('#origine').val("");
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
        var currency = $('#currency').val();
        var montant= parseInt(trimOver(pu, null))*parseInt(quantite);

        $.ajax({
                url: "{{ url('/toXAF') }}",
                method: 'get',
                data: {
                    currency: currency,
                    amount: montant
                },
                success: function (response) {

                    var line = '<tr>' +
                        '<td class="text-center" style="width: 5%"><input type="checkbox" class="rem"></td>' +
                        '<td><input type="hidden" name="noms_coms[]" value="' + nom_com + '">' + nom_com + '</td>' +
                        '<td><input type="hidden" name="codes_douanes[]" value="' + code_douane + '">' + code_douane + '</td>' +
                        '<td><input type="hidden" name="libelles_douanes[]" value="' + libelle_douane + '">' + libelle_douane + '</td>' +
                        '<td><input type="hidden" name="quantites[]" value="' + quantite + '">' + quantite + '</td>' +
                        '<td><input type="hidden" name="unites[]" value="' + unite + '">' + unite + '</td>' +
                        '<td><input type="hidden" name="pus[]" value="' + pu + '">' + money(pu) + '</td>' +
                        '<td><input type="hidden" name="origines[]" value="' + origines + '">' + origines + '</td>' +
                        '<td><input type="hidden" name="currency[]" value="' + currency + '">' + currency + '</td>' +
                        '<td class="amounts text-center"><input type="hidden" name="montants[]" value="' + montant + '">' + money(montant) + '</td>' +
                        '<td class="cur text-center">' + money(parseInt(response)) + '</td>' +
                        '</tr>';

                    $('#equipements').append(line);
                    $('#nom_com').val("");
                    $('#currency').val("");
                    $('#code_douane').val("");
                    $('#lib_douane').val("");
                    $('#quantite').val("");
                    $('#unite').val("");
                    $('#pu').val("");
                    $('#origine').val("");
                    sumAmount();
                }
            });

    });

    $('#com_minus').hover(function () {
            if ($('#equipements tr').length === 1)
                $(this).attr('disabled', true);
        });

        function sumAmount() {
            var sumAmt = 0;
            var sumCur = 0;

            $('.cur').each(function () {
                var amount = trimOver($(this).text(), null);
                if (parseInt(amount)) {
                    sumCur += parseInt(amount);
                }
            });

            $('.amounts').each(function () {
                var amount = trimOver($(this).text(), null);
                if (parseInt(amount)) {
                    sumAmt += parseInt(amount);
                }
            });

            $('#total_dollar').val(sumAmt);
            $('#total_cur').text(money(sumCur));
            $('#total_dol').text(money(sumAmt));

        }

        $('#myForm').submit(function(event) {
            var form = $(this);
            var fields = form.find('[required]'); // Select all form fields
            var isValid = true;

            fields.each(function() {
                if ($(this).val().trim() === '') {
                    isValid = false;
                    return false; // Break out of the each loop
                }
            });

            if (!isValid) {
                event.preventDefault();
                alertify.error("Veuillez remplir tous les champs");
            }else{
                $('#myForm').submit();
            }
        });

</script>
@stop
