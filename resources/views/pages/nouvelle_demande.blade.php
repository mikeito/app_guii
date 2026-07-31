<?php

$user=Session::get('user');

?>
@extends('layouts.dashboard')
@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>@lang('sidebar.agreement_management')</h4>
            <h6>@lang('sidebar.agreement_request')</h6>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <form action="{{route("/demande/store")}}" id="myForm" method="post" enctype="multipart/form-data" novalidate>
                    @csrf
                    <div class="col-lg-12 col-sm-12 col-12">
                        <div class="page-title">
                            <h5 class="text-bold">@lang('label.info_projet')</h5>
                        </div>
                        <br><br>
                        <div class="col-lg-12 col-sm-12 col-12">
                            <div class="row">
                                <div class="form-group col-6">
                                    <label>@lang('label.date') <span class="text-red"></span></label>
                                    <input type="date" class="form-control" name="date" id="date">

                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-6">
                                    <label>@lang('label.promoteur') <span class="text-red">*</span></label>
                                    <input type="text" value="{{$user->num}}::{{$user->nom_dem}}" readonly>
                                </div>
                                <div class="form-group col-6">
                                    <label>@lang('label.project_title') <span class="text-red">*</span></label>
                                    <input type="text" name="titre_proj">
                                </div>

                            </div>
                        </div>

                        <div class="col-lg-12 col-sm-12 col-12">
                            <div class="row">
                                <div class="form-group col-4">
                                    <label>@lang('label.leader') 1 <span class="text-red">*</span></label>
                                    <input type="text" name="dirig1" required>
                                </div>
                                <div class="form-group col-4">
                                    <label>@lang('label.quality') <span class="text-red">*</span></label>
                                    <input type="text" name="qual1" required>
                                </div>
                                <div class="form-group col-4">
                                    <label>@lang('label.nationality') <span class="text-red">*</span></label>
                                    <input type="text" name="nat1" required>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-12 col-sm-12 col-12">
                            <div class="row">
                                <div class="form-group col-4">
                                    <label>@lang('label.leader') 2</label>
                                    <input type="text" name="dirig2">
                                </div>
                                <div class="form-group col-4">
                                    <label>@lang('label.quality') </label>
                                    <input type="text" name="qual2">
                                </div>
                                <div class="form-group col-4">
                                    <label>@lang('label.nationality') </label>
                                    <input type="text" name="nat2">
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-12 col-sm-12 col-12">
                            <div class="row">
                                <div class="form-group col-4">
                                    <label>@lang('label.leader') 3</label>
                                    <input type="text" name="dirig3">
                                </div>
                                <div class="form-group col-4">
                                    <label>@lang('label.quality')  </label>
                                    <input type="text" name="qual3">
                                </div>
                                <div class="form-group col-4">
                                    <label>@lang('label.nationality') </label>
                                    <input type="text" name="nat3">
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-12 col-sm-12 col-12">
                            <div class="row">
                                <div class="form-group col-4">
                                    <label>@lang('label.nombre_employes') <span class="text-red">*</span></label>
                                    <input type="text" name="nb_emp" required>
                                </div>
                                <div class="form-group col-4">
                                    <label>@lang('label.chiffre_affaire') <span class="text-red">*</span></label>
                                    <input type="text" class="amount" name="ca" required>
                                </div>
                                <div class="form-group col-4">
                                    <label>@lang('label.montant_investissement') <span class="text-red">*</span></label>
                                    <input type="text" class="amount" name="mt_inv" required>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-12 col-sm-12 col-12">
                            <div class="row">
                                <div class="form-group col-4">
                                    <label>@lang('label.montant_banque') <span class="text-red">*</span></label>
                                    <input type="text" class="amount" name="mt_banq" required>
                                </div>
                                <div class="form-group col-4">
                                    <label>@lang('label.fond_propre') <span class="text-red">*</span></label>
                                    <input type="text" class="amount" name="fd_propre" required>
                                </div>
                                <div class="form-group col-4">
                                    <label>@lang('label.taux_rentabilite')<span class="text-red">*</span></label>
                                    <input type="text" class="amount" name="rent_int" required>
                                </div>
                                <div class="form-group col-4">
                                    <label>@lang('label.van')<span class="text-red">*</span></label>
                                    <input type="text" class="amount" name="van" required>
                                </div>

                            </div>
                        </div>

                            <div class="page-title">
                                <h5 class="text-bold">@lang('label.source_f')</h5>
                            </div>

                            <div class="col-lg-12 col-sm-12 col-12">
                                <div class="row">
                                    <div class="form-group col-6">
                                        <label>@lang("label.label") <span class="text-red">*</span></label>
                                        <input type="text" id="sourceLabel" >
                                    </div>
                                    <div class="form-group col-6">
                                        <label>@lang("label.amount") <span class="text-red">*</span></label>
                                        <input type="text" class="amount" id="sourceAmount" >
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
                                                <th>@lang("label.label")</th>
                                                <th>@lang("label.amount")</th>
                                            </tr>
                                        </thead>
                                        <tbody id="sources">


                                        </tbody>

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
                            <div class="page-title">
                                <h5 class="text-bold">@lang('label.elig')</h5>
                            </div>
                            <div class="col-lg-12 col-sm-12 col-12">
                                <div class="row">
                                    <div class="form-group col-4">
                                        <label>@lang('label.nb_emp') <span class="text-red">*</span></label>
                                        <input type="number" class="form-control" name="nb_emp" required>
                                    </div>
                                    <div class="form-group col-4">
                                        <label>@lang('label.exportation') <span class="text-red">*</span></label>
                                        <input type="text" class="amount" name="exportation" required>
                                    </div>
                                    <div class="form-group col-4">
                                        <label>@lang('label.intrants')<span class="text-red">*</span></label>
                                        <input type="text" class="amount" name="intrants" required>
                                    </div>
                                    <div class="form-group col-4">
                                        <label>@lang('label.res_nat')<span class="text-red">*</span></label>
                                        <input type="text" class="amount" name="res_nat" required>
                                    </div>

                                </div>
                            </div>

                            <div class="page-title">
                                <h5 class="text-bold">@lang('label.expl_phase')</h5>
                            </div>

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th></th>
                                                    <th>@lang("label.year") 1</th>
                                                    <th>@lang("label.year") 2</th>
                                                    <th>@lang("label.year") 3</th>
                                                    <th>@lang("label.year") 4</th>
                                                    <th>@lang("label.year") 5</th>
                                                    <th>@lang("label.total")</th>
                                                </tr>

                                            </thead>
                                            <tbody >
                                                <thead>
                                                    <tr>
                                                        <td>Volume de l'investissement</td>
                                                        <td><input type="text" class="amount" name="volInvs1[]" ></td>
                                                        <td><input type="text" class="amount" name="volInvs2[]" ></td>
                                                        <td><input type="text" class="amount" name="volInvs3[]" ></td>
                                                        <td><input type="text" class="amount" name="volInvs4[]" ></td>
                                                        <td><input type="text" class="amount" name="volInvs5[]" ></td>
                                                        <td><input type="text" class="amount" name="volInvsTotal[]" ></td>

                                                    </tr>
                                                    <tr>
                                                        <td>Production (qté en m2)</td>
                                                        <td><input type="text" class="amount" name="prods1[]" ></td>
                                                        <td><input type="text" class="amount" name="prods2[]" ></td>
                                                        <td><input type="text" class="amount" name="prods3[]" ></td>
                                                        <td><input type="text" class="amount" name="prods4[]" ></td>
                                                        <td><input type="text" class="amount" name="prods5[]" ></td>
                                                        <td><input type="text" class="amount" name="prodsTotal[]" ></td>

                                                    </tr>
                                                    <tr>
                                                        <td>Chiffre d’affaires Production (valeur)</td>
                                                        <td><input type="text" class="amount" name="cas1[]" ></td>
                                                        <td><input type="text" class="amount" name="cas2[]" ></td>
                                                        <td><input type="text" class="amount" name="cas3[]" ></td>
                                                        <td><input type="text" class="amount" name="cas4[]" ></td>
                                                        <td><input type="text" class="amount" name="cas5[]" ></td>
                                                        <td><input type="text" class="amount" name="casTotal[]" ></td>

                                                    </tr>
                                                    <tr>
                                                        <td>Dot. Amortissement</td>
                                                        <td><input type="text" class="amount" name="cas1[]" ></td>
                                                        <td><input type="text" class="amount" name="cas2[]" ></td>
                                                        <td><input type="text" class="amount" name="cas3[]" ></td>
                                                        <td><input type="text" class="amount" name="cas4[]" ></td>
                                                        <td><input type="text" class="amount" name="cas5[]" ></td>
                                                        <td><input type="text" class="amount" name="casTotal[]" ></td>

                                                    </tr>
                                                    <tr>
                                                        <td>Effectif (vol)</td>
                                                        <td><input type="text" class="amount" name="cas1[]" ></td>
                                                        <td><input type="text" class="amount" name="cas2[]" ></td>
                                                        <td><input type="text" class="amount" name="cas3[]" ></td>
                                                        <td><input type="text" class="amount" name="cas4[]" ></td>
                                                        <td><input type="text" class="amount" name="cas5[]" ></td>
                                                        <td><input type="text" class="amount" name="casTotal[]" ></td>

                                                    </tr>
                                                    <tr>
                                                        <td>Salaire (valeur)</td>
                                                        <td><input type="text" class="amount" name="cas1[]" ></td>
                                                        <td><input type="text" class="amount" name="cas2[]" ></td>
                                                        <td><input type="text" class="amount" name="cas3[]" ></td>
                                                        <td><input type="text" class="amount" name="cas4[]" ></td>
                                                        <td><input type="text" class="amount" name="cas5[]" ></td>
                                                        <td><input type="text" class="amount" name="casTotal[]" ></td>

                                                    </tr>
                                                    <tr>
                                                        <td>Matière première</td>
                                                        <td><input type="text" class="amount" name="cas1[]" ></td>
                                                        <td><input type="text" class="amount" name="cas2[]" ></td>
                                                        <td><input type="text" class="amount" name="cas3[]" ></td>
                                                        <td><input type="text" class="amount" name="cas4[]" ></td>
                                                        <td><input type="text" class="amount" name="cas5[]" ></td>
                                                        <td><input type="text" class="amount" name="casTotal[]" ></td>

                                                    </tr>
                                                    <tr>
                                                        <td>Excédent brut d’exploitation</td>
                                                        <td><input type="text" class="amount" name="cas1[]" ></td>
                                                        <td><input type="text" class="amount" name="cas2[]" ></td>
                                                        <td><input type="text" class="amount" name="cas3[]" ></td>
                                                        <td><input type="text" class="amount" name="cas4[]" ></td>
                                                        <td><input type="text" class="amount" name="cas5[]" ></td>
                                                        <td><input type="text" class="amount" name="casTotal[]" ></td>

                                                    </tr>

                                                    <tr>
                                                        <td>Résultat net</td>
                                                        <td><input type="text" class="amount" name="cas1[]" ></td>
                                                        <td><input type="text" class="amount" name="cas2[]" ></td>
                                                        <td><input type="text" class="amount" name="cas3[]" ></td>
                                                        <td><input type="text" class="amount" name="cas4[]" ></td>
                                                        <td><input type="text" class="amount" name="cas5[]" ></td>
                                                        <td><input type="text" class="amount" name="casTotal[]" ></td>

                                                    </tr>
                                                </thead>

                                            </tbody>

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

                                <div class="page-title">
                                    <h5 class="text-bold">@lang('label.eff_emp')</h5>
                                </div>

                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="table-responsive">
                                            <table class="table">
                                                <thead>
                                                    <tr>
                                                        <th>Désignations</th>
                                                        <th>@lang("label.year") 1</th>
                                                        <th>@lang("label.year") 2</th>
                                                        <th>@lang("label.year") 3</th>
                                                        <th>@lang("label.year") 4</th>
                                                        <th>@lang("label.year") 5</th>
                                                    </tr>

                                                </thead>
                                                <tbody >
                                                    <thead>
                                                        <tr>
                                                            <td>Effectifs d’emplois par catégorie socio professionnelle</td>
                                                            <td><input type="text" class="amount" name="volInvs1[]" ></td>
                                                            <td><input type="text" class="amount" name="volInvs2[]" ></td>
                                                            <td><input type="text" class="amount" name="volInvs3[]" ></td>
                                                            <td><input type="text" class="amount" name="volInvs4[]" ></td>
                                                            <td><input type="text" class="amount" name="volInvs5[]" ></td>

                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div>

                                                                    Nationaux <br>
                                                                    -	Personnel d’encadrement <br>
                                                                    -	Agents de maîtrise<br>
                                                                    -	Personnel d’exécution<br><br>

                                                                    Etrangers<br>
                                                                    -	Personnel d’encadrement<br>
                                                                    -	Personnel de maîtrise<br>
                                                                </div>

                                                            </td>
                                                            <td><input type="text" class="amount" name="prods1[]" ></td>
                                                            <td><input type="text" class="amount" name="prods2[]" ></td>
                                                            <td><input type="text" class="amount" name="prods3[]" ></td>
                                                            <td><input type="text" class="amount" name="prods4[]" ></td>
                                                            <td><input type="text" class="amount" name="prods5[]" ></td>

                                                        </tr>
                                                        <tr>
                                                            <td>TOTAL</td>
                                                            <td><input type="text" class="amount" name="cas1[]" ></td>
                                                            <td><input type="text" class="amount" name="cas2[]" ></td>
                                                            <td><input type="text" class="amount" name="cas3[]" ></td>
                                                            <td><input type="text" class="amount" name="cas4[]" ></td>
                                                            <td><input type="text" class="amount" name="cas5[]" ></td>

                                                        </tr>


                                                    </thead>

                                                </tbody>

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


                            <div class="page-title">
                                <h5 class="text-bold">@lang('label.fichiers_charger')</h5>
                            </div>
                        <br><br>
                        <div class="form-group row">
                            <div class="col-12">
                                <label class="col-form-label col-md-12">@lang('label.demande_agrement') <span class="text-red">*</span></label>
                                <div class="col-md-12">
                                    <input class="form-control" type="file" required name="dem_ori">
                                </div>
                            </div>


                        </div>
                        <div class="form-group row">
                            <div class="col-4">
                                <label class="col-form-label col-md-12">@lang('label.num_identifiant') <span class="text-red">*</span></label>
                                <div class="col-md-12">
                                    <input class="form-control" type="file" required name="nui">
                                </div>
                            </div>
                            <div class="col-4">
                                <label class="col-form-label col-md-12">@lang('label.rccm') <span class="text-red">*</span></label>
                                <div class="col-md-12">
                                    <input class="form-control" type="file" required name="rccm">
                                </div>
                            </div>
                            <div class="col-4">
                                <label class="col-form-label col-md-12">@lang('label.attestation_immatriculation') <span class="text-red">*</span></label>
                                <div class="col-md-12">
                                    <input class="form-control" type="file" required name="att_im">
                                </div>
                            </div>
                            <div class="col-4">
                                <label class="col-form-label col-md-12">@lang('label.etude_faisabilite') <span class="text-red">*</span></label>
                                <div class="col-md-12">
                                    <input class="form-control" type="file" required name="etude_fai">
                                </div>
                            </div>


                        </div>

                        @if ($user->genre=="P")

                            <div class="form-group row">
                                <label class="col-form-label col-md-2">@lang('label.cni_certifiee') <span class="text-red">*</span></label>
                                <div class="col-md-10">
                                    <input class="form-control" type="file" required name="cni">
                                </div>
                            </div>
                        @else
                            <div class="form-group row">
                                <div class="col-6">
                                    <label class="col-form-label col-md-2">@lang('label.actionnaires') <span class="text-red">*</span></label>
                                <div class="col-md-10">
                                    <input class="form-control" type="file" required name="action">
                                </div>
                                </div>
                                <div class="col-6">
                                    <label class="col-form-label col-md-2">@lang('label.attestation_conformite') <span class="text-red">*</span></label>
                                    <div class="col-md-10">
                                        <input class="form-control" type="file" required name="acf">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-4">
                                    <label class="col-form-label col-md-2">@lang('label.patente') <span class="text-red">*</span></label>
                                    <div class="col-md-10">
                                        <input class="form-control" type="file" required name="patente">
                                    </div>
                                </div>
                                <div class="col-4">
                                    <label class="col-form-label col-md-2">@lang('label.liste_associes') <span class="text-red">*</span></label>
                                    <div class="col-md-10">
                                        <input class="form-control" type="file" required name="liste_ass">
                                    </div>
                                </div>
                                <div class="col-4">
                                    <label class="col-form-label col-md-2">@lang('label.statuts')<span class="text-red">*</span></label>
                                    <div class="col-md-10">
                                        <input class="form-control" type="file" required name="statuts">
                                    </div>
                                </div>



                            </div>
                        @endif

                    </div>

                    <br><br>

                    <div class="col-lg-12">
                        <button class="btn btn-submit me-2">@lang('label.save')</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

