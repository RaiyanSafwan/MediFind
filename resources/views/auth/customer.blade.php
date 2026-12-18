@extends('layouts.app')
@section('content')
<div class="card p-4 mx-auto" style="max-width:550px"><h1>Create customer account</h1>
<form method="POST" action="{{ route('customer.store') }}">@include('auth.fields') <button class="btn btn-primary">Create account</button></form></div>
@endsection
