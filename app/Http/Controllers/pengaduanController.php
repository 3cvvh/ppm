<?php

namespace App\Http\Controllers;

use App\Models\pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class pengaduanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dashbaord_pelapor.show_pengaduan',[
            'data' => pengaduan::where('pelapor_id','=',Auth::getUser()->id)->get(),
            'judul' => 'laporan|page'
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datavalid = $request->validate([
            'judul' => ['required'],
            'foto' => ['image'],
            'isi_laporan' => ['required']
        ]);
        $datavalid['pelapor_id'] = Auth::getUser()->id;
        if($request->file('foto')){
            $datavalid['foto'] = $request->file('foto')->store('pengaduan-img');
        }
        pengaduan::create($datavalid);
        return redirect('/dashboard/pelapor/pengaduan')->with('pengaduan','berhasil mengirim laporan');
    }

    /**
     * Display the specified resource.
     */
    public function show(pengaduan $pengaduan)
    {
        if(Auth::getUser()->id !== $pengaduan->pelapor_id){
            abort(404);
        }
        return view('dashbaord_pelapor.detail_pengaduan',[
            'data' => $pengaduan,
            'judul' => $pengaduan->judul
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(pengaduan $pengaduan)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, pengaduan $pengaduan)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(pengaduan $pengaduan)
    {
        //
    }
}