</div>
@stop

@section('script')
<script>


    $('#equip_plus').click(function () {

        var libelle = $('#sourceLabel').val();
        var montant= parseInt(parseInt($('#sourceAmount').val()));
        if(libelle && montant){

        }


        var line = '<tr>' +
            '<td class="text-center" style="width: 5%"><input type="checkbox" class="rem"></td>' +
            '<td><input type="hidden" name="libelles[]" value="' + libelle + '">' + libelle + '</td>' +
            '<td class="amounts text-center"><input type="hidden" name="montants[]" value="' + montant + '">' + money(montant) + '</td>' +
            '</tr>';

        $('#sources').append(line);
        $('#sourceLabel').val("");
        $('#sourceAmount').val("");
        sumAmount();




    });

    $('#com_minus').hover(function () {
            if ($('#sources tr').length === 1)
                $(this).attr('disabled', true);
        });

        function sumAmount() {
            var sumAmt = 0;

            $('.rem').each(function () {
                var amount = trimOver($(this).text(), null);
                if (parseInt(amount)) {
                    sumAmt += parseInt(amount);
                }
            });

            // $('#tot').val(sumAmt);
            // $('#total_dol').text(money(sumAmt)+' $');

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
                alertify.error("@lang('alertDanger.data_no_set')");
            }else{
                $('#myForm').submit();
            }
        });

</script>
@stop
