@extends('layouts.app')

@section('title', 'À propos | Cabinet 3SD')

@section('content')

@vite('resources/css/apropos.css')

{{-- TITRE --}}
<div class="bg-primary text-white py-5">
    <div class="container text-center">
        <h1 class="fw-bold">À propos du cabinet 3SD</h1>
        <p class="mt-2">
            Présentation, mission et organisation du bureau d’études
        </p>
    </div>
</div>

{{-- PRÉSENTATION GÉNÉRALE --}}
<div class="container py-5">

    <div class="row align-items-center">

        {{-- TEXTE --}}
        <div class="col-md-7">
            <h2 class="fw-bold mb-3">Présentation générale</h2>

            <p>
                Le Bureau d’Études et de Conseil en Développement 3SD
                est une structure spécialisée dans l’accompagnement
                des institutions publiques, ONG et partenaires techniques
                dans la conception, la mise en œuvre et l’évaluation
                des projets de développement.
            </p>

            <p>
                Le cabinet intervient dans plusieurs domaines liés
                au développement local, à la gouvernance, au renforcement
                des capacités et au suivi-évaluation.
            </p>
        </div>
        <hr class="t">

        {{--organisation -- }}

        {{-- TEXTE --}}
        <div class="col-md-7">
            <h2 class="fw-bold mb-3">Organisation du bureau 3SD</h2>

            <p>
               Le bureau 3SD comprend une Direction Générale et 
               des départements de coordination auxquels sont
                rattachés les agents en fonction des attributions. 
                 Ainsi, il y a :  

            </p>

            <p>
               La Direction Générale qui coordonne les activités
                du bureau

            </p>
            <p>
              Le département planification et statistiques qui planifie 
              et gère les enquêtes et recherches  

            </p>
            <p>
              Le département partenariat et recherche de financements
               qui est chargé de la levée des fonds, de la recherche et du maintien des
                partenariats  

            </p>

            <p>
               Le département formation et renforcement des capacités 
               qui coordonne les activités de formation et de
                renforcement des capacités du personnel et des 
                partenaires  

            </p>

            <p>
             Le département Finances, Administration et Logistique
              qui est chargé de la gestion financière, administrative et
               logistique des activités du bureau.  

            </p>
        </div>

        {{-- IMAGE --}}
        <div class="col-md-5 text-center">
            <img 
                src="{{ asset('images/apropos.jpg') }}" 
                class="img-fluid rounded shadow"
                alt="Présentation du cabinet"
                style="max-height: 300px;"
            >
        </div>

    </div>

</div>

{{-- HISTORIQUE --}}
<div class="bg-light py-5">
    <div class="container">

        <h2 class="fw-bold mb-4 text-center">Historique</h2>

        <p class="historique-text">
            Le bureau d’études 3SD a été créé en 2010 pour répondre aux nombreux
            défis de développement auxquels sont confrontés les organismes
            nationaux et internationaux présents sur l’ensemble du territoire.
        </p>

        <p>
            En 2012, le bureau a été immatriculé au registre des activités
            économiques du pays en tant qu’entreprise privée.
        </p>

    </div>
</div>

{{-- MISSION & VISION --}}
<div class="container py-5">

    <div class="row g-4">

        <div class="col-md-6">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h3 class="card-title fw-bold">Notre mission</h3>
                    <p class="card-text mt-3">
                        Contribuer au développement socioéconomique
                         de la Guinée à travers l'amélioration des
                         conditions de vie des populations par le moyen
                         de la recherche – action.

                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h3 class="card-title fw-bold">Notre vision</h3>
                    <p class="card-text mt-3">
                        Contribuer à un développement inclusif
                        et durable à travers des interventions
                        de qualité et à fort impact social.
                    </p>
                </div>
            </div>
        </div>

    </div>

</div>

{{-- CAPACITÉS INSTITUTIONNELLES --}}
<div class="container py-5">

    <h2 class="fw-bold mb-4 text-center">
        Capacités institutionnelles
    </h2>

   <div class="row g-4 justify-content-center">

    {{-- CAPACITÉ HUMAINE --}}
    <div class="col-md-5">
        <div class="card h-100 shadow-sm text-center">
            <div class="card-body d-flex flex-column">
                <h4 class="fw-bold mb-3">
                    Capacité humaine
                </h4>

                <p class="flex-grow-1">
                    Le cabinet 3SD dispose d’une équipe pluridisciplinaire
                    expérimentée, composée de consultants et d’agents
                    spécialisés dans les domaines du développement,
                    de la planification, du suivi-évaluation et de la formation.
                </p>

                <div class="mt-3">
                    <a href="{{ url('/equipe') }}" class="btn btn-sm btn-outline-primary">
                        Voir l’équipe
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- CAPACITÉ MATÉRIELLE --}}
    <div class="col-md-5">
        <div class="card h-100 shadow-sm text-center">
            <div class="card-body d-flex flex-column">
                <h4 class="fw-bold mb-3">
                    Capacité matérielle
                </h4>

                <p class="flex-grow-1">
                    Le cabinet dispose d’équipements techniques modernes
                    permettant la réalisation des études, enquêtes,
                    formations et activités de terrain dans de bonnes
                    conditions de qualité.
                </p>

                <div class="mt-3">
                    <a href="{{ url('/capacite') }}" class="btn btn-sm btn-outline-primary">
                        Voir le matériel
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>


</div>


{{-- FICHE ADMINISTRATIVE --}}
<div class="bg-light py-5">
    <div class="container">

        <h2 class="fw-bold mb-4 text-center">Fiche administrative</h2>

        <div class="row justify-content-center">
            <div class="col-md-8">

                <table class="table table-bordered">
                    <tr>
                        <th>Raison sociale</th>
                        <td>Social Survey and Development Specialist</td>
                    </tr>
                    <tr>
                        <th>Statut juridique</th>
                        <td>Entreprise Privée</td>
                    </tr>
                    <tr>
                        <th>Adresse</th>
                        <td>Secteur Waria,Lambayi,Conakry,Réplublique de Guinée</td>
                    </tr>
                    <tr>
                        <th>Téléphone</th>
                        <td>+224 622 65 90 62</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>socialsurveyanddev.specialist@gmail.com</td>
                    </tr>
                    <tr>
                    <th>Lieu d'enregistrement</th>
                    <td> Conakry</td>
                    </tr>

                    <tr>
                        <th>Nom du Directeur Général</th>
                        <td>Jean MILLIMOUNO</td>
                    </tr>
                    <tr>
                        <th>Activités principales de l'entreprise</th>
                        <td>Conception,Suivi-Evaluation de projets,Formation,Appui Conseil.</td>
                    </tr>
                </table>

            </div>
        </div>

    </div>
</div>

@endsection
