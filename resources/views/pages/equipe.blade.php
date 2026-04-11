@extends('layouts.app')

@section('title', 'Notre équipe | Cabinet 3SD')

@section('content')

{{-- ================================================== --}}
{{-- EN-TÊTE DE PAGE --}}
{{-- ================================================== --}}
<section class="bg-primary text-white py-5">
    <div class="container text-center">
        <h1 class="fw-bold">Notre équipe</h1>
        <p class="mt-2">
            Des experts engagés au service du développement durable
        </p>
    </div>
</section>

{{-- ================================================== --}}
{{-- SECTION ÉQUIPE --}}
{{-- ================================================== --}}
<section class="container py-5">
    <div class="row g-4">

        {{-- ================= MEMBRE 1 ================= --}}
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm text-center">
                <img
                    src="{{ asset('images/team-1.jpg') }}"
                    class="card-img-top"
                    alt="Jean Millimouno"
                    style="height: 250px; object-fit: cover;"
                >

                <div class="card-body">
                    <h5 class="fw-bold mb-1">Jean MILLIMOUNO</h5>
                    <p class="text-muted">Directeur général</p>

                    <p class="card-text">
                        Sociologue,<br>
                        Spécialiste en Suivi et Évaluation
                    </p>

                    <hr>

                    <p class="mb-1">
                        <strong>Téléphone :</strong><br>
                        +224 622 65 90 62
                    </p>

                    <p class="mb-0">
                        <strong>Email :</strong><br>
                        jmillimouno@yahoo.fr
                    </p>
                </div>
            </div>
        </div>

        {{-- ================= MEMBRE 2 ================= --}}
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm text-center">
                <img
                    src="{{ asset('images/team-2.jpg') }}"
                    class="card-img-top"
                    alt="Michel Mathieu Tolno"
                    style="height: 250px; object-fit: cover;"
                >

                <div class="card-body">
                    <h5 class="fw-bold mb-1">M. Michel Mathieu TOLNO</h5>
                    <p class="text-muted">
                        Assistant Technique<br>
                        Responsable de la recherche et des études
                    </p>

                    <p class="card-text">
                        Politologue,<br>
                        Spécialiste en Gouvernance
                    </p>

                    <hr>

                    <p class="mb-1">
                        <strong>Téléphone :</strong><br>
                        +224 624 29 69 75
                    </p>

                    <p class="mb-0">
                        <strong>Email :</strong><br>
                        michouplat93@gmail.com
                    </p>
                </div>
            </div>
        </div>

        {{-- ================= MEMBRE 3 ================= --}}
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm text-center">
                <img
                    src="{{ asset('images/team-3.jpeg') }}"
                    class="card-img-top"
                    alt="Alia Yankriss Bangoura"
                    style="height: 250px; object-fit: cover;"
                >

                <div class="card-body">
                    <h5 class="fw-bold mb-1">Rachel Sewa Yombouno </h5>
                    <p class="text-muted">
                        Chargé de la mobilisation des ressources<br>
                        et du partenariat
                    </p>

                    <p class="card-text">
                        Économiste  environmentist
                    </p>

                    <hr>

                    <p class="mb-1">
                        <strong>Téléphone :</strong><br>
                        +224:622841722
                    </p>

                    <p class="mb-0">
                        <strong>Email :</strong><br>
                        rachelyombouno@gmail.com
                    </p>
                </div>
            </div>
        </div>

    </div>
</section>

@endsection
