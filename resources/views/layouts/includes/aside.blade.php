<?php
$user= Session::get('user');

?>

@if($user->privilege=="1")

<div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>
                <li>
                    <a href="{{route('/home')}}"><img src="{{asset('img/icons/dashboard.svg')}}" alt="img"><span>
                            @lang('sidebar.home')</span></a>
                </li>
                <li class="submenu">
                    <a href="javascript:void(0);"><img src="{{asset('img/icons/product.svg')}}" alt="img"><span>@lang('sidebar.agreement_management')</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{route('/demande')}}" >@lang('sidebar.agreement_request')</a></li>
                        <li><a href="{{route('/demandes')}}">@lang('sidebar.my_requests')</a></li>
                    </ul>
                </li>



            </ul>
        </div>
    </div>
</div>
@endif


@if($user->privilege=="6")

<div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>
                <li>
                    <a href="{{route('/home')}}"><img src="{{asset('img/icons/dashboard.svg')}}" alt="img"><span>
                            @lang('sidebar.home')</span></a>
                </li>
                <li class="submenu">
                    <a href="javascript:void(0);"><img src="{{asset('img/icons/product.svg')}}" alt="img"><span>@lang('sidebar.agreement_management')</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{route('/demande')}}" >@lang('sidebar.agreement_request')</a></li>
                        <li><a href="{{route('/demandes')}}">@lang('sidebar.my_requests')</a></li>
                        <li><a href="{{route('/recette')}}">@lang('sidebar.receipt_payment')</a></li>
                        <li><a href="{{route('/dossiers_a_relancer')}}">@lang('sidebar.request_relaunch')</a></li>
                        <li><a href="{{route('/rapport_annuel')}}">@lang('sidebar.annual_report')</a></li>


                    </ul>
                </li>
                <li class="submenu">
                    <a href="javascript:void(0);"><img src="{{asset('img/icons/product.svg')}}" alt="img"><span>@lang('sidebar.equipment_management')</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{route('/ajouter_equipement')}}" >@lang('sidebar.add_equipment')</a></li>



                    </ul>
                </li>
                <li class="submenu">
                    <a href="javascript:void(0);"><img src="{{asset('img/icons/product.svg')}}" alt="img"><span>@lang('sidebar.amendment_management')</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{route('/demande_avenant')}}" >@lang('sidebar.amendment_request')</a></li>


                    </ul>
                </li>


            </ul>
        </div>
    </div>
</div>
@endif


{{-- **********************************CONFORMITEUR******************************************************** --}}
@if($user->privilege=="2")
<div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>
                <li>
                    <a href="{{route('/home')}}"><img src="{{asset('img/icons/dashboard.svg')}}" alt="img"><span>
                            @lang('sidebar.home')</span></a>
                </li>
                <li class="submenu">
                    <a href="javascript:void(0);"><img src="{{asset('img/icons/product.svg')}}" alt="img"><span>@lang('sidebar.agreement_management')</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{route('/demandes_a_conformer')}}" >@lang('sidebar.conformity')</a></li>


                    </ul>
                </li>


            </ul>
        </div>
    </div>
</div>
@endif
{{-- ***********************************************GESTIONNAIRE******************************************************* --}}
@if($user->privilege=="3")

