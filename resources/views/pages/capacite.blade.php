@extends('layouts.app')

@section('title', 'Capacité en matériel et moyens logistiques | Cabinet 3SD')

@section('content')

{{-- HERO SIMPLE --}}
<div class="bg-primary text-white py-5">
    <div class="container text-center">
        <h1 class="fw-bold">
            Capacité en matériel et moyens logistiques
        </h1>
        <p class="mt-3">
            Le Cabinet 3SD dispose de ressources matérielles et logistiques
            adéquates pour assurer efficacement la mise en œuvre de ses activités.
        </p>
    </div>
</div>

{{-- CONTENU --}}
<div class="container py-5">

    <div class="row g-4">

        {{-- MATÉRIEL TECHNIQUE --}}
        <div class="col-md-6">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h4 class="fw-bold mb-3">
                        Matériel technique
                    </h4>

                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">Appareil photo numérique : 1</li>
                        <li class="list-group-item">Vidéo-projecteur : 1</li>
                        <li class="list-group-item">Ordinateurs portables : 3</li>
                        <li class="list-group-item">Imprimante Epson 3250 L : 2</li>
                        <li class="list-group-item">Équipement internet Wifi : 1</li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- INFRASTRUCTURES & LOGISTIQUE --}}
        <div class="col-md-6">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h4 class="fw-bold mb-3">
                        Infrastructures et logistique
                    </h4>

                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">Bureau équipé : 1</li>
                        <li class="list-group-item">Salle de formation de 20 places équipée : 1</li>
                        <li class="list-group-item">Tableau à chevalets mobile : 1</li>
                        <li class="list-group-item">Système de batterie électrique pour bureau : 1</li>
                        <li class="list-group-item">Véhicule 4×4 : 1</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection
