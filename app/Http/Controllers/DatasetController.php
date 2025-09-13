<?php

namespace App\Http\Controllers;

use App\Exports\DatasetsExportExample;
use App\Imports\DatasetsImport;
use App\Models\Dataset;
use App\Models\Dataset_Detail;
use App\Models\Kriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class DatasetController extends Controller
{
    public function index()
    {
        $datasets = Dataset::all();
        $kriteria = Kriteria::all();
        return view('admin.dataset.dataset', compact('datasets', 'kriteria'));
    }

    public function create()
    {
        $kriteria = Kriteria::all();
        return view('admin.dataset.add', compact('kriteria'));
    }

    public function store(Request $request)
    {
        $kriteria = Kriteria::all();
        $validation['nama_desa'] = 'required';
        foreach ($kriteria as $k) {
            $validation['kriteria_' . $k->id] = 'required';
        }


        $data = $request->validate($validation, [
            'required'     => 'Harap Isi Terlebih Dahulu',
        ]);

        $dataset = Dataset::create([
            'nama_desa' => $data['nama_desa']
        ]);

        foreach ($kriteria as $k) {
            Dataset_Detail::create([
                'id_dataset' => $dataset->id,
                'id_kriteria' => $k->id,
                'status' => $data['kriteria_' . $k->id]
            ]);
        }

        $success = TRUE;

        return redirect(route('dataset.index'))->with('message', [
            'success' => $success ? TRUE : FALSE,
            'message' => 'Dataset ' . ($success ? 'berhasil' : 'gagal') . ' ditambahkan'
        ]);
    }

    public function edit($id)
    {
        $dataset = Dataset::findOrFail($id);
        return view('admin.dataset.edit', compact('dataset'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $dataset = Dataset::findOrFail($id);

        $kriteria = Kriteria::all();
        $validation['nama_desa'] = 'required';
        foreach ($kriteria as $k) {
            $validation['kriteria_' . $k->id] = 'required';
        }


        $data = $request->validate($validation, [
            'required'     => 'Harap Isi Terlebih Dahulu',
        ]);

        $success = $dataset->update([
            'nama_desa' => $data['nama_desa']
        ]);

        foreach ($kriteria as $k) {
            Dataset_Detail::where('id_dataset', $id)->where('id_kriteria', $k->id)->update([
                'status' => $data['kriteria_' . $k->id]
            ]);
        }

        return redirect(route('dataset.index'))->with('message', [
            'success' => $success ? TRUE : FALSE,
            'message' => 'Dataset ' . ($success ? 'berhasil' : 'gagal') . ' diupdate'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $dataset = Dataset::findOrFail($id);
        $success = $dataset->delete();
        return redirect(route('dataset.index'))->with('message', [
            'success' => $success ? TRUE : FALSE,
            'message' => 'Dataset ' . ($success ? 'berhasil' : 'gagal') . ' dihapus'
        ]);
    }

    public function import()
    {
        return view('admin.dataset.import');
    }

    public function store_import(Request $request)
    {
        $data = $request->validate([
            'file'   => 'required|mimes:xlsx,xls',
        ], [
            'file.required' => 'Tahun belum diisi',
            'file.mimes'    => 'Ekstensi file harus berupa xlsx atau xls',
        ]);

        Excel::import(new DatasetsImport, request()->file('file'));

        $success = TRUE;

        return redirect(route('dataset.index'))->with('message', [
            'success' => $success ? TRUE : FALSE,
            'message' => 'Dataset ' . ($success ? 'berhasil' : 'gagal') . ' diimport'
        ]);
    }

    public function reset_dataset()
    {
        DB::table('datasets')->truncate();
        $success = TRUE;
        return redirect(route('dataset.index'))->with('message', [
            'success' => $success ? TRUE : FALSE,
            'message' => 'Dataset ' . ($success ? 'berhasil' : 'gagal') . ' direset'
        ]);
    }
}
