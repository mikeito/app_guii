
@extends('layouts.dashboard')
@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>@lang('label.note_service')</h4>
            <h6>@lang('label.planifiees')</h6>
        </div>


    </div>

    <div class="card">
        <div class="card-body">


            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>

                            <th>N° </th>
                            <th>@lang('label.from')</th>
                            <th>@lang('label.to') </th>

                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($notes as $note)

                            <tr>


                                <td>{{$note->num_nt}}</td>
                                <td>{{$note->date_fr}}</td>
                                <td>{{$note->date_to}}</td>

                                <td>
                                    <a class="me-3" href="{{url('/note_de_service/'.$note->id_nt.'/imprimer')}}">@lang('label.print')
                                        <img src="{{asset('img/icons/printer.svg')}}" alt="img">
                                    </a>
                                    <a class="me-3" href="{{url('/note_de_service/'.$note->id_nt.'/archiver')}}">Archive
                                        <img src="{{asset('img/icons/printer.svg')}}" alt="img">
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
@section('script')
    <script>
        
    </script>

@stop
