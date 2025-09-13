<?php

namespace App\Http\Controllers;

use App\Models\Bobot;
use App\Models\Kriteria;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class BobotController extends Controller
{
    public function index()
    {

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


        return view('admin.bobot.bobot', compact('Kriterias'));
    }
}
