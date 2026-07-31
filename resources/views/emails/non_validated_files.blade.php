@extends('layouts.emaildash')
@section('content')

<div class="content">
    <h1>VALIDATION</h1>
    <p>Cher/chère <span>{{$inscrit->nom_dem}}</span>,</p>
    <ul>
        @foreach ($files as $file)
          <li>{{ $file }}</li>
        @endforeach
    </ul>
    
</div>
@stop
    