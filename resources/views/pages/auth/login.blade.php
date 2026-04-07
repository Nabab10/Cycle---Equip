<!DOCTYPE html>

<html lang="fr">
<!--begin::Head-->

<head>
	<base href="">
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<title>Connexion</title>
	<meta name="connexion"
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
	<link rel="shortcut icon" href="assets/fav.png" />
	<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
	<link href="assets/plugins/custom/fullcalendar/fullcalendar.bundle.css" rel="stylesheet" type="text/css" />
	<link href="assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
	<link href="assets/css/style.bundle.css" rel="stylesheet" type="text/css" />
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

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
<!--end::Head-->
<!--begin::Body-->

<body id="kt_body" class="bg-body">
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
	<!--begin::Main-->
	<div class="d-flex flex-column flex-root">
		<!--begin::Authentication - Sign-in -->
		<div class="d-flex flex-column flex-lg-row flex-column-fluid">
			<!--begin::Aside-->
			<div class="d-flex flex-column flex-lg-row-auto w-xl-600px positon-xl-relative"
				style="background-color: #F2C98A">
				<!--begin::Wrapper-->
				<div class="d-flex flex-column justify-content-center align-items-center position-xl-fixed top-0 bottom-0 w-xl-600px scroll-y">
					<!--begin::Content-->
					<div class="d-flex flex-row-fluid flex-column justify-content-center align-items-center text-center p-10">
						<!--begin::Logo-->
						<span class="py-9 mb-5">
							<img alt="Logo" src="{{ asset('assets/logo_dark.png') }}" class="h-60px" />
						</span>
						<!--end::Logo-->
						<!--begin::Title-->
						<h1 class="fw-bolder fs-2qx pb-5 pb-md-10" style="color: #986923;">Bienvenue sur</h1>
						<!--end::Title-->
						<!--begin::Description-->
						<p class="fw-bold fs-2" style="color: #986923;">La Plateforme de Gestion
							<br />du cycle de vie des appareils
						</p>
						<!--end::Description-->
					</div>
					<!--end::Content-->

				</div>
				<!--end::Wrapper-->
			</div>
			<!--end::Aside-->
			<!--begin::Body-->
			<div class="d-flex flex-column flex-lg-row-fluid py-10">
				<!--begin::Content-->
				<div class="d-flex flex-center flex-column flex-column-fluid">
					<!--begin::Wrapper-->
					<div class="w-lg-500px p-10 p-lg-15 mx-auto">
						<!--begin::Form-->
						<form id="login" class="form w-100" method="POST" action="{{ route('login.post') }}" novalidate>
							@csrf
							<!--begin::Heading-->
							<div class="text-center mb-10">
								<!--begin::Title-->
								<h1 class="text-dark mb-3">Connexion</h1>
								<!--end::Title-->
								<!--begin::Link-->

							</div>
							<!--begin::Heading-->
							<!--begin::Input group-->
							<div class="fv-row mb-10">
								<!--begin::Label-->
								<label class="form-label fs-6 fw-bolder text-dark">Email</label>
								<!--end::Label-->
								<!--begin::Input-->
								<input id="login_email" class="form-control form-control-lg form-control-solid" type="email"
									name="email" value="{{ old('email') }}" autocomplete="username" />
								<!--end::Input-->
							</div>
							<!--end::Input group-->
							<!--begin::Input group-->
							<div class="fv-row mb-10 position-relative">
								<div class="d-flex flex-stack mb-2">
									<label class="form-label fw-bolder text-dark fs-6 mb-0">Mot de passe</label>
								</div>

								<div class="position-relative">
									<input id="password" class="form-control form-control-lg form-control-solid pe-10"
										type="password" name="password" autocomplete="off" />

									<!-- Icône œil -->
									<span id="togglePassword"
										style="position:absolute; top:50%; right:15px; transform:translateY(-50%); cursor:pointer; font-size:18px;">
										<i class="bi bi-eye"></i>
									</span>
								</div>
							</div>
							<!--end::Input group-->
							<!--begin::Actions-->
							<div class="text-center">
								<!--begin::Submit button-->
								<button type="submit" id="login_submit" class="btn btn-lg btn-primary w-100 mb-5">
									<span class="indicator-label">Se connecter</span>
									<span class="indicator-progress" style="display:none;">
										Chargement...
										<span class="spinner-border spinner-border-sm align-middle ms-2"></span>
									</span>
								</button>
							</div>
						
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
	<script src="assets/plugins/global/plugins.bundle.js"></script>
	<script src="assets/js/scripts.bundle.js"></script>

	<script>
		(function ($) {
			'use strict';
			function showToast(type, message) {
				var cls = type === 'success' ? 'success' : 'error';
				var icon = type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill';
				var $toast = $('<div class="toast-custom ' + cls + '">' +
					'<div class="toast-content">' +
					'<span class="icon"><i class="bi ' + icon + '"></i></span>' +
					'<span class="message"></span>' +
					'<span class="close" aria-label="Fermer">×</span>' +
					'</div><div class="progress"></div></div>');
				$toast.find('.message').text(message);
				$toast.find('.close').on('click', function () {
					$toast.remove();
				});
				$('body').append($toast);
				setTimeout(function () {
					$toast.css({ transition: 'opacity 0.5s ease', opacity: 0 });
					setTimeout(function () {
						$toast.remove();
					}, 500);
				}, 4000);
			}

			function firstErrorMessage(data) {
				if (!data) {
					return 'Une erreur est survenue.';
				}
				if (data.errors) {
					var keys = Object.keys(data.errors);
					if (keys.length) {
						var arr = data.errors[keys[0]];
						return Array.isArray(arr) ? arr[0] : arr;
					}
				}
				return data.message || 'Une erreur est survenue.';
			}

			$(function () {
				$.ajaxSetup({
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
						'X-Requested-With': 'XMLHttpRequest',
						Accept: 'application/json'
					}
				});

				$('#togglePassword').on('click', function () {
					var $pwd = $('#password');
					var isPwd = $pwd.attr('type') === 'password';
					$pwd.attr('type', isPwd ? 'text' : 'password');
					$(this).html(isPwd ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>');
				});

				var $form = $('#login');
				var $submit = $('#login_submit');
				var dashboardUrl = @json(route('home'));

				$form.on('submit', function (e) {
					e.preventDefault();
					$submit.prop('disabled', true);
					$submit.find('.indicator-label').hide();
					$submit.find('.indicator-progress').css('display', 'inline-block');

					$.ajax({
						url: $form.attr('action'),
						method: 'POST',
						data: $form.serialize(),
						dataType: 'json'
					})
						.done(function (data) {
							showToast('success', data.message || 'Connexion réussie.');
							setTimeout(function () {
								window.location.href = data.redirect || dashboardUrl;
							}, 600);
						})
						.fail(function (xhr) {
							var msg = 'Une erreur est survenue.';
							if (xhr.status === 422 && xhr.responseJSON) {
								msg = firstErrorMessage(xhr.responseJSON);
							} else if (xhr.status === 419) {
								msg = 'Session expirée. Actualisez la page et réessayez.';
							} else if (xhr.responseJSON && xhr.responseJSON.message) {
								msg = xhr.responseJSON.message;
							}
							showToast('error', msg);
						})
						.always(function () {
							$submit.prop('disabled', false);
							$submit.find('.indicator-label').show();
							$submit.find('.indicator-progress').hide();
						});
				});

				setTimeout(function () {
					$('.toast-custom').each(function () {
						var $t = $(this);
						$t.css({ transition: 'opacity 0.5s ease', opacity: 0 });
						setTimeout(function () {
							$t.remove();
						}, 500);
					});
				}, 3000);
			});
		})(jQuery);
	</script>
</body>
</html>