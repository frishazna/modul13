@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h4>{{ $pageTitle }}</h4>
        <hr>

        <div class="row">
            <div class="col-md-12 mb-3">
                <label class="form-label">Name</label>
                <h5>{{ $user->name }}</h5>
            </div>

            <div class="col-md-12 mb-3">
                <label class="form-label">Email</label>
                <h5>{{ $user->email }}</h5>
            </div>
        </div>
    </div>
@endsection
