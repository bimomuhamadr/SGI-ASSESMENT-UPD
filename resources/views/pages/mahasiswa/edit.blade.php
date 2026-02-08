@php
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\GenericConfig;

	$isAdmin = false;
	try{
		if (Auth::user()) {
			$isAdmin = Auth::user()->isAdmin();
		} 
	} catch ( Exception $e) {

	}
@endphp

@extends('layouts.default', [
'contentFullWidth' => false,
'contentInverseMode' => false,
'sidebarMinified' => false,
'sidebarTwo' => false,
'sidebarHide' => false,
'headerSearch' => false
])

@section('title', 'Edit Mahasiswa')

@section('content')
	<!-- begin page-header -->
	<!-- <h1 class="page-header">Form Elements <small>header small text goes here...</small></h1> -->
	<!-- end page-header -->

	<!-- begin row -->
	<div class="row">
		<!-- begin col-6 -->
		<div class="col-xl-12">
			<!-- begin panel -->
			<div class="panel panel-inverse" data-sortable-id="form-stuff-11">
				<!-- begin panel-heading -->
				<div class="panel-heading">
					<h4 class="panel-title">Edit Mahasiswa</h4>
					<div class="panel-heading-btn">
						<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-default" data-click="panel-expand"><i class="fa fa-expand"></i></a>
						<!-- <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-success" data-click="panel-reload"><i class="fa fa-redo"></i></a>
						<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-warning" data-click="panel-collapse"><i class="fa fa-minus"></i></a>
						<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-danger" data-click="panel-remove"><i class="fa fa-times"></i></a> -->
					</div>
				</div>
				<!-- end panel-heading -->
				<!-- begin panel-body -->
				<div class="panel-body">
					@if ($errors->any())
						<div class="alert alert-danger fade show">
							<span class="close" data-dismiss="alert">X</span>
							<ul>
								@foreach ($errors->all() as $error)
									<li>{{ $error }}</li>
								@endforeach
							</ul>
						</div>
					@endif
					<form action="{{ route('mahasiswa.store') }}" method="POST" autocomplete="off">
					@csrf
					<input type="hidden" name="uid" value="{{ $mahasiswa->id }}" />
						<fieldset>
							<div class="form-group row m-b-15 m-t-10">
								<div class="col-md-1"></div>
								<label class="col-md-2 col-form-label">NIM</label>
								<div class="col-md-8">
									<input type="text" class="form-control" name="nim" id="nim" 
										value="{{ $mahasiswa->nim?:old('nim') }}" placeholder="Enter NIM" required/>
								</div>
							</div>
							<div class="form-group row m-b-15">
								<div class="col-md-1"></div>
								<label class="col-md-2 col-form-label">Nama</label>
								<div class="col-md-8">
									<input type="text" class="form-control" name="nama" id="nama" 
										value="{{ $mahasiswa->nama?:old('nama') }}" placeholder="Enter Nama" required/>
								</div>
							</div>
							<div class="form-group row m-b-15">
								<div class="col-md-1"></div>
								<label class="col-md-2 col-form-label">Jenis Kelamin</label>
								<div class="col-md-8">
									<select class="form-control" name="jenis_kelamin" id="jenis_kelamin">						
										<option value="Pria" {{ $mahasiswa->jenis_kelamin == 'Pria' ? 'selected' : '' }}>Pria</option>
										<option value="Wanita" {{ $mahasiswa->jenis_kelamin == 'Wanita' ? 'selected' : '' }}>Wanita</option>
									</select>
								</div>
							</div>
							<div class="form-group row m-b-15">
								<div class="col-md-1"></div>
								<label class="col-md-2 col-form-label">Tempat Lahir</label>
								<div class="col-md-8">
									<input type="text" class="form-control" name="tempat_lahir" id="tempat_lahir" 
										value="{{ $mahasiswa->tempat_lahir?:old('tempat_lahir') }}" placeholder="Enter Tempat Lahir" required/>
								</div>
							</div>
							<div class="form-group row m-b-15">
								<div class="col-md-1"></div>
								<label class="col-md-2 col-form-label">Tanggal Lahir</label>
								<div class="col-md-8">
									<input type="date" class="form-control" name="tanggal_lahir" id="tanggal_lahir"
										value="{{ $mahasiswa->tanggal_lahir?:old('tanggal_lahir') }}" placeholder="Enter Tanggal Lahir" required/>
								</div>
							</div>
							<div class="form-group row m-b-15">
								<div class="col-md-1"></div>
								<label class="col-md-2 col-form-label">Alamat</label>
								<div class="col-md-8">
									<input type="text" class="form-control" name="alamat" id="alamat" 
										value="{{ $mahasiswa->alamat?:old('alamat') }}" placeholder="Enter Alamat" required/>
								</div>
							</div>
							<div class="form-group row m-b-15">
								<div class="col-md-1"></div>
								<label class="col-md-2 col-form-label">Jurusan</label>
								<div class="col-md-8">
									<input type="text" class="form-control" name="jurusan" id="jurusan" 
										value="{{ $mahasiswa->jurusan?:old('jurusan') }}" placeholder="Enter Jurusan" required/>
								</div>
							</div>
							<div class="form-group row m-t-10">
								<div class="col-md-12">
									@if ($isAdmin)
										<button type="submit" name="submit" value="Update" class="btn btn-sm btn-green width-100 m-r-5 add-new-inbound">Save Data</button>
									@endif
									<a href="{{ route('mahasiswa') }}" class="btn btn-sm btn-danger width-100">Cancel</a>
								</div>
							</div>
						</fieldset>
					</form>
				</div>
				<!-- end panel-body -->
			</div>
			<!-- end panel -->
		</div>
		<!-- end col-6 -->
	</div>
	<!-- end row -->
@endsection

@push('scripts')
	<script src="/assets/plugins/highlight.js/highlight.min.js"></script>
	<script src="/assets/js/demo/render.highlight.js"></script>
	<script src="{{ asset('assets/plugins/notifyjs/js/notify.js') }}"></script>
@endpush