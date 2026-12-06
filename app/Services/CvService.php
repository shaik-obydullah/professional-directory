<?php

namespace App\Services;

use TCPDF;

class CvService
{
    /**
     * Render the CV view to a PDF string.
     *
     * @param array<string, mixed> $resume
     */
    public function render(array $resume): string
    {
        $html = view('dashboard/cv_pdf', ['resume' => $resume]);

        $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetCreator('Proffbd');
        $pdf->SetAuthor(trim(($resume['first_name'] ?? '') . ' ' . ($resume['last_name'] ?? '')));
        $pdf->SetTitle('Curriculum Vitae');
        $pdf->SetMargins(14, 16, 14);
        $pdf->SetAutoPageBreak(true, 16);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(true);
        $pdf->SetFooterMargin(10);
        $pdf->AddPage();
        $pdf->SetFont('helvetica', '', 10);
        $pdf->writeHTML($html, true, false, true, false, '');

        return $pdf->Output('cv.pdf', 'S');
    }
}
