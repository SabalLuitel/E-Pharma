<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use TCPDF;

class PdfController extends Controller
{
    public function index($id)
    {
        $user = Auth::user();
        $appointment = Appointment::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $report = [
            'name' => $appointment->name,
            'age' => $appointment->age,
            'gender' => $appointment->gender,
        ];

        $testReport = $appointment->testreport;
        if ($testReport) {
            $report['test'] = $testReport->test;
            $report['result'] = $testReport->result;
            $report['ref_range'] = $testReport->ref_range;
        }

        $prescription = $appointment->prescription;
        if ($prescription) {
            $report['diagnosis'] = $prescription->diagnosis;
            $report['medication'] = $prescription->medications;
            $report['instruction'] = $prescription->instructions;
        }

        if (!$testReport && !$prescription) {
            return back()->with('error', 'No test report or prescription available to download.');
        }

        // Create a new TCPDF instance
        $pdf = new TCPDF();
        $pdf->AddPage();
        $pdf->SetFont('helvetica', '', 12);

        // Generate the HTML content from the receipt view
        $html = view('frontend.medicine', compact('report'))->render();
        $pdf->writeHTML($html, true, false, true, false, '');

        $pdfContent = $pdf->Output('', 'S');

        return response($pdfContent)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="report-' . $appointment->name . '.pdf"');
    }
}
