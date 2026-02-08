@php
use Carbon\Carbon;
use Illuminate\Support\Str;
@endphp

@extends('layouts.empty', ['paceTop' => true, 'bodyExtraClass' => 'bg-white'])

@section('title', 'Login Page')

@section('content')
	<!-- begin login -->
	<div class="login login-with-news-feed">
		<!-- begin news-feed -->
		<div class="news-feed">
			<div class="news-image" style="background-image: url(/assets/img/login-bg/login-bg-11.jpg)"></div>
			<div class="news-caption">
				<h4 class="caption-title"><b>Welcome</b> Back !</h4>
			</div>
		</div>
		<!-- end news-feed -->
		<!-- begin right-content -->
		<div class="right-content">
			<!-- begin login-header -->
			<div class="login-header">
				<div class="brand">
					<span class="logo"></span> <b>SGI</b> Assesment 
					<small>Please Login to your account...</small>
				</div>
			</div>
			<!-- end login-header -->
			@if ($result = Session::get('result'))
				<div class="alert alert-success fade show m-t-10 m-b-10">
					<span class="close" data-dismiss="alert">×</span>
					<strong>Success!</strong>
					{{ Session::get('message') }}
				</div>
			@endif
			@if ( Session::get('error') ) 
				<div class="alert alert-danger fade show m-t-10 m-b-10">
					<span class="close" data-dismiss="alert">×</span>
					{!!Session::get('error')!!}
				</div>
			@endif
			<!-- begin login-content -->
			<div class="login-content">
				<form action="{{route('actionlogin')}}" method="POST" class="margin-bottom-0" autocomplete="off">
				@csrf
					<div class="form-group m-b-15">
						<input type="text" class="form-control form-control-lg" name="email"  placeholder="Email Address" required />
					</div>
					<div class="form-group m-b-15">
						<input type="password" class="form-control form-control-lg" name="password" placeholder="Password" required />
					</div>
					<div class="checkbox checkbox-css m-b-10">
					</div>
					<div class="login-buttons">
						<button type="submit" class="btn btn-success btn-block btn-lg">Sign me in</button>
					</div>
					<div class="m-t-20 m-b-40 p-b-40 text-inverse">
						Don't have an account? Click <a href="{{route('signup')}}">here</a> to Sign Up.
					</div>
					<hr />
					<p class="text-center text-grey-darker mb-0">
						&copy; Color Admin All Right Reserved 2020
					</p>
				</form>
			</div>
			<!-- end login-content -->
		</div>
		<!-- end right-container -->
	</div>
	<!-- end login -->
@endsection
