<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use \Carbon\Carbon;
use \App\Models\Mahasiswa;
use Redirect; 

class MahasiswaController extends Controller
{
    //
    public function index(Request $request)
    {   
        $per_page = ($request->per_page ?: config('app.per_page'));

        $mahasiswa = Mahasiswa::select("mahasiswa.*")
        ->where( function($qry) use ($request) {
            $qry->where("nim", "like", $request->username?:"%" )
                ->orWhere("nama", "like", $request->username?:"%" )
                ->orWhere("jurusan", "like", $request->username?:"%" );
        })->paginate($per_page);
        return view("pages.mahasiswa.index", compact('mahasiswa'));
    }

    public function create(Request $request)
    {    
        $mahasiswa = new Mahasiswa();
        return view("pages.mahasiswa.add", compact('mahasiswa'));
    }

    public function store(Request $request)
    {
        $validation = array(

        );
        
        if (!$request->uid) {

            $validation["nim"] = 'required|max:100|unique:mahasiswa';
            $validation["nama"] = 'required|max:100';

            $mahasiswa = new Mahasiswa();
            $mahasiswa->nim = $request->nim;
            $mahasiswa->nama = $request->nama;
            $mahasiswa->jenis_kelamin = $request->jenis_kelamin;
            $mahasiswa->tempat_lahir = $request->tempat_lahir;
            $mahasiswa->tanggal_lahir = Carbon::parse($request->tanggal_lahir)->format("Y-m-d");
            $mahasiswa->alamat = $request->alamat;
            $mahasiswa->jurusan = $request->jurusan;
            $mahasiswa->created_by = Auth::user()->username;

        } else {  
            $mahasiswa = Mahasiswa::findOrFail($request->uid); 
        }

        $validator = Validator::make(
            $request->all(),
            $validation
        );
        
        if($validator->fails()){
            return back()->withErrors($validator)->withInput();
        } else {
                
                $mahasiswa->nim = $request->nim;
                $mahasiswa->nama = $request->nama;
                $mahasiswa->jenis_kelamin = $request->jenis_kelamin;
                $mahasiswa->tempat_lahir = $request->tempat_lahir;
                $mahasiswa->tanggal_lahir = Carbon::parse($request->tanggal_lahir)->format("Y-m-d");
                $mahasiswa->alamat = $request->alamat;
                $mahasiswa->jurusan = $request->jurusan;
                $mahasiswa->updated_by = Auth::user()->username;
                $mahasiswa->save();

                //response success
                // return redirect(route('mahasiswa'))->with(["result" => "success", "message" => "Add Mahasiswa, $mahasiswa->nim has been Created !! "]);

                if (!$request->uid) { 
                    return redirect(route('mahasiswa'))->with(["result" => "success", "message" => "Add Mahasiswa, $mahasiswa->nim has been Created !! "]);
                } else { 
                    return redirect(route('mahasiswa'))->with(["result" => "success", "message" => "Data Mahasiswa, $mahasiswa->nim has been Updated !! "]);
                }
        }
    }

    public function edit(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id); 
        return view("pages.mahasiswa.edit", compact('mahasiswa'));
    }

    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::where('id', $id)->delete();
        return redirect(route('mahasiswa'))->with(["result" => "success", "message" => "Data has been Deleted !! "]);
    }
}
