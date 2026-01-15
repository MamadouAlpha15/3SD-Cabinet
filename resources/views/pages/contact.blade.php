@extends('layouts.app')

@section('title', 'Contact | Cabinet 3SD')

@section('content')

{{-- EN-TÊTE --}}
<div class="bg-primary text-white py-5">
    <div class="container text-center">
        <h1 class="fw-bold">Contactez-nous</h1>
        <p class="mt-2">
            Nous sommes disponibles pour discuter de votre projet
        </p>
    </div>
</div>

{{-- CONTACT --}}
<div class="container py-5">

    <div class="row g-5">

        {{-- INFOS CONTACT --}}
        <div class="col-md-5">

            <h3 class="fw-bold mb-3">Nos coordonnées</h3>

            <p>
                Cabinet 3SD – Bureau d’Études et de Conseil en Développement
            </p>

            <ul class="list-unstyled">
                <li class="mb-2">
                    📍 <strong>Adresse :</strong> Conakry, Guinée
                </li>
                <li class="mb-2">
                    📞 <strong>Téléphone :</strong> +224 224 622 65 90 62

                </li>
                <li class="mb-2">
                    ✉️ <strong>Email :</strong> socialsurveyanddev.specialist@gmail.com 

                </li>
            </ul>

            <p class="mt-4">
                N’hésitez pas à nous contacter pour toute information,
                demande de partenariat ou proposition de mission.
            </p>

        </div>

      

        </div>

    </div>

</div>

@endsection
