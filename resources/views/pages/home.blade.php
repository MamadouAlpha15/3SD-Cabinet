@extends('layouts.app')

@section('title', 'Accueil | Cabinet 3SD')

@section('content')
@vite('resources/css/home.css')

{{-- ===================== HERO ===================== --}}
<div class="bg-dark text-white position-relative">
    <div class="container py-5">
        <div class="row align-items-center">

            {{-- TEXTE --}}
            <div class="col-md-6">
                <h1 class="fw-bold">Bureau d’Études et de Conseil en Développement</h1>
                <p class="mt-3">
                    Le cabinet 3SD accompagne les ONG, institutions et partenaires
                    dans la conception, la mise en œuvre et l’évaluation
                    des projets de développement durable.
                </p>
                <div class="d-flex justify-content-center justify-content-md-start mt-3 mb-4 mb-md-0">
                    <a href="/services" class="btn btn-primary btn-lg px-4">Découvrir nos services</a>
                </div>
            </div>

            {{-- IMAGE --}}
            <div class="col-md-6 text-center">
                <img 
                    src="{{ asset('images/hero.jpg') }}" 
                    class="img-fluid rounded shadow"
                    alt="Cabinet 3SD"
                    style="max-height: 300px;"
                >
            </div>

        </div>
    </div>
</div>

{{-- ===================== VALEURS ===================== --}}
<div class="container py-5">
    <h2 class="text-center fw-bold mb-4">Notre valeur ajoutée</h2>
    <div class="row g-4">
     
          {{-- Expertise --}}
    <div class="col-md-4">
        <div class="card h-100 shadow-sm text-center hover-effect p-3 d-flex border-left-primary">
            <div class="card-body">
                 <i class="bi bi-award-fill text-primary mb-3" style="font-size: 2rem;"></i>
                <h5 class="card-title">Expertise</h5>
                <p class="card-text">Une équipe qualifiée avec une solide expérience terrain.</p>
            </div>
        </div>
    </div>

    {{-- Méthodologie --}}
    <div class="col-md-4">
        <div class="card h-100 shadow-sm text-center hover-effect p-3 d-flex border-left-success">
            <div class="card-body">
                <i class="bi bi-gear-fill text-success mb-3" style="font-size: 2rem;"></i>
                <h5 class="card-title">Méthodologie</h5>
                <p class="card-text">Une approche participative et adaptée aux réalités locales.</p>
            </div>
        </div>
    </div>

    {{-- Impact --}}
    <div class="col-md-4">
        <div class="card h-100 shadow-sm text-center hover-effect p-3 d-flex border-left-warning">
            <div class="card-body">
                <i class="bi bi-bar-chart-fill text-warning mb-3" style="font-size: 2rem;"></i>
                <h5 class="card-title">Impact</h5>
                <p class="card-text">Des résultats concrets et mesurables.</p>
            </div>
        </div>
    </div>
    </div>
</div>

{{-- MINI À PROPOS AVEC IMAGE DE FOND --}}
<div class="py-5 text-white" 
     style="background: url('{{ asset('images/about-team.jpg') }}') center/cover no-repeat; position: relative;">
     
    {{-- Overlay sombre pour faire ressortir le texte --}}
    <div style="position: absolute; top:0; left:0; width:100%; height:100%; background-color: rgba(0,0,0,0.6);"></div>

    <div class="container position-relative">
        <div class="row align-items-center">

            <div class="col-md-8">
                <h2 class="fw-bold mb-3">Qui sommes-nous ?</h2>
                <p>
                    Le cabinet 3SD est un bureau d’études et de conseil spécialisé
                    dans l’accompagnement des ONG, institutions publiques et
                    partenaires techniques dans la conception, la mise en œuvre
                    et l’évaluation de projets de développement durable.
                </p>
                <a href="{{ url('/apropos') }}" class="btn btn-outline-light mt-2">En savoir plus</a>
            </div>

        </div>
    </div>
</div>