<div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>
                <li>
                    <a href="{{route('/home')}}"><img src="{{asset('img/icons/dashboard.svg')}}" alt="img"><span>
                            @lang('sidebar.home')</span></a>
                </li>
                <li class="submenu">
                    <a href="javascript:void(0);"><img src="{{asset('img/icons/product.svg')}}" alt="img"><span>@lang('sidebar.agreement_management')</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{route('/demandes_a_valider')}}" >@lang('sidebar.validation')</a></li>
                        <li><a href="{{route('/distribution')}}" >@lang('sidebar.distribution')</a></li>
                        <li><a href="{{route('/convention')}}" >@lang('sidebar.convention_generation')</a></li>
                        <li><a href="{{route('/convention_generes')}}" >@lang('sidebar.convention_generated')</a></li>
                        <li><a href="{{route('/note_de_service')}}" >@lang('label.note_service')</a></li>
                        <li><a href="{{route('/note_de_service/liste')}}" >@lang('label.note_sheduled')</a></li>


                    </ul>
                </li>
                <li class="submenu">
                    <a href="javascript:void(0);"><img src="{{asset('img/icons/product.svg')}}" alt="img"><span>@lang('sidebar.meet_management')</span> <span class="menu-arrow"></span></a>
                    <ul>

                        <li><a href="{{route('/planifier_reunion')}}" >@lang('label.planification')</a></li>
                        <li><a href="{{route('/reunions_planifiees')}}" >@lang('label.planifiees')</a></li>


                    </ul>
                </li>
                <li class="submenu">
                    <a href="javascript:void(0);"><img src="{{asset('img/icons/product.svg')}}" alt="img"><span>@lang('sidebar.royalties_management')</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{route('/recettes_a_valider')}}" >@lang('sidebar.royalties_to_validate')</a></li>


                    </ul>
                </li>
                <li class="submenu">
                    <a href="javascript:void(0);"><img src="{{asset('img/icons/product.svg')}}" alt="img"><span>@lang('sidebar.control_management')</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{route('/planifier_controle')}}" >@lang('sidebar.planning')</a></li>
                        <li><a href="{{route('/controles_planifies')}}" >@lang('sidebar.list_of_planned_controls')</a></li>


                    </ul>
                </li>
                <li class="submenu">
                    <a href="javascript:void(0);"><img src="{{asset('img/icons/product.svg')}}" alt="img"><span>@lang('sidebar.evaluation_management')</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{route('/planifier_evaluation')}}" >@lang('sidebar.planning')</a></li>
                        <li><a href="{{route('/evaluations_planifies')}}" >@lang('sidebar.list_of_planned_evaluations')</a></li>


                    </ul>
                </li>
                <li class="submenu">
                    <a href="javascript:void(0);"><img src="{{asset('img/icons/product.svg')}}" alt="img"><span>@lang('sidebar.amendment_management')</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{route('/avenant_a_valider')}}" >@lang('sidebar.amendments_to_validate')</a></li>
                        <li><a href="{{route('/avenant_a_generer')}}" >@lang('sidebar.amendment_generation')</a></li>

                    </ul>
                </li>

                <li class="submenu">
                    <a href="javascript:void(0);"><img src="{{asset('img/icons/product.svg')}}" alt="img"><span>@lang('sidebar.user_management')</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{route('/liste_utilisateur')}}" >@lang('sidebar.user_list')</a></li>


                    </ul>
                </li>
                <li class="submenu">
                    <a href="javascript:void(0);"><img src="{{asset('img/icons/product.svg')}}" alt="img"><span>@lang('sidebar.reports')</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{route('/rapport/inscrits')}}" >Inscrits</a></li>
                        <li><a href="{{route('/rapport/investisseurs')}}" >Investisseurs</a></li>
                        <li><a href="{{route('/rapport/avenants')}}" >Avenants</a></li>
                        <li><a href="{{route('/rapport/utilisateurs')}}" >Utilisateurs</a></li>
                        <li><a href="{{route('/rapport/conventions')}}" >Conventions</a></li>
                        <li><a href="{{route('/rapport/agrements')}}" >Agréments</a></li>
                        <li><a href="{{route('/rapport/redevances')}}" >Redevances</a></li>
                        <li><a href="{{route('/rapport/controles')}}" >Controles</a></li>
                        <li><a href="{{route('/rapport/evaluations')}}" >Evaluations</a></li>
                        <li><a href="{{route('/rapport/rapports_annuel')}}" >Rapports annuels</a></li>
                        <li><a href="{{route('/rapport/notes_service')}}" >Notes de service</a></li>
                        <li><a href="{{route('/rapport/reunions')}}" >Réunions</a></li>


                    </ul>
                </li>


            </ul>
        </div>
    </div>
</div>
@endif

{{-- ***********************************************TRAITANTS******************************************************* --}}


@if($user->privilege=="4")

<div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>
                <li>
                    <a href="{{route('/home')}}"><img src="{{asset('img/icons/dashboard.svg')}}" alt="img"><span>
                            @lang('sidebar.home')</span></a>
                </li>
                <li class="submenu">
                    <a href="javascript:void(0);"><img src="{{asset('img/icons/product.svg')}}" alt="img"><span>@lang('sidebar.agreement_management')</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{route('/dossiers_a_traiter')}}" >@lang('sidebar.treatments')</a></li>


                    </ul>
                </li>


            </ul>
        </div>
    </div>
</div>
@endif

{{-- ***********************************************MINFI******************************************************* --}}


@if($user->privilege=="5")

<div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>
                <li>
                    <a href="{{route('/home')}}"><img src="{{asset('img/icons/dashboard.svg')}}" alt="img"><span>
                            @lang('sidebar.home')</span></a>
                </li>
                <li class="submenu">
                    <a href="javascript:void(0);"><img src="{{asset('img/icons/product.svg')}}" alt="img"><span>@lang('sidebar.agreement_management')</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{route('/dossiers_minfi')}}" >@lang('sidebar.opinions')</a></li>


                    </ul>
                </li>


            </ul>
        </div>
    </div>
</div>
@endif


