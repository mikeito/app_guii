@extends('layouts.dashboard')
@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Liste des Utilisateurs</h4>
            <h6>Gérer les Utilisateurs</h6>
        </div>


    </div>

    <div class="card">
        <div class="card-body">


            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>

                            <th>Nom d'utilisateur</th>
                            <th>Email</th>
                            <th>Profil </th>

                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)

                            <tr>


                                <td>{{$user->username}}</td>
                                <td>{{$user->email}}</td>
                                <td>{{$user->privilege}}</td>
                                

                                <td>
                                    <a class="me-3" href="{{url('/dossier/'.$user->iduser.'/avis_minfi')}}">
                                        <img src="{{asset('img/icons/plus.svg')}}" alt="img">
                                    </a>
                                    @if ($user->inscrit)
                                        
                                    <a class="me-3" href="{{url('/inscrit/'.$user->inscrit.'/update')}}">
                                        <img src="{{asset('img/icons/edit.svg')}}" alt="img">
                                    </a> 
                                    @endif
                                    <a class="me-3" href="{{url('/dossier/'.$user->iduser.'/avis_minfi')}}">
                                        <img src="{{asset('img/icons/delete.svg')}}" alt="img">
                                    </a>


                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@stop
