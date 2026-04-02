@extends('layouts/default')

@section('title')
New Password Entry
@parent
@stop

@section('content')
<div class="row">
    <div class="col-md-8 col-md-offset-2">
        <form method="POST" action="{{ route('passwords.store') }}" class="form-horizontal" autocomplete="off">
            @csrf
            <div class="box box-default">
                <div class="box-header with-border">
                    <h2 class="box-title">New Password Entry</h2>
                </div>
                <div class="box-body">
                    @include('passwords._form', ['entry' => null])
                </div>
                <div class="box-footer text-right">
                    <a class="btn btn-link" href="{{ route('passwords.index') }}">Cancel</a>
                    <button type="submit" class="btn btn-primary"><x-icon type="checkmark" /> Save</button>
                </div>
            </div>
        </form>
    </div>
</div>
@stop
