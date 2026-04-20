@extends('layouts.index')

@section('title')
	Gestion du cycle de vie des appareils - Plateforme interne
@endsection

@section('toolbar')
	<h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">
		Administration
		<span class="h-20px border-gray-200 border-start ms-3 mx-2"></span>
		<small class="text-muted fs-7 fw-bold my-1 ms-1">Liste des structures</small>
	</h1>
@endsection

@section('content')
	<div class="card">
		<div class="card-header border-0 pt-6">
			<div class="card-title">
				<form method="GET" id="searchForm">
					<div class="d-flex align-items-center position-relative my-1">
						<span class="svg-icon svg-icon-1 position-absolute ms-6">
							<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
								<rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1"
									transform="rotate(45 17.0365 15.1223)" fill="black"></rect>
								<path
									d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z"
									fill="black"></path>
							</svg>
						</span>
						<!--end::Svg Icon-->
						<input type="text" id="searchInput" data-kt-user-table-filter="search"
							class="form-control form-control-solid w-250px ps-14" placeholder="Rechercher...">
					</div>
				</form>
			</div>
			<div class="card-toolbar">
				<div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
					<button type="button" class="btn btn-primary" data-bs-toggle="modal"
						data-bs-target="#kt_modal_new_societe">
						<span class="svg-icon svg-icon-2">
							<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
								<rect opacity="0.5" x="11.364" y="20.364" width="16" height="2" rx="1"
									transform="rotate(-90 11.364 20.364)" fill="black"></rect>
								<rect x="4.36396" y="11.364" width="16" height="2" rx="1" fill="black"></rect>
							</svg>
						</span>
						Ajouter une structure</button>
				</div>
			</div>
		</div>
		<div class="card-body pt-0">
			<div id="datapart-container">
				@include('pages.admin.societes.table')
			</div>
		</div>
	</div>
	@include('pages.admin.societes.modal.add_societe')
	@include('pages.admin.societes.modal.edit')
	@include('pages.admin.societes.modal.archive')
	@include('pages.admin.societes.modal.restore')
	@include('pages.admin.societes.modal-user')
	@include('pages.admin.societes.scripts')
@endsection
