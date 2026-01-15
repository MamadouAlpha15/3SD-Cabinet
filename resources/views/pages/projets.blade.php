@extends('layouts.app')

@section('title', 'Nos projets | Cabinet 3SD')

@section('content')

{{-- EN-TÊTE --}}
<div class="bg-primary text-white py-5">
    <div class="container text-center">
        <h1 class="fw-bold">Nos projets & réalisations</h1>
        <p class="mt-2">
            Quelques missions menées avec succès par le cabinet 3SD
        </p>
    </div>
</div>

{{-- PROJETS --}}
<div class="container py-5">

    <div class="row g-4">

        {{-- PROJET 1 --}}
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                <img 
                    src="{{ asset('images/project-1.jpg') }}" 
                    class="card-img-top"
                    style="height: 220px; object-fit: cover;"
                   
                >
                <div class="card-body">
                   <h5 class="fw-bold mb-1">
                            Développement local
                        </h5>

                        <span class="badge bg-secondary mb-3">
                            Guinée – 2025
                        </span>

                        <p class="mt-3">
                            Juillet 2025 à Septembre 2025: évaluation à mi –
                            parcours du projet « Appui à la production durable et à
                            la valorisation des produits locaux » en Guinée
                        </p>

                        <hr>

                        <p class="fw-bold mb-1">
                            Commanditaire :
                        </p>
                        <p class="mb-0">
                            OGDC, Gbamon LOUA Directeur Exécutif <br>
                            e-mail: gbamonloua82@gmail.com <br>
                            Mobile: 622 08 64 67
                        </p>

                </div>
            </div>
        </div>

        {{-- PROJET 2 --}}
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                <img 
                    src="{{ asset('images/project-2.jpg') }}" 
                    class="card-img-top"
                    style="height: 220px; object-fit: cover;"
                   
                >
                <div class="card-body">
                    <h5 class="fw-bold mb-1">
                            Enquête de terrain
                        </h5>

                        <span class="badge bg-secondary mb-3">
                            Guinée – 2025
                        </span>

                        <p class="mt-3">
                            Janvier – Février 2025: Enquête sur le niveau
                            d'accessibilité des personnes handicapées, notamment
                            les femmes, aux services de santé sexuelle et
                            reproductive ainsi que leur prévalence des maladies
                            sexuellement transmissibles, notamment le VIH/SIDA,
                            dans les villes de Conakry et Kindia
                        </p>

                        <hr>

                        <p class="fw-bold mb-1">
                            Organisation de Secours aux Personnes handicapés (OSH)
                        </p>
                        <p class="mb-0">
                            Guinée Bangaly Camara, Directeur Exécutif <br>
                            camarabangaly914@gmail.com <br>
                            Tél: 620 14 77 56
                        </p>
                </div>
            </div>
        </div>

        {{-- PROJET 3 --}}
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                <img 
                    src="{{ asset('images/project-3.jpg') }}" 
                    class="card-img-top"
                    style="height: 220px; object-fit: cover;"
                    
                >
                <div class="card-body">
                    <h5 class="fw-bold mb-1">
                            Etude de base
                        </h5>

                        <span class="badge bg-secondary mb-3">
                            Guinée – 2025
                        </span>

                        <p class="mt-3">
                            Mars – Mai 2025: Etude de base sur l’accès des
                            personnes handicapées aux services de santé sexuelle
                            et reproductive (SSR), à l’information, à la formation,
                            à la participation politique et à l’exposition aux
                            violences basées sur le genre (VBG) en Guinée
                        </p>

                        <hr>

                        <p class="fw-bold mb-1">
                            Kani TRAORE, Coordinatrice
                        </p>
                        <p class="mb-0">
                            femmeshandicapeesguinee@gmail.com <br>
                            Tél: 626 54 60 57
                        </p>

                </div>
            </div>
        </div>

         {{-- PROJET 4 --}}
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                <img 
                    src="{{ asset('images/project-4.jpg') }}" 
                    class="card-img-top"
                    style="height: 220px; object-fit: cover;"
                   
                >
                <div class="card-body">
                    <h5 class="fw-bold mb-1">
                            Diagnostics
                        </h5>

                        <span class="badge bg-secondary mb-3">
                            Guinée – 2024
                        </span>

                        <p class="mt-3">
                           Juillet 2024 – Septembre 2024: Diagnostic 
                           organisationnel/, institutionnel, l’appui à
                            l’autonomisation financière et le positionnement
                             stratégique l’association de AGUIAS

                        </p>

                        <hr>

                        <p class="fw-bold mb-1">
                           Expertise France, Germaine Pascaline
                            TOLNO, Chargée de Projet Genre

                        </p>
                        <p class="mb-0">
                           germaine-pascaline.tolno@expertisefrance.fr
                         <br>
                            Tél: 622 27 96 61

                        </p>

                </div>
            </div>
        </div>

        {{-- PROJET 5 --}}
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                <img 
                    src="{{ asset('images/project-5.jpg') }}" 
                    class="card-img-top"
                    style="height: 220px; object-fit: cover;"
                   
                >
                <div class="card-body">
                    <h5 class="fw-bold mb-1">
                           Etude d'évaluation  projet 
                        </h5>

                        <span class="badge bg-secondary mb-3">
                            Guinée
                        </span>

                        <p class="mt-3">
                          Etude d'évaluation du projet ''Promotion de
                           l'entreprenariat féminin dans les filières agricole à
                            Kindia-Forécariah et Conakry "PEFFA-KFC"
                        </p>

                        <hr>

                        
                         <p class="fw-bold mb-1">
                           Commanditaire: Trias Younoussa Sylla, 
                        </p>

                        <p class="mb-0">
                            younoussa.sylla@trias.ngo <br>
                            Tél: +224 628 48 88 78
                        </p>

                </div>
            </div>
        </div>

       {{-- PROJET 6 --}}
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                <img 
                    src="{{ asset('images/project-6.jpg') }}" 
                    class="card-img-top"
                    style="height: 220px; object-fit: cover;"
                   
                >
                <div class="card-body">
                    <h5 class="fw-bold mb-1">
                           Etude de faisabilité
                        </h5>

                        <span class="badge bg-secondary mb-3">
                            Guinée
                        </span>

                        <p class="mt-3">
                         Étude de faisabilité pour le développement
                          d’un projet d’appui à la résilience des 
                      Familles vulnérables par l’autonomisation
                       des femmes et des jeunes pour le bien-être
                        des Enfants dans la 
                       région de Faranah

                        </p>

                        <hr>

                        
                         <p class="fw-bold mb-1">
                           Commanditaire:Amadou Sara Diallo, Program Development
                            Manager, SOS Village d'Enfants  
                        </p>

                        <p class="mb-0">
                           AmadouSara.DIALLO@sosguinea.org <br>
                            Tél: +224 669 39 60 02 / 622 79 79 89
                        </p>

                </div>
            </div>
        </div>


        {{-- PROJET 5 --}}
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                <img 
                    src="{{ asset('images/project-5.jpg') }}" 
                    class="card-img-top"
                    style="height: 220px; object-fit: cover;"
                   
                >
                <div class="card-body">
                    <h5 class="fw-bold mb-1">
                           Etude d'évaluation  projet 
                        </h5>

                        <span class="badge bg-secondary mb-3">
                            Guinée
                        </span>

                        <p class="mt-3">
                          Etude d'évaluation du projet ''Promotion de
                           l'entreprenariat féminin dans les filières agricole à
                            Kindia-Forécariah et Conakry "PEFFA-KFC"
                        </p>

                        <hr>

                        
                         <p class="fw-bold mb-1">
                           Commanditaire: Trias Younoussa Sylla, 
                        </p>

                        <p class="mb-0">
                            younoussa.sylla@trias.ngo <br>
                            Tél: +224 628 48 88 78
                        </p>

                </div>
            </div>
        </div>
    </div>

</div>

@endsection
