<?php

namespace App\Exports;

use App\Models\Direktur;

class SertifikatPreviewExport
{
    public function preview()
    {
        $direktur = Direktur::first();
        return view('Exports.sertifikat', compact('direktur'));
    }
}