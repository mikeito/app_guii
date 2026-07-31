<?php

$user=Session::get('user');

?>
@extends('layouts.dashboard')
@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Gestion des dossiers</h4>
            <h6>Traitement</h6>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <form action="{{route("/dossier/traitement")}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="col-lg-12 col-sm-12 col-12">
                        <div class="page-title">
                            <h5 class="text-bold">Informations sur le projet</h5>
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
                                    <label>N° de l'Utilisateur <span class="text-red">*</span></label>
                                    <input type="text" value="{{$dossier->num_p}}:{{$dossier->nom_dem}}" disabled>
                                </div>
                                <input type="hidden" value="{{$dossier->id_dos}}" name="dossier">

                                <div class="form-group col-6">
                                    <label>Titre du projet <span class="text-red">*</span></label>
                                    <input type="text" value="{{$dossier->titre_proj}}" disabled>
                                </div>

                            </div>
                        </div>

                        <div class="col-lg-12 col-sm-12 col-12">
                            <div class="row">
                                <div class="form-group col-4">
                                    <label>Dirigeant 1 <span class="text-red">*</span></label>
                                    <input type="text" value="{{$dossier->dirige1}}" disabled>
                                </div>
                                <div class="form-group col-4">
                                    <label>Qualité <span class="text-red">*</span></label>
                                    <input type="text" value="{{$dossier->qualite1}}" disabled>
                                </div>
                                <div class="form-group col-4">
                                    <label>Nationnalité <span class="text-red">*</span></label>
                                    <input type="text" value="{{$dossier->nation1}}" disabled>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-12 col-sm-12 col-12">
                            <div class="row">
                                <div class="form-group col-4">
                                    <label>Dirigeant 2</label>
                                    <input type="text" value="{{$dossier->dirigeant2}}" disabled>
                                </div>
                                <div class="form-group col-4">
                                    <label>Qualité  </label>
                                    <input type="text" value="{{$dossier->qualite2}}" disabled>
                                </div>
                                <div class="form-group col-4">
                                    <label>Nationnalité  </label>
                                    <input type="text" value="{{$dossier->nation2}}" disabled>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-12 col-sm-12 col-12">
                            <div class="row">
                                <div class="form-group col-4">
                                    <label>Dirigeant 3</label>
                                    <input type="text" value="{{$dossier->dirige3}}" disabled>
                                </div>
                                <div class="form-group col-4">
                                    <label>Qualité  </label>
                                    <input type="text" value="{{$dossier->qualite3}}" disabled>
                                </div>
                                <div class="form-group col-4">
                                    <label>Nationnalité  </label>
                                    <input type="text" value="{{$dossier->nation3}}" disabled>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-12 col-sm-12 col-12">
                            <div class="row">
                                <div class="form-group col-4">
                                    <label>Nombre d'employés <span class="text-red">*</span></label>
                                    <input type="text" value="{{$dossier->nb_emploi}}" disabled>
                                </div>
                                <div class="form-group col-4">
                                    <label>Chiffre d'affaire <span class="text-red">*</span></label>
                                    <input type="text" value="{{$dossier->ca}}" disabled>
                                </div>
                                <div class="form-group col-4">
                                    <label>Montant Investissement <span class="text-red">*</span></label>
                                    <input type="text" value="{{$dossier->mt_invest}}" disabled>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-12 col-sm-12 col-12">
                            <div class="row">
                                <div class="form-group col-4">
                                    <label>Montant en banque <span class="text-red">*</span></label>
                                    <input type="text" value="{{$dossier->mt_bank}}" disabled>
                                </div>
                                <div class="form-group col-4">
                                    <label>Fond propres <span class="text-red">*</span></label>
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
                        <br>
                        <br>
                        <div class="page-title">
                            <h5 class="text-bold">Fichiers à importer</h5>
                        </div>
                        <br><br>
                        <div class="form-group row">
                            <label class="col-form-label col-md-2">Demande d'agrément original <span class="text-red">*</span></label>
                            <div class="col-md-2">
                                <a href="http://127.0.0.1:8000/storage/demandes/{{$dossier->f_dem_ori}}" target="_blank" rel="noopener noreferrer"><i class="fa fa-download"></i></a>
                            </div>

                        </div>
                        <div class="form-group row">
                            <label class="col-form-label col-md-2">Numéro d'identifiant unique <span class="text-red">*</span></label>
                            <div class="col-md-2">
                                <a href="http://127.0.0.1:8000/storage/demandes/{{$dossier->f_nui}}" target="_blank" rel="noopener noreferrer"><i class="fa fa-download"></i></a>
                            </div>

                        </div>
                        <div class="form-group row">
                            <label class="col-form-label col-md-2">Attestion d'immatriculation <span class="text-red">*</span></label>
                            <div class="col-md-2">
                                <a href="http://127.0.0.1:8000/storage/demandes/{{$dossier->f_att_im}}" target="_blank" rel="noopener noreferrer"><i class="fa fa-download"></i></a>
                            </div>


                        </div>
                        <div class="form-group row">
                            <label class="col-form-label col-md-2">Etude de faisabilité <span class="text-red">*</span></label>
                            <div class="col-md-2">
                                <a href="http://127.0.0.1:8000/storage/demandes/{{$dossier->f_etude_fai}}" target="_blank" rel="noopener noreferrer"><i class="fa fa-download"></i></a>
                            </div>

                        </div>

                        {{-- personne physique --}}
                        @if($dossier->genre== "P")
                        <div class="form-group row">
                            <label class="col-form-label col-md-2">CNI certifiée <span class="text-red">*</span></label>
                            <div class="col-md-2">
                                <a href="http://127.0.0.1:8000/storage/demandes/{{$dossier->f_cni}}" target="_blank" rel="noopener noreferrer"><i class="fa fa-download"></i></a>
                            </div>

                        </div>
                        @else
                        {{-- personne morale --}}
                        <div class="form-group row">
                            <label class="col-form-label col-md-2">Statut <span class="text-red">*</span></label>
                            <div class="col-md-2">
                                <a href="http://127.0.0.1:8000/storage/demandes/{{$dossier->f_statuts}}" target="_blank" rel="noopener noreferrer"><i class="fa fa-download"></i></a>
                            </div>

                        </div>
                        <div class="form-group row">
                            <label class="col-form-label col-md-2">Actionnaires <span class="text-red">*</span></label>
                            <div class="col-md-2">
                                <a href="http://127.0.0.1:8000/storage/demandes/{{$dossier->f_action}}" target="_blank" rel="noopener noreferrer"><i class="fa fa-download"></i></a>
                            </div>

                        </div>


                        <div class="form-group row">
                            <label class="col-form-label col-md-2">Attestation de conformité fiscale <span class="text-red">*</span></label>
                            <div class="col-md-2">
                                <a href="http://127.0.0.1:8000/storage/demandes/{{$dossier->f_acf}}" target="_blank" rel="noopener noreferrer"><i class="fa fa-download"></i></a>
                            </div>

                        </div>
                        <div class="form-group row">
                            <label class="col-form-label col-md-2">Patente <span class="text-red">*</span></label>
                            <div class="col-md-2">
                                <a href="http://127.0.0.1:8000/storage/demandes/{{$dossier->f_patente}}" target="_blank" rel="noopener noreferrer"><i class="fa fa-download"></i></a>
                            </div>

                        </div>

                       @endif

                        <br><br>
                        <div class="page-title">
                            <h4>Traitement</h4>
                        </div>

                        <div class="row">

                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title">Note Explicative</h5>
                                    </div>
                                    <div class="card-body">
                                        <div id="summernote"></div>
                                    </div>
                                </div>
                                <input type="hidden" name="note_expl" id="note_expl">
                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title">Fiche synthétique</h5>
                                    </div>
                                    <a class="me-3" href="{{url('/dossier/'.$dossier->id_dos.'/fiche_synthetique')}}" title="">
                                        <img src="{{asset('img/icons/eye.svg')}}" alt="img">
                                    </a>
                                </div>
                            </div>

                            <input type="hidden" name="lettre_trans" id="lettre_trans">
                        </div>
                        <div class="form-group row">
                            <label class="col-form-label col-md-2">Lettre de transmission <span class="text-red">*</span></label>
                            <div class="col-md-10">
                                <input class="form-control" type="file" required name="lettre_trans">
                            </div>
                        </div>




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
