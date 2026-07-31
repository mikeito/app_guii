<?php


?>
@extends('layouts.dashboard')
@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>@lang('inscription.become_user')</h4>
            <h6>@lang('label.update')</h6>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{url('/inscription/update')}}" method="post" class="was-validated">
                @csrf

                <div class="row">
                    <div class="col-lg-6 col-sm-12 col-12">

                        <div class="form-group">
                                <label class="form-label">@lang('inscription.full_name') <span class="text-red">*</span></label>
                                <input type="text" value="{{$inscrit->nom_dem}}" name="nom" class="form-control" required>

                            </div>
                        <div class="form-group">
                            <label>@lang('inscription.gender') <span class="text-red">*</span></label>
                            <select class="form-select" name="sexe" id="sexe" required>
                                <option value="{{$inscrit->sexe}}">@lang('inscription.select_gender')</option>
                                <option value="M">@lang('inscription.male')</option>
                                <option value="F">@lang('inscription.female')</option>
                                <option value="G">@lang('inscription.group')</option>
                            </select>
                        </div>



                        <div class="form-group">
                            <label>@lang('inscription.activity_sector')<span class="text-red">*</span></label>
                            <select class="form-select" required name="secteur" id="secteur">
                                <option value="{{$inscrit->secteur}}">@lang('inscription.select_sector')</option>
                                @foreach ($secteurs as $secteur)
                                <option value="{{$secteur->id_secteur}}">{{$secteur->libelle}}</option>

                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>@lang('inscription.cni_rccm') <span class="text-red">*</span></label>
                            <input type="text" value="{{$inscrit->cnircmm}}" required name="cni_rccm" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>@lang('inscription.cni_location') <span class="text-red">*</span></label>
                            <input type="text" value="{{$inscrit->lieu_cni}}" name="lieu_cni_rccm">
                        </div>

                        <div class="form-group">
                            <label>@lang('inscription.website') <span class="text-red">*</span></label>
                            <input type="text" value="{{$inscrit->site_web}}" name="site_web">
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-12 col-12">


                        <div class="form-group">
                            <label>@lang('inscription.legal_nature') <span class="text-red">*</span></label>
                            <select class="select" name="nat_jur" id="nat_jur">
                                <option value="{{$inscrit->nat_jur}}">@lang('inscription.select_nature')</option>
                                <option value="SARL">@lang('inscription.sarl')</option>
                                <option value="SA">@lang('inscription.sa')</option>
                                <option value="UP">@lang('inscription.up')</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>@lang('inscription.gender') <span class="text-red">*</span></label>
                            <select class="select" name="genre" id="genre">
                                <option value="{{$inscrit->genre}}">@lang('inscription.select_nature')</option>
                                <option value="P">@lang('inscription.physical')</option>
                                <option value="M">@lang('inscription.moral')</optionv>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>@lang('inscription.nationality') <span class="text-red">*</span></label>
                            <input value="{{$inscrit->nation}}" type="text" name="nation">
                        </div>
                        <div class="form-group">
                            <label>@lang('inscription.cni_date') <span class="text-red">*</span></label>
                            <input type="date" value="{{$inscrit->date_cni}}" name="date_cni_rccm" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>@lang('inscription.nui') <span class="text-red">*</span></label>
                            <input type="text" value="{{$inscrit->niu}}" name="nui">
                        </div>


                    </div>


                    <div class="col-lg-12 float-end">
                        <button class="btn btn-submit me-2">@lang('inscription.save')</button>
                        <button class="btn btn-cancel">@lang('inscription.cancel')</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>
@stop

        @section('script')
            <script>
                $('#nat_jur').change(function(){

if($(this).val() == 'UP'){
    let line1 ='<option value="M">Masculin</option><option value="F">Féminin</option>';
    let line2='<option value="P">Physique</option>';

    $('#sexe').empty();
    $('#genre').empty();

    $('#sexe').append(line1);
    $('#genre').append(line2);
}
if($(this).val() == 'SA' || $(this).val() == 'SARL'){
    let line1 ='<option value="G">Groupe</option>';
    let line2='<option value="M">Morale</option>';

    $('#sexe').empty();
    $('#genre').empty();

    $('#sexe').append(line1);
    $('#genre').append(line2);
}
})
            </script>
        @stop
