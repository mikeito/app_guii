<?php

$user=Session::get('user');

?>
@extends('layouts.dashboard')
@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Gestion des agréments</h4>
            <h6>Demande</h6>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <form action="{{route("/demande/store")}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="col-lg-12 col-sm-12 col-12">
                        <div class="page-title">
                            <h5 class="text-bold">Informations sur le projet</h5>
                        </div>
                        <br><br>
                        <div class="col-lg-12 col-sm-12 col-12">
                            <div class="row">
                                <div class="form-group col-6">
                                    <label>N° de l'inscrit <span class="text-red">*</span></label>
                                    <input type="text" value="{{$demandeur->num}}" disabled>
                                </div>
                                <div class="form-group col-6">
                                    <label>Titre du projet <span class="text-red">*</span></label>
                                    <input type="text" value="{{$demande->titre_proj}}" disabled>
                                </div>

                            </div>
                        </div>

                        <div class="col-lg-12 col-sm-12 col-12">
                            <div class="row">
                                <div class="form-group col-4">
                                    <label>Dirigeant 1 <span class="text-red">*</span></label>
                                    <input type="text" value="{{$demande->dirige1}}" disabled>
                                </div>
                                <div class="form-group col-4">
                                    <label>Qualité <span class="text-red">*</span></label>
                                    <input type="text" value="{{$demande->qualite1}}" disabled>
                                </div>
                                <div class="form-group col-4">
                                    <label>Nationnalité <span class="text-red">*</span></label>
                                    <input type="text" value="{{$demande->nation1}}" disabled>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-12 col-sm-12 col-12">
                            <div class="row">
                                <div class="form-group col-4">
                                    <label>Dirigeant 2</label>
                                    <input type="text" value="{{$demande->dirige2}}" disabled>
                                </div>
                                <div class="form-group col-4">
                                    <label>Qualité  </label>
                                    <input type="text" value="{{$demande->qualite2}}" disabled>
                                </div>
                                <div class="form-group col-4">
                                    <label>Nationnalité  </label>
                                    <input type="text" value="{{$demande->nation2}}" disabled>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-12 col-sm-12 col-12">
                            <div class="row">
                                <div class="form-group col-4">
                                    <label>Dirigeant 3</label>
                                    <input type="text" value="{{$demande->dirige3}}" disabled>
                                </div>
                                <div class="form-group col-4">
                                    <label>Qualité  </label>
                                    <input type="text" value="{{$demande->qualite3}}" disabled>
                                </div>
                                <div class="form-group col-4">
                                    <label>Nationnalité  </label>
                                    <input type="text" value="{{$demande->nation3}}" disabled>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-12 col-sm-12 col-12">
                            <div class="row">
                                <div class="form-group col-4">
                                    <label>Nombre d'employés <span class="text-red">*</span></label>
                                    <input type="text" value="{{$demande->nb_emploi}}" disabled>
                                </div>
                                <div class="form-group col-4">
                                    <label>Chiffre d'affaire <span class="text-red">*</span></label>
                                    <input type="text" value="{{$demande->ca}}" disabled>
                                </div>
                                <div class="form-group col-4">
                                    <label>Montant Investissement <span class="text-red">*</span></label>
                                    <input type="text" value="{{$demande->mt_invest}}" disabled>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-12 col-sm-12 col-12">
                            <div class="row">
                                <div class="form-group col-4">
                                    <label>Montant en banque <span class="text-red">*</span></label>
                                    <input type="text" value="{{$demande->mt_bank}}" disabled>
                                </div>
                                <div class="form-group col-4">
                                    <label>Fond propres <span class="text-red">*</span></label>
                                    <input type="text" value="{{$demande->fond_prop}}" disabled>
                                </div>
                                {{-- <div class="form-group col-4">
                                    <label>Montant Total équipements <span class="text-red">*</span></label>
                                    <input type="text" disabled>
                                </div> --}}

                            </div>
                        </div>

                        <br>
                        <br>
                        <br>
                        <br>
                        <div class="page-title">
                            <h5 class="text-bold">Fichiers à importer</h5>
                        </div>
                        <br><br>
                        <div class="form-group row">
                            <label class="col-form-label col-md-2">Demande d'agrément original <span class="text-red">*</span></label>
                            <div class="col-md-2">
                                <a href="http://127.0.0.1:8000/storage/demandes/{{$demande->f_dem_ori}}" target="_blank" rel="noopener noreferrer"><i class="fa fa-download"></i></a>
                            </div>
                            <label class="checkboxs col-md-2">
                                <input type="checkbox" name="files[]" value="Demande d'agrément">
                                <span class="checkmarks"></span>
                            </label>
                        </div>
                        
                        <div class="form-group row">
                            <label class="col-form-label col-md-2">Numéro d'identifiant unique <span class="text-red">*</span></label>
                            <div class="col-md-2">
                                <a href="http://127.0.0.1:8000/storage/demandes/{{$demande->f_nui}}" target="_blank" rel="noopener noreferrer"><i class="fa fa-download"></i></a>
                            </div>
                            <label class="checkboxs col-md-2">
                                <input type="checkbox" name="files[]" value="Numéro d'identifiant unique">
                                <span class="checkmarks"></span>
                            </label>
                        </div>
                        <div class="form-group row">
                            <label class="col-form-label col-md-2">Attestion d'immatriculation <span class="text-red">*</span></label>
                            <div class="col-md-2">
                                <a href="http://127.0.0.1:8000/storage/demandes/{{$demande->f_att_im}}" target="_blank" rel="noopener noreferrer"><i class="fa fa-download"></i></a>
                            </div>

                            <label class="checkboxs col-md-2">
                                <input type="checkbox" name="files[]" value="Attestion d'immatriculation">
                                <span class="checkmarks"></span>
                            </label>
                        </div>
                        <div class="form-group row">
                            <label class="col-form-label col-md-2">Etude de faisabilité <span class="text-red">*</span></label>
                            <div class="col-md-2">
                                <a href="http://127.0.0.1:8000/storage/demandes/{{$demande->f_etude_fai}}" target="_blank" rel="noopener noreferrer"><i class="fa fa-download"></i></a>
                            </div>
                            <label class="checkboxs col-md-2">
                                <input type="checkbox" name="files[]" value="Etude de faisabilité">
                                <span class="checkmarks"></span>
                            </label>
                        </div>

                        {{-- personne physique --}}
                        @if($demandeur->genre== "P")
                        <div class="form-group row">
                            <label class="col-form-label col-md-2">CNI certifiée <span class="text-red">*</span></label>
                            <div class="col-md-2">
                                <a href="http://127.0.0.1:8000/storage/demandes/{{$demande->f_cni}}" target="_blank" rel="noopener noreferrer"><i class="fa fa-download"></i></a>
                            </div>
                            <label class="checkboxs col-md-2">
                                <input type="checkbox" name="files[]" value="CNI certifiée">
                                <span class="checkmarks"></span>
                            </label>
                        </div>
                        @else
                        {{-- personne morale --}}
                        <div class="form-group row">
                            <label class="col-form-label col-md-2">Statut <span class="text-red">*</span></label>
                            <div class="col-md-2">
                                <a href="http://127.0.0.1:8000/storage/demandes/{{$demande->f_statuts}}" target="_blank" rel="noopener noreferrer"><i class="fa fa-download"></i></a>
                            </div>
                            <label class="checkboxs col-md-2">
                                <input type="checkbox" name="files[]" value="Statut">
                                <span class="checkmarks"></span>
                            </label>
                        </div>
                        <div class="form-group row">
                            <label class="col-form-label col-md-2">Actionnaires <span class="text-red">*</span></label>
                            <div class="col-md-2">
                                <a href="http://127.0.0.1:8000/storage/demandes/{{$demande->f_action}}" target="_blank" rel="noopener noreferrer"><i class="fa fa-download"></i></a>
                            </div>
                            <label class="checkboxs col-md-2">
                                <input type="checkbox" name="files[]" value="Liste des actionnaires">
                                <span class="checkmarks"></span>
                            </label>
                        </div>


                        <div class="form-group row">
                            <label class="col-form-label col-md-2">Attestation de conformité fiscale <span class="text-red">*</span></label>
                            <div class="col-md-2">
                                <a href="http://127.0.0.1:8000/storage/demandes/{{$demande->f_acf}}" target="_blank" rel="noopener noreferrer"><i class="fa fa-download"></i></a>
                            </div>
                            <label class="checkboxs col-md-2">
                                <input type="checkbox" name="files[]" value="Attestation de conformité fiscale">
                                <span class="checkmarks"></span>
                            </label>
                        </div>
                        <div class="form-group row">
                            <label class="col-form-label col-md-2">Patente <span class="text-red">*</span></label>
                            <div class="col-md-2">
                                <a href="http://127.0.0.1:8000/storage/demandes/{{$demande->f_patente}}" target="_blank" rel="noopener noreferrer"><i class="fa fa-download"></i></a>
                            </div>
                            <label class="checkboxs col-md-2">
                                <input type="checkbox" name="files[]" value="Patente">
                                <span class="checkmarks"></span>
                            </label>
                        </div>

                       @endif




                    </div>

                    <br><br>


                </form>

            </div>
        </div>
    </div>

</div>
@stop

@section('script')
<script>





</script>
@stop
