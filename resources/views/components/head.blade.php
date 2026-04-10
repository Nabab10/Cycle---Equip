<head>
    <base href="">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>
    <meta name="description"
        content="Plateforme de gestion du cycle de vie des appareils et équipements utilisés en interne. Suivi des actifs, maintenance, renouvellement et inventaire de votre parc informatique et matériel." />
    <meta name="keywords"
        content="cycle de vie, gestion appareils, inventaire, actifs, équipements internes, maintenance, renouvellement, parc informatique, gestion matériel" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta charset="utf-8" />
    <meta property="og:locale" content="fr_FR" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Gestion du cycle de vie des appareils - Plateforme interne" />
    <meta property="og:url" content="{{ url('/') }}" />
    <meta property="og:site_name" content="Gestion du cycle de vie des appareils" />
    <link rel="shortcut icon" href="{{ asset('assets/fav.png') }}" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <link href="{{ asset('assets/plugins/custom/fullcalendar/fullcalendar.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

    <style>
        .toast-custom {
            position: fixed;
            top: 20px;
            right: 20px;
            min-width: 300px;
            max-width: 400px;
            padding: 15px 20px;
            border-radius: 10px;
            color: #fff;
            font-weight: 500;
            z-index: 9999;
            overflow: hidden;
            animation: slideIn 0.5s ease;
        }

        .toast-custom.success {
            background: #28a745;
        }

        .toast-custom.error {
            background: #dc3545;
        }

        .toast-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .toast-content .icon {
            margin-right: 10px;
        }

        .toast-content .message {
            flex: 1;
        }

        .toast-content .close {
            cursor: pointer;
            font-size: 20px;
            margin-left: 10px;
        }

        .progress {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 4px;
            width: 100%;
            background: rgba(255, 255, 255, 0.5);
            animation: progressBar 3s linear forwards;
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes progressBar {
            from {
                width: 100%;
            }

            to {
                width: 0%;
            }
        }
    </style>
</head>