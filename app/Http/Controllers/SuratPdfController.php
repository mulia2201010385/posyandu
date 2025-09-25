<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class SuratPdfController extends Controller
{
    public function generate($id)
    {
        $surat = Surat::findOrFail($id);

        $pdf = Pdf::loadView('exports.surat', compact('surat'));
        return $pdf->download('surat-'.$surat->nomor.'.pdf');
    }
}