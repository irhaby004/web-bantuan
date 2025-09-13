<?php

namespace App\Http\Controllers;

use App\Models\Cluster;
use App\Models\Dataset;
use App\Models\Bobot;
use App\Models\Dataset_Detail;
use App\Models\Kriteria;
use Illuminate\Http\Request;

class PredictController extends Controller
{
    public function index()
    {
        // perhitungan bobot
        $Kriterias = Kriteria::orderBy('peringkat', 'asc')->get();
        $kriteriaLength = count($Kriterias);
        $lastKriteria = $Kriterias->last();
        foreach ($Kriterias as $index => $kriteria) {
            $tempIndex = $index;
            $roc = 0;
            while ($tempIndex <  $kriteriaLength) {
                $roc += 1 / (int)$Kriterias[$tempIndex]->peringkat;
                $tempIndex++;
            }
            $roc = $roc / (int)$lastKriteria->peringkat;
            $Kriterias[$index]['roc'] = $roc;
        }

        $datasets = Dataset::all();
        foreach ($datasets as $ind => $d) {
            $datasets[$ind]['roc'] = 0;
            foreach ($Kriterias as $k) {
                $datasetKriteria = Dataset_Detail::where('id_dataset', $d->id)->where('id_kriteria', $k->id)->first();
                $datasets[$ind]['roc'] += $datasetKriteria->status == '1' ? $k['roc'] : 0;
            }
        }

        $datasets = $datasets->sortByDesc('roc');

        return view('guest.predict', compact('datasets'));
    }
}
