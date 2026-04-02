<head>
    <base href="">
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
    <link href="assets/plugins/custom/fullcalendar/fullcalendar.bundle.css" rel="stylesheet" type="text/css" />
    <link href="assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/style.bundle.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
<script src="{{ asset('assets/js/scripts.bundle.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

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
    background: rgba(255,255,255,0.5);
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
<body>
    {{-- SUCCESS MESSAGE --}}

@if (session('success'))
    <div class="toast-custom success">
        <div class="toast-content">
            <span class="icon">
                <i class="bi bi-check-circle-fill"></i>
            </span>
            <span class="message">{{ session('success') }}</span>
            <span class="close" onclick="this.parentElement.parentElement.remove()">×</span>
        </div>
        <div class="progress"></div>
    </div>
@endif

@if ($errors->any())
    <div class="toast-custom error">
        <div class="toast-content">
            <span class="icon">
                <i class="bi bi-exclamation-triangle-fill"></i>
            </span>
            <span class="message">{{ $errors->first() }}</span>
            <span class="close" onclick="this.parentElement.parentElement.remove()">×</span>
        </div>
        <div class="progress"></div>
    </div>
@endif

<script>
setTimeout(() => {
    document.querySelectorAll('.toast-custom').forEach(toast => {
        toast.style.transition = "opacity 0.5s ease";
        toast.style.opacity = "0";
        setTimeout(() => toast.remove(), 500);
    });
}, 3000);
</script>
    
</body>