<?php

$user=Session::get('user');

?>
@extends('layouts.dashboard')
@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>@lang("sidebar.agreement_management")</h4>
            <h6>@lang("label.minfi_opinion")</h6>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <form action="{{route("/dossier/avis_minfi")}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="col-lg-12 col-sm-12 col-12">
                        <div class="page-title">
                            <h5 class="text-bold">@lang("label.info_projet")</h5>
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
                                    <label>@lang("label.promoter_number") <span class="text-red">*</span></label>
                                    <input type="text" value="{{$demandeur->num}}:{{$demandeur->nom_dem}}" disabled>
                                </div>
                                <input type="hidden" value="{{$dossier->id_dos}}" name="dossier">

                                <div class="form-group col-6">
                                    <label>@lang("label.project_title") <span class="text-red">*</span></label>
                                    <input type="text" value="{{$dossier->titre_proj}}" disabled>
                                </div>

                            </div>
                        </div>

                        <div class="col-lg-12 col-sm-12 col-12">
                            <div class="row">
                                <div class="form-group col-4">
                                    <label>@lang("label.leader") 1 <span class="text-red">*</span></label>
                                    <input type="text" value="{{$dossier->dirige1}}" disabled>
                                </div>
                                <div class="form-group col-4">
                                    <label>@lang("label.quality") <span class="text-red">*</span></label>
                                    <input type="text" value="{{$dossier->qualite1}}" disabled>
                                </div>
                                <div class="form-group col-4">
                                    <label>@lang("label.nationality") <span class="text-red">*</span></label>
                                    <input type="text" value="{{$dossier->nation1}}" disabled>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-12 col-sm-12 col-12">
                            <div class="row">
                                <div class="form-group col-4">
                                    <label>@lang("label.leader") 2</label>
                                    <input type="text" value="{{$dossier->dirige2}}" disabled>
                                </div>
                                <div class="form-group col-4">
                                    <label>@lang("label.quality")  </label>
                                    <input type="text" value="{{$dossier->qualite2}}" disabled>
                                </div>
                                <div class="form-group col-4">
                                    <label>@lang("label.nationality")  </label>
                                    <input type="text" value="{{$dossier->nation2}}" disabled>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-12 col-sm-12 col-12">
                            <div class="row">
                                <div class="form-group col-4">
                                    <label>@lang("label.leader") 3</label>
                                    <input type="text" value="{{$dossier->dirige3}}" disabled>
                                </div>
                                <div class="form-group col-4">
                                    <label>@lang("label.quality")  </label>
                                    <input type="text" value="{{$dossier->qualite3}}" disabled>
                                </div>
                                <div class="form-group col-4">
                                    <label>@lang("label.nationality")  </label>
                                    <input type="text" value="{{$dossier->nation3}}" disabled>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-12 col-sm-12 col-12">
                            <div class="row">
                                <div class="form-group col-4">
                                    <label>@lang("label.nb_employes") <span class="text-red">*</span></label>
                                    <input type="text" value="{{$dossier->nb_emploi}}" disabled>
                                </div>
                                <div class="form-group col-4">
                                    <label>@lang("label.chiffre_affaire") <span class="text-red">*</span></label>
                                    <input type="text" value="{{$dossier->ca}}" disabled>
                                </div>
                                <div class="form-group col-4">
                                    <label>@lang("label.montant_investissement") <span class="text-red">*</span></label>
                                    <input type="text" value="{{$dossier->mt_invest}}" disabled>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-12 col-sm-12 col-12">
                            <div class="row">
                                <div class="form-group col-4">
                                    <label>@lang("label.montant_banque") <span class="text-red">*</span></label>
                                    <input type="text" value="{{$dossier->mt_bank}}" disabled>
                                </div>
                                <div class="form-group col-4">
                                    <label>@lang("label.fond_propre") <span class="text-red">*</span></label>
                                    <input type="text" value="{{$dossier->fond_prop}}" disabled>
                                </div>
                                {{-- <div class="form-group col-4">
                                    <label>Montant Total équipements <span class="text-red">*</span></label>
                                    <input type="text" disabled>
                                </div> --}}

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
                            <h5 class="text-bold">@lang("label.files_to_import")</h5>
                        </div>
                        <br><br>
                        <div class="form-group row">
                            <label class="col-form-label col-md-2">@lang("label.demande_agrement") <span class="text-red">*</span></label>
                            <div class="col-md-2">
                                <a href="http://127.0.0.1:8000/storage/demandes/{{$dossier->f_dem_ori}}" target="_blank" rel="noopener noreferrer"><i class="fa fa-download"></i></a>
                            </div>

                        </div>

                        <div class="form-group row">
                            <label class="col-form-label col-md-2">@lang("label.num_identifiant") <span class="text-red">*</span></label>
                            <div class="col-md-2">
                                <a href="http://127.0.0.1:8000/storage/demandes/{{$dossier->f_nui}}" target="_blank" rel="noopener noreferrer"><i class="fa fa-download"></i></a>
                            </div>

                        </div>
                        <div class="form-group row">
                            <label class="col-form-label col-md-2">@lang("label.attestation_immatriculation") <span class="text-red">*</span></label>
                            <div class="col-md-2">
                                <a href="http://127.0.0.1:8000/storage/demandes/{{$dossier->f_att_im}}" target="_blank" rel="noopener noreferrer"><i class="fa fa-download"></i></a>
                            </div>


                        </div>
                        <div class="form-group row">
                            <label class="col-form-label col-md-2">@lang("label.etude_faisabilite") <span class="text-red">*</span></label>
                            <div class="col-md-2">
                                <a href="http://127.0.0.1:8000/storage/demandes/{{$dossier->f_etude_fai}}" target="_blank" rel="noopener noreferrer"><i class="fa fa-download"></i></a>
                            </div>

                        </div>

                        {{-- personne physique --}}
                        @if($dossier->genre== "P")
                        <div class="form-group row">
                            <label class="col-form-label col-md-2">@lang("label.cni_certifiee") <span class="text-red">*</span></label>
                            <div class="col-md-2">
                                <a href="http://127.0.0.1:8000/storage/demandes/{{$dossier->f_cni}}" target="_blank" rel="noopener noreferrer"><i class="fa fa-download"></i></a>
                            </div>

                        </div>
                        @else
                        {{-- personne morale --}}
                        <div class="form-group row">
                            <label class="col-form-label col-md-2">@lang("label.statuts") <span class="text-red">*</span></label>
                            <div class="col-md-2">
                                <a href="http://127.0.0.1:8000/storage/demandes/{{$dossier->f_statuts}}" target="_blank" rel="noopener noreferrer"><i class="fa fa-download"></i></a>
                            </div>

                        </div>
                        <div class="form-group row">
                            <label class="col-form-label col-md-2">@lang("label.actionnaires") <span class="text-red">*</span></label>
                            <div class="col-md-2">
                                <a href="http://127.0.0.1:8000/storage/demandes/{{$dossier->f_action}}" target="_blank" rel="noopener noreferrer"><i class="fa fa-download"></i></a>
                            </div>

                        </div>


                        <div class="form-group row">
                            <label class="col-form-label col-md-2">@lang("label.attestation_conformite_fiscale") <span class="text-red">*</span></label>
                            <div class="col-md-2">
                                <a href="http://127.0.0.1:8000/storage/demandes/{{$dossier->f_acf}}" target="_blank" rel="noopener noreferrer"><i class="fa fa-download"></i></a>
                            </div>

                        </div>
                        <div class="form-group row">
                            <label class="col-form-label col-md-2">@lang("label.patente") <span class="text-red">*</span></label>
                            <div class="col-md-2">
                                <a href="http://127.0.0.1:8000/storage/demandes/{{$dossier->f_patente}}" target="_blank" rel="noopener noreferrer"><i class="fa fa-download"></i></a>
                            </div>

                        </div>

                       @endif

                        <div class="form-group row">
                            <label class="col-form-label col-md-2">@lang("label.explanatory_note") <span class="text-red">*</span></label>
                            <div class="col-md-10">
                                {!!$dossier->note_expl!!}
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">@lang("label.synthetic_sheet")</h5>
                                </div>
                                <a class="me-3" href="{{url('/dossier/'.$dossier->id_dos.'/fiche_synthetique')}}" title="">
                                    <img src="{{asset('img/icons/eye.svg')}}" alt="img">
                                </a>
                            </div>
                        </div>

                        <br><br>
                        <div class="page-title">
                            <h4>@lang("label.processing")</h4>
                        </div>

                        <div class="row">
                            <div class="form-group col-12">
                                <label>@lang("label.opinion") <span class="text-red">*</span></label>
                                <select class="select" name="avis" id="nat_jur">
                                    <option value="">@lang("label.minfi_opinion")</option>
                                    <option value="F">@lang("label.favorable")</option>
                                    <option value="F">@lang("label.unfavorable")</option>

                                </select>

                            </div>
                            <div class="form-group col-12">
                                <label>@lang("label.type_promoteur") <span class="text-red">*</span></label>
                                <select class="select" name="type" id="type">
                                    <option>@lang("label.type_promoteur")</option>
                                    <option value="N">@lang("label.new")</option>
                                    <option value="E">@lang("label.exist")</option>

                                </select>

                            </div>


                        </div>

                        <div class="form-group row">
                            <label class="col-form-label col-md-2">@lang("label.minfi_transmission_letter") <span class="text-red">*</span></label>
                            <div class="col-md-10">
                                <input class="form-control" type="file" required name="fiche_avis">
                            </div>
                        </div>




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


    $(document).ready(function() {
        $('#summernote2').summernote({
          height: 300,
          toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'italic', 'underline', 'clear']],
            ['fontsize', ['fontsize']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link', 'image', 'video']],
            ['view', ['fullscreen', 'codeview']],
          ]
        });

        $('#summernote').on('summernote.change', function() {
            var content = $('#summernote').summernote('code');
            $('#note_expl').val(content);
        });

        $('#summernote2').on('summernote.change', function() {
            var content = $('#summernote2').summernote('code');
            $('#lettre_trans').val(content);
        });
    });


</script>
@stop
