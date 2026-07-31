@php
    $user= Session::get('user');

@endphp

@extends('layouts.dashboard')
@section('content')
<div class="content">

    @if($user->privilege=="3")

    <div class="row">
        <div class="form-group col-6">
            <label>@lang('label.date') <span class="text-red"></span></label>
            <input type="date" class="form-control" value="" name="date" id="date">

        </div>
    </div>
    <div class="row">
        <div class="col-lg-3 col-sm-6 col-12 d-flex">
            <div class="dash-count">
            <div class="dash-counts">
                <h4 id="dash1">{{$promoteurs}}</h4>
                <h5 >@lang('label.agreed_pme')</h5>
            </div>
            <div class="dash-imgs">
                <i data-feather="user-check"></i>
            </div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6 col-12 d-flex">
            <div class="dash-count das1">
            <div class="dash-counts">
                <h4 id="dash2">{{$visites}}</h4>
                <h5>@lang('label.visited_pme')</h5>
            </div>
            <div class="dash-imgs">
                <i data-feather="user-check"></i>
            </div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6 col-12 d-flex">
            <div class="dash-count das2">
            <div class="dash-counts">
                <h4 id="dash3">{{$traitees}}</h4>
                <h5>@lang('label.treated_agr')</h5>
            </div>
            <div class="dash-imgs">
                <i data-feather="file-text"></i>
            </div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6 col-12 d-flex">
            <div class="dash-count das3">
            <div class="dash-counts">
                <h4 id="dash4">{{$sessions}}</h4>
                <h5>@lang('label.sessions_agr')</h5>
            </div>
            <div class="dash-imgs">
                <i data-feather="file"></i>
            </div>
            </div>
        </div>
    </div>
    <di class="row">
        <div class="col-lg-3 col-sm-6 col-12 d-flex">
            <div class="dash-count das1">
            <div class="dash-counts">
                <h4 id="dash5">{{$delai}} @lang('label.days')</h4>
                <h5>@lang('label.treat_delay')</h5>
            </div>
            <div class="dash-imgs">
                <i data-feather="file"></i>
            </div>
            </div>
        </div>



    </div>
    @endif
</div>
@stop
@section('script')
<script>
    $('#date').change(function(){


        $.ajax({
            url: "{{ url('/getDash') }}",
            method: 'get',
            data: {

                date:$('#date').val()
            },
            success: function (data) {

                $('#dash1').text(data.promoteurs);
                $('#dash2').text(data.visites);
                $('#dash3').text(data.traitees);
                $('#dash4').text(data.sessions);
                $('#dash5').text(data.delai);


            }
        })
    });
</script>
@stop
