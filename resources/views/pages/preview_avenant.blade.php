<?php

$user = Session::get('user');

?>
@extends('layouts.dashboard')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Gestion des Avenants</h4>
                <h6>Validation</h6>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row">

                    <div class="col-lg-12 col-sm-12 col-12">

                        <br><br>

                        <form action="{{ route('/avenant/validation/store') }}" method="post" enctype="multipart/form-data">
                            @csrf


                            <div class="col-lg-12 col-sm-12 col-12">
                                <div class="row">
                                    <div class="form-group col-12">
                                        <label>Dossiers <span class="text-red">*</span></label>
                                        <select class="select" name="dossier" disabled>
                                        
                                                <option value="{{ $dossier->id_dos }}">{{ $dossier->inscrit }} :
                                                    {{ $dossier->num_d }} : {{ $dossier->titre_proj }}</option>
                                        </select>

                                    </div>


                                </div>
                                <div class="row">
                                    <div class="form-group col-12">
                                        <label>Type d'avenant <span class="text-red">*</span></label>
                                        <select class="select" name="type" id="type">
                                            <option value="{{$avenant->type}}">{{$avenant->type}}</option>

                                            
                                        </select>

                                    </div>


                                </div>
                                <div class="row">
                                    <div class="form-group col-12">
                                        <label>Nouvelle valeur <span class="text-red">*</span></label>
                                        <input type="text" value="{{$avenant->value}}" disabled>

                                    </div>


                                </div>
                                <input type="hidden" name="avenant" value="{{$avenant->id_av}}">
                                <div id="cm" style="display: none;">

                                    <div class="page-title">
                                        <h5 class="text-bold"> Nouveaux Equipements</h5>
                                    </div>
                                    <br><br>

                            

                                    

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
                                                        @foreach ($equipements as $equipement)
                                            <tr>
                                                <td>{{$equipement->num_e}}</td>
                                                <td>{{$equipement->nom_com}}</td>
                                                <td>{{$equipement->code_dou}}</td>
                                                <td>{{$equipement->libelle_dou}}</td>
                                                <td>{{$equipement->quantite}}</td>
                                                <td>{{$equipement->unite}}</td>
                                                <td>{{$equipement->prix_unit}}</td>
                                                <td>{{$equipement->origine}}</td>
                                                <td>{{$equipement->mont_dev}}</td>
                                            </tr>
                                        @endforeach

                                                    </tbody>
                                                    <tfoot>
                                                        <tr>
                                                            <td colspan="2">Total : </td>
                                                            <td id="total_dol"><input type="hidden" id="total_dollar"
                                                                    name="total_equip"></td>

                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group col-12">
                                    <label>Décision <span class="text-red">*</span></label>
                                    <select class="select" name="statut" >
                                        <option value="V">Valider</option>
                                        <option value="R">Rejeter</option>

                                        
                                    </select>

                                </div>
                            </div>


                            <br><br>

                            <div class="col-lg-12">
                                <button class="btn btn-submit me-2">ENREGISTRER</button>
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
        $(document).ready(function() {
            let type= $('#type').val();
            if(type=='CM'){
                $('#cm').show();
            }
            if(type!='CM'){
                $('#cm').hide();
            }
        });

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
