@php
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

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
'sidebarMinified' => true,
'sidebarTwo' => false,
'sidebarHide' => false,
])

@section('title', 'All Data Mahasiswa')

@push('css')
	<link href="/assets/plugins/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" />
	<link href="/assets/plugins/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" />
	<link href="/assets/plugins/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css" rel="stylesheet" />
	<link href="/assets/plugins/datatables.net-select-bs4/css/select.bootstrap4.min.css" rel="stylesheet" />
@endpush

@section('content')
    <!-- begin panel -->
    <div class="panel-body">
        <div class="panel panel-inverse" data-sortable-id="table-basic-4">
            <!-- begin panel-heading -->
            <div class="panel-heading ui-sortable-handle">
                <div class="panel-heading-btn">
                    <a href="javascript:;" class="btn btn-sm btn-icon btn-circle btn-warning mr-4"
                        data-click="panel-collapse"><i class="fa fa-search"></i></a> All Data Mahasiswa
                </div>
            </div>
            <!-- end panel-heading -->
            <div class="panel-body hljs-wrapper">
                @if ($result = Session::get('result'))
                    <div class="alert alert-success fade show">
                        <span class="close" data-dismiss="alert">×</span>
                        <strong>Success!</strong>
                        {{ Session::get('message') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger fade show">
                        <span class="close" data-dismiss="alert">×</span>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <form action="{{ route('mahasiswa') }}" method="GET" id="searchdata">

                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group row mt-3 mb-3">
                                <label class="col-sm-3 col-form-label text-left">Cari Berdasarkan Kategori </label>
                                <div class="col-md-7">
                                    <input type="text" name="username" value="{{ request()->username }}" 
                                        class="form-control m-b-5" placeholder="NIM / Nama / Jurusan" />
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group row mt-3">
                                <div class="col-sm-12">
                                    <button type="submit" class="btn btn-sm btn-primary col-sm-12" name="submit"
                                        value="search" id="submitsearch"><i class="fa fa-search"></i> Search</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group row mt-3">
                                <div class="col-sm-12">
                                    @if ($isAdmin)
                                        <a href="{{route('mahasiswa.create')}}" class="btn btn-sm btn-green col-sm-12"> 
                                        <i class="fa fa-plus"></i> Add New </a>      
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

            </div>
        </div>       
    </div>
    <!-- end panel -->

    <!-- begin row -->
	<div class="row">
		<!-- begin col-12 -->
		<div class="col-xl-12">
			<div class="panel panel-inverse">
				<!-- begin panel-body -->
				<div class="panel-body">
                    <form action="#" id="form-register">
                        <table id="data-table-combine" class="table table-sm table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th style="text-align: center;">#</th>
                                    <th style="text-align: center;">NIM</th>
                                    <th style="text-align: center;">Nama</th>
                                    <th style="text-align: center;">Jenis Kelamin</th>
                                    <th style="text-align: center;">Tempat Lahir</th>
                                    <th style="text-align: center;">Tanggal Lahir</th>
                                    <th style="text-align: center;">Alamat</th>
                                    <th style="text-align: center;">Jurusan</th>                                 
                                    <th style="text-align: center;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $page = request()->page ?: 1;
                                    $per_page = request()->per_page ?: config('app.per_page');
                                @endphp
                                @foreach ($mahasiswa as $k => $item)
                                    <tr trid="{{ $item->id }}">
                                        <td style="text-align:center;">{{ ($page - 1) * $per_page + ($k + 1) }}.</td>
                                        <td><b>{{ $item->nim }}</b></td>
                                        <td><b>{{ $item->nama }}</b></td>
                                        <td><b>{{ $item->jenis_kelamin }}</b></td>
                                        <td>{{ $item->tempat_lahir }}</td>                                    
                                        <td>{{ $item->tanggal_lahir ? \Carbon\Carbon::parse($item->tanggal_lahir)->format('Y-m-d') : '' }}</td>
                                        <td>{{ $item->alamat }}</td>  
                                        <td>{{ $item->jurusan }}</td>                                        
                                        <td style="text-align: center;">                                            
                                            <a href="{{route('mahasiswa.edit', $item->id)}}" class="btn btn-info btn-icon btn-sm">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            @if ($isAdmin)
                                                <a href="{{route('mahasiswa.destroy', $item->id)}}" class="btn btn-danger btn-icon btn-sm" onclick="return confirm('Do you want to Delete this data ?');">
                                                    <i class="fa fa-trash"></i>
                                                </a>                                               
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </form>
				</div>
				<!-- end panel-body -->
			</div>
		</div>
		<!-- end col-12 -->
	</div>
	<!-- end row -->
@endsection

@push('scripts')
	<script src="/assets/plugins/datatables.net/js/jquery.dataTables.min.js"></script>
	<script src="/assets/plugins/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
	<script src="/assets/plugins/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
	<script src="/assets/plugins/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>
	<script src="/assets/plugins/datatables.net-select/js/dataTables.select.min.js"></script>
	<script src="/assets/plugins/datatables.net-select-bs4/js/select.bootstrap4.min.js"></script>
	<script src="/assets/plugins/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
	<script src="/assets/plugins/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js"></script>
	<script src="/assets/plugins/datatables.net-buttons/js/buttons.colVis.min.js"></script>
	<script src="/assets/plugins/datatables.net-buttons/js/buttons.flash.min.js"></script>
	<script src="/assets/plugins/datatables.net-buttons/js/buttons.html5.js"></script>
	<script src="/assets/plugins/datatables.net-buttons/js/buttons.print.js"></script>
	<script src="/assets/plugins/pdfmake/build/pdfmake.min.js"></script>
	<script src="/assets/plugins/pdfmake/build/vfs_fonts.js"></script>
	<script src="/assets/plugins/jszip/dist/jszip.min.js"></script>
	<script src="/assets/js/demo/table-manage-combine.demo.js"></script>
@endpush