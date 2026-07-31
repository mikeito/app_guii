<?php

$user=Session::get('user');

?>
@extends('layouts.dashboard')
@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>@lang("sidebar.agreement_management")</h4>
            <h6>@lang('label.conformity')</h6>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">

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
                                    <label>@lang('label.num_promoteur') <span class="text-red">*</span></label>
                                    <input type="text" value="{{$demandeur->num}}" disabled>
                                </div>
                                <div class="form-group col-6">
                                    <label>@lang('label.titre_projet') <span class="text-red">*</span></label>
                                    <input type="text" value="{{$demande->titre_proj}}" disabled>
                                </div>

                            </div>
                        </div>

                        <div class="col-lg-12 col-sm-12 col-12">
                            <div class="row">
                                <div class="form-group col-4">
                                    <label>@lang('label.leader') 1 <span class="text-red">*</span></label>
                                    <input type="text" value="{{$demande->dirige1}}" disabled>
                                </div>
                                <div class="form-group col-4">
                                    <label>@lang('label.quality')  <span class="text-red">*</span></label>
                                    <input type="text" value="{{$demande->qualite1}}" disabled>
                                </div>
                                <div class="form-group col-4">
                                    <label>@lang('label.nationality')  <span class="text-red">*</span></label>
                                    <input type="text" value="{{$demande->nation1}}" disabled>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-12 col-sm-12 col-12">
                            <div class="row">
                                <div class="form-group col-4">
                                    <label>@lang('label.leader') 2 </label>
                                    <input type="text" value="{{$demande->dirige2}}" disabled>
                                </div>
                                <div class="form-group col-4">
                                    <label>@lang('label.quality')  </label>
                                    <input type="text" value="{{$demande->qualite2}}" disabled>
                                </div>
                                <div class="form-group col-4">
                                    <label>@lang('label.nationality')  </label>
                                    <input type="text" value="{{$demande->nation2}}" disabled>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-12 col-sm-12 col-12">
                            <div class="row">
                                <div class="form-group col-4">
                                    <label>@lang('label.leader') 3</label>
                                    <input type="text" value="{{$demande->dirige3}}" disabled>
                                </div>
                                <div class="form-group col-4">
                                    <label>@lang('label.quality')  </label>
                                    <input type="text" value="{{$demande->qualite3}}" disabled>
                                </div>
                                <div class="form-group col-4">
                                    <label>@lang('label.nationality')  </label>
                                    <input type="text" value="{{$demande->nation3}}" disabled>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-12 col-sm-12 col-12">
                            <div class="row">
                                <div class="form-group col-4">
                                    <label>@lang('label.nb_employes') <span class="text-red">*</span></label>
                                    <input type="text" value="{{$demande->nb_emploi}}" disabled>
                                </div>
                                <div class="form-group col-4">
                                    <label>@lang('label.chiffre_affaire') <span class="text-red">*</span></label>
                                    <input type="text" value="{{$demande->ca}}" disabled>
                                </div>
                                <div class="form-group col-4">
                                    <label>@lang('label.montant_investissement') <span class="text-red">*</span></label>
                                    <input type="text" value="{{$demande->mt_invest}}" disabled>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-12 col-sm-12 col-12">
                            <div class="row">
                                <div class="form-group col-4">
                                    <label>@lang('label.montant_banque') <span class="text-red">*</span></label>
                                    <input type="text" value="{{$demande->mt_bank}}" disabled>
                                </div>
                                <div class="form-group col-4">
                                    <label>@lang('label.fond_propre') <span class="text-red">*</span></label>
                                    <input type="text" value="{{$demande->fond_prop}}" disabled>
                                </div>
                                {{-- <div class="form-group col-4">
                                    <label>Montant Total équipements <span class="text-red">*</span></label>
                                    <input type="text" disabled>
                                </div> --}}

                            </div>
                        </div>

                        <form action="{{route("/demande/conformite")}}" method="post" enctype="multipart/form-data">
                            @csrf
                        <div class="page-title">
                            <h5 class="text-bold"@lang('label.fichiers_charges')</h5>
                        </div>
                        <input type="hidden" name="demande" value="{{$demande->id_dos}}">
                        <br><br>
                        <div class="form-group row">
                            <label class="col-form-label col-md-2">@lang('label.agreement_request') <span class="text-red">*</span></label>
                            <div class="col-md-2">
                                <a href="http://127.0.0.1:8000/storage/demandes/{{$demande->f_dem_ori}}" target="_blank" rel="noopener noreferrer"><i class="fa fa-download"></i></a>
                            </div>
                            <label class="checkboxs col-md-2">
                                <input type="checkbox" name="files[]" value="Demande d'agrément">
                                <span class="checkmarks"></span>
                            </label>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label col-md-2">@lang('label.num_identifiant') <span class="text-red">*</span></label>
                            <div class="col-md-2">
                                <a href="http://127.0.0.1:8000/storage/demandes/{{$demande->f_nui}}" target="_blank" rel="noopener noreferrer"><i class="fa fa-download"></i></a>
                            </div>
                            <label class="checkboxs col-md-2">
                                <input type="checkbox" name="files[]" value="Numéro d'identifiant unique">
                                <span class="checkmarks"></span>
                            </label>
                        </div>
                        <div class="form-group row">
                            <label class="col-form-label col-md-2">@lang('label.attestation_immatriculation')<span class="text-red">*</span></label>
                            <div class="col-md-2">
                                <a href="http://127.0.0.1:8000/storage/demandes/{{$demande->f_att_im}}" target="_blank" rel="noopener noreferrer"><i class="fa fa-download"></i></a>
                            </div>

                            <label class="checkboxs col-md-2">
                                <input type="checkbox" name="files[]" value="Attestion d'immatriculation">
                                <span class="checkmarks"></span>
                            </label>
                        </div>
                        <div class="form-group row">
                            <label class="col-form-label col-md-2">@lang('label.etude_faisabilite') <span class="text-red">*</span></label>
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
                            <label class="col-form-label col-md-2">@lang('label.cni_certifiee') <span class="text-red">*</span></label>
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
                            <label class="col-form-label col-md-2">@lang('label.statuts') <span class="text-red">*</span></label>
                            <div class="col-md-2">
                                <a href="http://127.0.0.1:8000/storage/demandes/{{$demande->f_statuts}}" target="_blank" rel="noopener noreferrer"><i class="fa fa-download"></i></a>
                            </div>
                            <label class="checkboxs col-md-2">
                                <input type="checkbox" name="files[]" value="Statut">
                                <span class="checkmarks"></span>
                            </label>
                        </div>
                        <div class="form-group row">
                            <label class="col-form-label col-md-2">@lang('label.actionnaires') <span class="text-red">*</span></label>
                            <div class="col-md-2">
                                <a href="http://127.0.0.1:8000/storage/demandes/{{$demande->f_action}}" target="_blank" rel="noopener noreferrer"><i class="fa fa-download"></i></a>
                            </div>
                            <label class="checkboxs col-md-2">
                                <input type="checkbox" name="files[]" value="Liste des actionnaires">
                                <span class="checkmarks"></span>
                            </label>
                        </div>


                        <div class="form-group row">
                            <label class="col-form-label col-md-2">@lang('label.attestation_conformite') <span class="text-red">*</span></label>
                            <div class="col-md-2">
                                <a href="http://127.0.0.1:8000/storage/demandes/{{$demande->f_acf}}" target="_blank" rel="noopener noreferrer"><i class="fa fa-download"></i></a>
                            </div>
                            <label class="checkboxs col-md-2">
                                <input type="checkbox" name="files[]" value="Attestation de conformité fiscale">
                                <span class="checkmarks"></span>
                            </label>
                        </div>
                        <div class="form-group row">
                            <label class="col-form-label col-md-2">@lang('label.patente') <span class="text-red">*</span></label>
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

                    <div class="col-lg-12 col-sm-12 col-12">
                        <div class="row">
                            <div class="form-group col-12">
                                <label>@lang('label.statut_conformite') <span class="text-red">*</span></label>
                                <input type="text" id="conformite" name="conformite" readonly>

                            </div>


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

</div>
@stop

@section('script')
<script>

const checkboxes = $('input[type="checkbox"]');
checkboxes.on('change', function() {

    function areAllCheckboxesChecked() {
    return checkboxes.filter(':checked').length === checkboxes.length;
    }

    // Example usage:
    if (areAllCheckboxesChecked()) {
        $('#conformite').val("@lang('label.conforme')");
    } else {
        $('#conformite').val("@lang('label.no_conforme')");
    }
});



</script>
@stop
