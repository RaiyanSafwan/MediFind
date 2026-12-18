@extends('layouts.app')
@section('content')
<h1>Edit medicine listing</h1><form method="POST" class="card p-4" action="{{ route('inventory.change',$item->id) }}">@csrf @method('PUT')
<input type="hidden" name="revision" value="{{ old('revision',$item->revision) }}">@include('inventory.fields')
<div><button class="btn btn-primary mt-3">Save changes</button></div></form>
@endsection
