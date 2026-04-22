<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;

class GuideController extends Controller
{
    public function guide()
    {
        $data = [
            'title' => 'Guide d\'utilisation - Bar Management',
            'date' => now()->format('d/m/Y'),
            'version' => '1.0'
        ];
        
        $pdf = Pdf::loadView('guide', $data);
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download('guide-utilisation-bar-management.pdf');
    }
}