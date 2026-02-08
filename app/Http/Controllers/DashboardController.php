<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use \Carbon\Carbon;
use \App\Models\User;
use \App\Models\Mahasiswa;
use Redirect; 


class DashboardController extends Controller
{
    //
    public function index(Request $request)
    {
        $total_user = User::select("users.*")->count();
        $total_mahasiswa = Mahasiswa::select("mahasiswa*")->count();

        return view("pages.index", ['total_user' => $total_user, 'total_mahasiswa' => $total_mahasiswa]);
    }

}
