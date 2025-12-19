@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-body">
        <h3>Dashboard</h3>
        <p>Halo <b>{{ Auth::user()->name }}</b>, kamu sudah login.</p>
    </div>
</div>
@endsection
