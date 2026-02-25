@extends('layout.master')

@section('title', 'Ajouter Étudiant')

@section('main')

<h3>Ajouter un Étudiant</h3>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<form action="/etudiants" method="POST">
    @csrf


    <div class="mb-3">
        <label>Nom</label>
        <input type="text" name="nom" class="form-control" value="{{ old('nom') }}">
        @error('nom') <small class="text-danger">{{ $message }}</small> @enderror
    </div>


    <div class="mb-3">
        <label>Prénom</label>
        <input type="text" name="prenom" class="form-control" value="{{ old('prenom') }}">
        @error('prenom') <small class="text-danger">{{ $message }}</small> @enderror
    </div>


    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}">
        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
    </div>


    <div class="mb-3">
        <label>Mot de passe</label>
        <input type="password" name="password" class="form-control">
        @error('password') <small class="text-danger">{{ $message }}</small> @enderror
    </div>


    <div class="mb-3">
        <label>Type Bac</label><br>
        <input type="radio" name="type_bac" value="marocain"> Marocain
        <input type="radio" name="type_bac" value="international"> International
        @error('type_bac') <br><small class="text-danger">{{ $message }}</small> @enderror
    </div>

  
    <div class="mb-3">
        <label>Filière</label>
        <select name="filiere" class="form-control">
            <option value="">Choisir...</option>
            <option value="SMI">SMI</option>
            <option value="SMA">SMA</option>
            <option value="SEG">SEG</option>
            <option value="PC">PC</option>
        </select>
        @error('filiere') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <button type="submit" class="btn btn-primary">
        Ajouter
    </button>
</form>

@endsection
