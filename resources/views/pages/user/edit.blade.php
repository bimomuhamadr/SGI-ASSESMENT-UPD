@php
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\GenericConfig;
@endphp

@extends('layouts.default', [
'contentFullWidth' => false,
'contentInverseMode' => false,
'sidebarMinified' => false,
'sidebarTwo' => false,
'sidebarHide' => false,
'headerSearch' => false
])

@section('title', 'Edit User Account')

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
					<h4 class="panel-title">Edit User Account</h4>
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
					<form action="{{ route('user.store') }}" method="POST" autocomplete="off">
					@csrf
					<input type="hidden" name="uid" value="{{ $user->id }}" />
						<fieldset>
							<div class="form-group row m-b-15 m-t-10">
								<div class="col-md-1"></div>
								<label class="col-md-2 col-form-label">Full Name</label>
								<div class="col-md-8">
									<input type="text" class="form-control" name="fullname" id="fullname" 
										value="{{ $user->fullname?:old('fullname') }}" placeholder="Enter Full Name" required/>
								</div>
							</div>
							<div class="form-group row m-b-15">
								<div class="col-md-1"></div>
								<label class="col-md-2 col-form-label">Username</label>
								<div class="col-md-8">
									<input type="text" class="form-control" name="username" id="username" 
										value="{{ $user->username?:old('username') }}" placeholder="Enter Username" required/>
								</div>
							</div>
							<div class="form-group row m-b-15">
								<div class="col-md-1"></div>
								<label class="col-md-2 col-form-label">Email</label>
								<div class="col-md-8">
									<input type="text" class="form-control" name="email" id="email" 
										value="{{ $user->email?:old('email') }}" placeholder="Enter Email" required/>
								</div>
							</div>
							<!-- <div class="form-group row m-b-15">
								<div class="col-md-1"></div>
								<label class="col-md-2 col-form-label">Password</label>
								<div class="col-md-8">
									<input type="password" class="form-control" name="password" id="password"
										value="{{ $user->password?:old('password') }}" placeholder="Enter Password" required/>
								</div>
							</div> -->
							<div class="form-group row m-b-15">
								<div class="col-md-1"></div>
								<label class="col-md-2 col-form-label">Roles</label>
								<div class="col-md-8">
									<select class="form-control" name="roles" id="roles">						
										<option value="1" {{ $user->roles == '1' ? 'selected' : '' }}>Admin</option>
										<option value="0" {{ $user->roles == '0' ? 'selected' : '' }}>User</option>
									</select>
								</div>
							</div>
							<div class="form-group row m-b-15">
								<div class="col-md-1"></div>
								<label class="col-md-2 col-form-label">Active</label>
								<div class="col-md-8">
									<!-- switcher -->
									<div class="switcher">
										<input type="checkbox" name="active"
											id="active"
											{{ $user->active == 1 ? 'checked' : '' }}
											value="1">
										<label for="active"></label>
									</div>
								</div>
							</div>
							<div class="form-group row m-b-15">
								<div class="col-md-1"></div>
								<label class="col-md-2 col-form-label"></label>
							</div>
							<div class="form-group row m-t-10">
								<div class="col-md-12">
									<button type="submit" name="submit" value="Update" class="btn btn-sm btn-green width-100 m-r-5 add-new-inbound">Save Data</button>
									<a href="{{ route('user') }}" class="btn btn-sm btn-danger width-100">Cancel</a>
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