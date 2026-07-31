<?php

$user=Session::get('user');

?>
@extends('layouts.dashboard')
@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Gestion des agréments</h4>
            <h6>Relance</h6>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <form action="{{route("/dossiers/relancer/store")}}" id="myForm" method="post" enctype="multipart/form-data" novalidate>
                    @csrf
                    <div class="col-lg-12 col-sm-12 col-12">
                        <div class="page-title">
                            <h5 class="text-bold">Informations sur le projet</h5>
                        </div>
                        <br><br>
                        <div class="col-lg-12 col-sm-12 col-12">
                            <div class="row">
                                <div class="form-group col-6">
                                    <label>Investisseur <span class="text-red">*</span></label>
                                    <input type="text" value="{{$user->num}}::{{$user->nom_dem}}" readonly>
                                </div>
                                <div class="form-group col-6">
                                    <label>Titre du projet <span class="text-red">*</span></label>
                                    <input type="text" value="{{$dossier->titre_proj}}" readonly>
                                </div>

                            </div>
                        </div>

                        <input type="hidden" name="dossier" value="{$dossier->id_dos}">

                        <div class="col-lg-12 col-sm-12 col-12">
                            <div class="row">
                                <div class="form-group col-4">
                                    <label>Nombre d'employés <span class="text-red">*</span></label>
                                    <input type="text" name="nb_emp" value="{{$dossier->nb_emploi}}" required>
                                </div>
                                <div class="form-group col-4">
                                    <label>Chiffre d'affaire <span class="text-red">*</span></label>
                                    <input type="text" class="amount" value="{{money($dossier->ca)}}" name="ca" required>
                                </div>
                                <div class="form-group col-4">
                                    <label>Montant Investissement <span class="text-red">*</span></label>
                                    <input type="text" class="amount" value="{{money($dossier->mt_invest)}}" name="mt_inv" required>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-12 col-sm-12 col-12">
                            <div class="row">
                                <div class="form-group col-4">
                                    <label>Montant en banque <span class="text-red">*</span></label>
                                    <input type="text" class="amount" name="mt_banq" value="{{money($dossier->mt_bank)}}" required>
                                </div>
                                <div class="form-group col-4">
                                    <label>Fond propres <span class="text-red">*</span></label>
                                    <input type="text" class="amount" name="fd_propre" value="{{money($dossier->fond_prop)}}" required>
                                </div>
                                <div class="form-group col-4">
                                    <label>Taux de rentabilité interne<span class="text-red">*</span></label>
                                    <input type="text" class="amount" name="rent_int" value="{{money($dossier->rent_int)}}" required>
                                </div>

                            </div>
                        </div>

                        <div class="page-title">
                            <h5 class="text-bold">Fichiers à Charger</h5>
                        </div>
                        <br><br>
                        <div class="form-group row">
                            <div class="col-12">
                                <label class="col-form-label col-md-12">Demande d'agrément <span class="text-red">*</span></label>
                                <div class="col-md-12">
                                    <input class="form-control" type="file" required name="dem_ori">
                                </div>
                            </div>
                            

                        </div>
                        <div class="form-group row">
                            <div class="col-4">
                                <label class="col-form-label col-md-12">Numéro d'identifiant unique <span class="text-red">*</span></label>
                                <div class="col-md-12">
                                    <input class="form-control" type="file" required name="nui">
                                </div>
                            </div>
                            <div class="col-4">
                                <label class="col-form-label col-md-12">Attestation d'immatriculation <span class="text-red">*</span></label>
                                <div class="col-md-12">
                                    <input class="form-control" type="file" required name="att_im">
                                </div>
                            </div>
                            <div class="col-4">
                                <label class="col-form-label col-md-12">Etude de faisabilité <span class="text-red">*</span></label>
                                <div class="col-md-12">
                                    <input class="form-control" type="file" required name="etude_fai">
                                </div>
                            </div>


                        </div>

                        @if ($user->genre=="M")

                            <div class="form-group row">
                                <label class="col-form-label col-md-2">CNI certifiée <span class="text-red">*</span></label>
                                <div class="col-md-10">
                                    <input class="form-control" type="file" required name="cni">
                                </div>
                            </div>
                        @else
                            <div class="form-group row">
                                <div class="col-6">
                                    <label class="col-form-label col-md-2">Actionnaires <span class="text-red">*</span></label>
                                <div class="col-md-10">
                                    <input class="form-control" type="file" required name="action">
                                </div>
                                </div>
                                <div class="col-6">
                                    <label class="col-form-label col-md-2">Attestation de conformité fiscale <span class="text-red">*</span></label>
                                    <div class="col-md-10">
                                        <input class="form-control" type="file" required name="acf">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-4">
                                    <label class="col-form-label col-md-2">Patente <span class="text-red">*</span></label>
                                    <div class="col-md-10">
                                        <input class="form-control" type="file" required name="patente">
                                    </div>
                                </div>
                                <div class="col-4">
                                    <label class="col-form-label col-md-2">Liste des associés <span class="text-red">*</span></label>
                                    <div class="col-md-10">
                                        <input class="form-control" type="file" required name="liste_ass">
                                    </div>
                                </div>
                                <div class="col-4">
                                    <label class="col-form-label col-md-2">Statuts<span class="text-red">*</span></label>
                                    <div class="col-md-10">
                                        <input class="form-control" type="file" required name="statuts">
                                    </div>
                                </div>



                            </div>
                        @endif

                    </div>

                    <br><br>

                    <div class="col-lg-12">
                        <button class="btn btn-submit me-2">ENREGISTRER</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

</div>
@stop

@section('script')
<script>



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
