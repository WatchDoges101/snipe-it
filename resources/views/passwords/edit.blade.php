@extends('layouts/default')

@section('title')
Edit Password Entry
@parent
@stop

@section('content')
@php
    $selectedReturnTo = old('return_to', $returnTo ?? 'index');
    $cancelUrl = $selectedReturnTo === 'entry' ? route('passwords.show', $entry) : route('passwords.index');
@endphp
<div class="row">
    <div class="col-md-12">
        <form method="POST" action="{{ route('passwords.update', $entry) }}" class="form-horizontal" autocomplete="off">
            @csrf
            @method('PUT')
            <div class="box box-default">
                <div class="box-header with-border">
                    <h2 class="box-title">Edit Password Entry</h2>
                </div>
                <div class="box-body">
                    @include('passwords._form', ['entry' => $entry])

                    <div class="form-group {{ $errors->has('return_to') ? 'has-error' : '' }}">
                        <label for="return_to" class="col-md-12 control-label" style="text-align:left;">Return To</label>
                        <div class="col-md-12">
                            <select class="form-control" id="return_to" name="return_to">
                                <option value="index" {{ $selectedReturnTo === 'index' ? 'selected' : '' }}>Passwords Dashboard</option>
                                <option value="entry" {{ $selectedReturnTo === 'entry' ? 'selected' : '' }}>This Password Entry</option>
                            </select>
                            {!! $errors->first('return_to', '<span class="alert-msg"><i class="fas fa-times"></i> :message</span>') !!}
                        </div>
                    </div>
                </div>
                <div class="box-footer text-right">
                    <a class="btn btn-link" href="{{ $cancelUrl }}">Cancel</a>
                    <button type="submit" class="btn btn-primary"><x-icon type="checkmark" /> Save</button>
                </div>
            </div>
        </form>
    </div>
</div>
@stop