{{-- ===================== NOS SERVICES ===================== --}}
<div class="container py-5">

    {{-- Icône centrale pour le titre --}}
    <div class="text-center mb-3">
        <i class="fa-solid fa-briefcase fa-3x text-primary"></i>
    </div>

    <h2 class="text-center fw-bold mb-4">Nos services</h2>

    <div class="row g-4">

        {{-- Service 1 --}}
        <div class="col-md-4">
            <div class="card h-100 shadow-sm hover-effect border-left-primary p-3">
                <div class="d-flex align-items-center mb-2">
                   <i class="bi bi-bar-chart-line-fill text-primary mb-3" style="font-size: 2rem;"></i>
                    <h5 class="card-title fw-bold mb-0">Études et diagnostics</h5>
                </div>
                <p class="card-text">
                    Analyses socio-économiques, diagnostics institutionnels et études stratégiques.
                </p>
            </div>
        </div>

        {{-- Service 2 --}}
        <div class="col-md-4">
            <div class="card h-100 shadow-sm hover-effect border-left-success p-3">
                <div class="d-flex align-items-center mb-2">
                    <i class="bi bi-clipboard-check-fill text-success mb-3" style="font-size: 2rem;"></i>
                    <h5 class="card-title fw-bold mb-0">Suivi & évaluation</h5>
                </div>
                <p class="card-text">
                    Mise en place de systèmes de suivi-évaluation et évaluations de projets.
                </p>
            </div>
        </div>

        {{-- Service 3 --}}
        <div class="col-md-4">
            <div class="card h-100 shadow-sm hover-effect border-left-warning p-3">
                <div class="d-flex align-items-center mb-2">
                   <i class="bi bi-person-lines-fill text-warning mb-3" style="font-size: 2rem;"></i>
                    <h5 class="card-title fw-bold mb-0">Renforcement des capacités</h5>
                </div>
                <p class="card-text">
                    Formations et accompagnement des acteurs du développement.
                </p>
            </div>
        </div>

    </div>
</div>


    <div class="text-center mt-4">
        <a href="{{ url('/services') }}" class="btn btn-primary">Voir tous nos services</a>
    </div>
</div>

{{-- ===================== PROJETS RECENTS ===================== --}}
<div class="bg-light py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">Nos projets récents</h2>
        <div class="row g-4">

            {{-- Projet 1 --}}
            <div class="col-md-4">
                <div class="card h-100 shadow-sm hover-effect">
                    <img src="{{ asset('images/project-1.jpg') }}" class="img-fluid rounded-top" alt="Développement local">
                    <div class="card-body">
                        <h5 class="fw-bold mb-1">Développement local</h5>
                        <span class="badge bg-primary mb-3">Guinée – 2025</span>
                        <p>
                            Juillet 2025 à Septembre 2025: évaluation à mi-parcours du projet « Appui à la production durable et à la valorisation des produits locaux » en Guinée
                        </p>
                        <hr>
                        <p class="fw-bold mb-1">Commanditaire :</p>
                        <p class="mb-0">
                            OGDC, Gbamon LOUA Directeur Exécutif <br>
                            e-mail: gbamonloua82@gmail.com <br>
                            Mobile: 622 08 64 67
                        </p>
                    </div>
                </div>
            </div>

            {{-- Projet 2 --}}
            <div class="col-md-4">
                <div class="card h-100 shadow-sm hover-effect">
                    <img src="{{ asset('images/project-2.jpg') }}" class="img-fluid-gm rounded-top" alt="Enquête de terrain">
                    <div class="card-body">
                        <h5 class="fw-bold mb-1">Enquête de terrain</h5>
                        <span class="badge bg-primary mb-3">Guinée – 2025</span>
                        <p>
                            Janvier – Février 2025: Enquête sur le niveau d'accessibilité des personnes handicapées, notamment les femmes, aux services de santé sexuelle et reproductive ainsi que leur prévalence des maladies sexuellement transmissibles, notamment le VIH/SIDA, dans les villes de Conakry et Kindia
                        </p>
                        <hr>
                        <p class="fw-bold mb-1">
                            Commanditaire :
                        </p>
                        <p class="fw-bold mb-1">Organisation de Secours aux Personnes handicapés (OSH)</p>
                        <p class="mb-0">
                            Guinée Bangaly Camara, Directeur Exécutif <br>
                            camarabangaly914@gmail.com <br>
                            Tél: 620 14 77 56
                        </p>
                    </div>
                </div>
            </div>

            {{-- Projet 3 --}}
            <div class="col-md-4">
                <div class="card h-100 shadow-sm hover-effect">
                    <img src="{{ asset('images/project-3.jpg') }}" class="img-fluid-3 rounded-top" alt="Etude de base">
                    <div class="card-body">
                        <h5 class="fw-bold mb-1">Etude de base</h5>
                        <span class="badge bg-primary mb-3">Guinée – 2025</span>
                        <p>
                            Mars – Mai 2025: Etude de base sur l’accès des personnes handicapées aux services de santé sexuelle et reproductive (SSR), à l’information, à la formation, à la participation politique et à l’exposition aux violences basées sur le genre (VBG) en Guinée
                        </p>
                        <hr>
                        <p class="fw-bold mb-1">
                            Commanditaire :
                        </p>
                        <p class="fw-bold mb-1">Kani TRAORE, Coordinatrice</p>
                        <p class="mb-0">
                            femmeshandicapeesguinee@gmail.com <br>
                            Tél: 626 54 60 57
                        </p>
                    </div>
                </div>
            </div>

        </div>

        <div class="text-center mt-4">
            <a href="{{ url('/projets') }}" class="btn btn-outline-primary">Voir tous les projets</a>
        </div>
    </div>
</div>

@endsection
