<?php

namespace App\Http\Controllers;

use App\Models\KpiIndicator;
use App\Models\KpiAssessment;
use App\Models\Unit;
use Illuminate\Http\Request;

class DashboardKpiController extends Controller
{
    public function index()
    {
        // Mengambil seluruh indikator KPI beserta kriterianya
        $indicators = KpiIndicator::with('criteria')
            ->where('aktif', true)
            ->orderBy('urutan')
            ->get();

        // Mengambil data penilaian KPI beserta unit dan detailnya
        $assessments = KpiAssessment::with([
            'unit',
            'creator',
            'verifier',
            'details.indicator',
        ])
            ->latest()
            ->get();

        // Mengambil daftar unit aktif
        $units = Unit::where('aktif', true)
            ->orderBy('nama_unit')
            ->get();

        // Statistik penilaian
        $totalAssessments = $assessments->count();

        $totalSubmitted = $assessments
            ->where('status', 'submitted')
            ->count();

        $totalVerified = $assessments
            ->where('status', 'verified')
            ->count();

        $totalDraft = $assessments
            ->where('status', 'draft')
            ->count();

        return view('Admin.dashboardVerifikasiKPI', compact(
            'indicators',
            'assessments',
            'units',
            'totalAssessments',
            'totalSubmitted',
            'totalVerified',
            'totalDraft'
        ));
    }
}
