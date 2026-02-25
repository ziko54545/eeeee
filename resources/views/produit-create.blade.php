@extends('layout.master')

@section('title', 'Ajouter Produit')

@section('main')

<h3>Ajouter un Produit</h3>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<form action="/produits" method="POST">
    @csrf


    <div class="mb-3">
        <label>Titre</label>
        <input type="text" name="title" class="form-control" value="{{ old('title') }}">
        @error('title')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>


    <div class="mb-3">
        <label>Prix</label>
        <input type="number" name="price" class="form-control" value="{{ old('price') }}">
        @error('price')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

   
    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control">{{ old('description') }}</textarea>
        @error('description')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">
        Ajouter
    </button>
</form>

@endsection
