@extends('layouts.app')

@section('title', 'Nos services | Cabinet 3SD')

@section('content')
@vite(['resources/css/services.css'])

{{-- EN-TÊTE --}}
<div class="bg-primary text-white py-5">
    <div class="container text-center">
        <h1 class="fw-bold">Nos services</h1>
        <p class="mt-2">
            Des solutions adaptées aux besoins des acteurs du développement
        </p>
    </div>
</div>

{{-- SERVICES --}}
<div class="container py-5">

    <div class="row g-4">

        {{-- SERVICE 1 --}}
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
               <img 
                 src="{{ asset('images/service-1.jpg') }}" 
               class="card-img-top img-fluid service-img"
                alt="processus de développement"
                  loading="lazy"
                   onload="this.classList.add('loaded')"
               >

                <div class="card-body">
                    <h5 class="card-title fw-bold">
                        Accompagnement 
                        du processus de 
                        développement du
                         monde rural et du
                          développement local
                    </h5>
                    <p class="card-text">
                        Appui à la conception des politiques et stratégies de développement rural   
                       Appui au développement Institutionnel et organisationnel des structures de la société civile et autres organismes de développement  
                       Appui à la gestion des terroirs villageois et au développement local   
                       Appui au développement agricole et à l’aménagement du territoire   
                      Appui à la gestion des ressources naturelles/ l’environnement   
                      Formation des acteurs ruraux de développement-  Organisation d’ateliers et séminaires  
                      Evaluation de Projets et Programmes de développement rural/local  
                     Pérennisation des activités de développement des projets et programmes     

                    </p>
                </div>
            </div>
        </div>

        {{-- SERVICE 2 --}}
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
               <img 
                 src="{{ asset('images/service-2.jpg') }}" 
               class="card-img-top img-fluid service-img"
                alt="processus de développement"
                  loading="lazy"
                   onload="this.classList.add('loaded')"
               >
                <div class="card-body">
                    <h5 class="card-title fw-bold">
                        Suivi et évaluation de projets
                    </h5>
                    <p class="card-text">
                        Conduite d’études de faisabilité des projets et programmes de développement
                       Conduite d’études d’impact des projets et programmes de développement 
                       Appui au Développement Institutionnel/Développement Organisationnel
                      Suivi – étude de projets et programmes de développement    
                    Organisation et animation de séminaires et ateliers

                    </p>
                </div>
            </div>
        </div>

        {{-- SERVICE 3 --}}
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
               <img 
                 src="{{ asset('images/service-3.jpg') }}" 
               class="card-img-top img-fluid service-img"
                alt="processus de développement"
                  loading="lazy"
                   onload="this.classList.add('loaded')"
               >
                <div class="card-body">
                    <h5 class="card-title fw-bold">
                        Renforcement des capacités
                    </h5>
                    <p class="card-text">
                        Formations techniques   
                        Insertion professionnelle des jeunes toutes catégories    
                       Elaboration de plans de développement et de renforcement des capacités   
                        Amélioration du taux de réussite des projets de développement   
                        Pérennisation et appropriation des projets de développement par les bénéficiaires    
                       Organisation de séminaires et ateliers au profit des acteurs du développement   Gestion des projets / programmes
                    </p>
                </div>
            </div>
        </div>

        {{-- SERVICE 4 --}}
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                  <img 
                 src="{{ asset('images/service-4.jpg') }}" 
               class="card-img-top img-fluid service-img"
                alt="processus de développement"
                  loading="lazy"
                   onload="this.classList.add('loaded')"
               >
                <div class="card-body">
                    <h5 class="card-title fw-bold">
                        Développement économique
                    </h5>
                    <p class="card-text">
                        Politiques et stratégies de développement /Décentralisation    
                         Développement des collectivités territoriales    
                        Gestion du patrimoine foncier local    
                        Financement /Investissement collectivités territoriales   
                        Gestion et mise en œuvre des Projets et Programmes de développement des collectivités territoriales (local /communal/ régional)    
                        Evaluation de Projets et Programmes des collectivités territoriales    Formation des acteurs communaux    
                        Organisation d’ateliers et séminaires. 

                    </p>
                </div>
            </div>
        </div>

        {{-- SERVICE 5 --}}
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                 <img 
                 src="{{ asset('images/service-5.jpg') }}" 
               class="card-img-top img-fluid service-img"
                alt="processus de développement"
                  loading="lazy"
                   onload="this.classList.add('loaded')"
               >
                <div class="card-body">
                    <h5 class="card-title fw-bold">
                        Séminaires et formations 
                    </h5>
                    <p class="card-text">
                       Formation en MARP, et autres méthodes de recherches participatives  
                        Formations en développement des potentialités personnelles    
                        Formations de filières dans les métiers d’entrepreneurs (entrepreneuriat et coaching des entreprises, Consulting et coaching des consultants, Développement personnel et coaching des individus et des organisations)    
                        Accompagnement et appui/assistance en développement des visions et des potentialités personnelles. 

                    </p>
                </div>
            </div>
        </div>

        {{-- SERVICE 6 --}}
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                  <img 
                 src="{{ asset('images/service-6.jpg') }}" 
               class="card-img-top img-fluid service-img"
                alt="processus de développement"
                  loading="lazy"
                   onload="this.classList.add('loaded')"
               >
                <div class="card-body">
                    <h5 class="card-title fw-bold">
                        Gestion de projets
                    </h5>
                    <p class="card-text">
                        Assistance technique dans la gestion,
                        coordination et mise en œuvre
                        des projets de développement.
                    </p>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection
