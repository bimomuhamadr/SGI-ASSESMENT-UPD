@php
use Carbon\Carbon;
use Illuminate\Support\Str;
@endphp

@extends('layouts.empty', ['paceTop' => true, 'bodyExtraClass' => 'bg-white'])

@section('title', 'Register Page')

@section('content')
	<!-- begin register -->
	<div class="register register-with-news-feed">
		<!-- begin news-feed -->
		<div class="news-feed">
			<div class="news-image" style="background-image: url(/assets/img/login-bg/login-bg-11.jpg)"></div>
			<div class="news-caption">
				<h4 class="caption-title">	</h4>
			</div>
		</div>
		<!-- end news-feed -->
		<!-- begin right-content -->
		<div class="right-content">
			<!-- begin register-header -->
			<h1 class="register-header">
				Sign Up
				<small>Create your Account. It’s free and always will be.</small>
			</h1>
			<!-- end register-header -->
			 @if ($errors->any())
				<div class="alert alert-danger fade show m-t-10 m-b-10">
					<span class="close" data-dismiss="alert">×</span>
					{!!Session::get('error')!!}
				</div>
			@endif
			<!-- begin register-content -->
			<div class="register-content">
				<form action="{{ route('signup.store') }}" method="POST" autocomplete="off">
					@csrf
					<label class="control-label">Fullname <span class="text-danger">*</span></label>
					<div class="row m-b-15">
						<div class="col-md-12">
							<input type="text" class="form-control" name="fullname" id="fullname" placeholder="Full name" required />
						</div>
					</div>
					<label class="control-label">Username <span class="text-danger">*</span></label>
					<div class="row m-b-15">
						<div class="col-md-12">
							<input type="text" class="form-control" name="username" id="username" placeholder="Username" required />
						</div>
					</div>
					<label class="control-label">Email <span class="text-danger">*</span></label>
					<div class="row m-b-15">
						<div class="col-md-12">
							<input type="text" class="form-control" name="email" id="email" placeholder="Email address" required />
						</div>
					</div>
					<label class="control-label">Password <span class="text-danger">*</span></label>
					<div class="row m-b-15">
						<div class="col-md-12">
							<input type="password" class="form-control" name="password" id="password" placeholder="Password" required />
						</div>
					</div>
					<div class="checkbox checkbox-css m-b-30">
					<input type="hidden" name="roles" id="roles" value="0" />
					<input type="hidden" name="active" id="active" value="1" />
					</div>
					<div class="register-buttons">
						<button type="submit" name="submit" value="Update" class="btn btn-primary btn-block btn-lg">Sign Up</button>
					</div>
					<div class="m-t-30 m-b-30 p-b-30">
						Already have an account? Click <a href="{{route('login')}}">here</a> to Login.
					</div>
					<hr />
					<p class="text-center mb-0">
						&copy; Color Admin All Right Reserved 2020
					</p>
				</form>
			</div>
			<!-- end register-content -->
		</div>
		<!-- end right-content -->
	</div>
	<!-- end register -->
@endsection
