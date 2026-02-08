
@extends('layouts.default', [
'contentFullWidth' => false,
'contentInverseMode' => false,
'sidebarMinified' => false,
'sidebarTwo' => false,
'sidebarHide' => false,
'headerSearch' => true
])

@section('title', 'Dashboard')

@section('content')
	<!-- begin page-header -->
	<h1 class="page-header">Dashboard <small>Data Collection - SGI Assesment</small></h1>
	<!-- end page-header -->
	
	<!-- begin row -->
	<div class="row">
		<!-- begin col-3 -->
		<div class="col-xl-4 col-md-6">
			<div class="widget widget-stats bg-blue">
				<div class="stats-icon"><i class="fa fa-users"></i></div>
				<div class="stats-info">
					<h4>Total Mahasiswa</h4>
					<p>{{$total_mahasiswa}}</p>
				</div>
			</div>
		</div>
		<!-- end col-3 -->
		 <!-- begin col-3 -->
		<div class="col-xl-4 col-md-6">
			<div class="widget widget-stats bg-success">
				<div class="stats-icon"><i class="fa fa-users"></i></div>
				<div class="stats-info">
					<h4>Total User</h4>
					<p>{{$total_user}}</p>
				</div>
			</div>
		</div>
		<!-- end col-3 -->
	</div>
	<!-- end row -->	
@endsection

@push('css')
    <link href="{{ asset('assets/plugins/ionicons/css/ionicons.min.css') }}" rel="stylesheet" />
@endpush
