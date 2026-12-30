<?php

namespace App\Http\Controllers;

use App\Models\AssessmentPeriod;
use App\Models\CriterionSubmission;
use App\Models\KpiAttachment;
use Illuminate\Http\Request;

class RiwayatPenilaianController extends Controller
{
    private function unitId(): int
    {
        abort_unless(auth()->check() && auth()->user()->unit_id, 403);
        return (int) auth()->user()->unit_id;
    }

    private function periodsWithRecords(string $module)
    {
        $unitId = $this->unitId();

        $periods = AssessmentPeriod::query()
            ->where(function ($query) use ($module, $unitId) {
                if ($module === 'ml') {
                    $query->whereHas('criterionSubmissions', fn ($q) => $q->where('unit_id', $unitId)->whereNotNull('file_bukti')->where('file_bukti', '!=', ''));
                } else {
                    $query->whereHas('kpiAttachments', fn ($q) => $q->where('unit_id', $unitId)->whereNotNull('file_path')->where('file_path', '!=', ''));
                }
            })
            ->orderByDesc('tahun')
            ->orderByDesc('triwulan')
            ->orderByDesc('id')
            ->get();

        return $periods->map(function ($period) use ($module, $unitId) {
            if ($module === 'ml') {
                $period->riwayatItems = CriterionSubmission::query()
                    ->with(['criterion.subArea', 'criterion.maturityLevel'])
                    ->where('unit_id', $unitId)
                    ->where('assessment_period_id', $period->id)
                    ->whereNotNull('file_bukti')->where('file_bukti', '!=', '')
                    ->latest('updated_at')->get();
            } else {
                $period->riwayatItems = KpiAttachment::query()
                    ->with(['subArea', 'criterion'])
                    ->where('unit_id', $unitId)
                    ->where('assessment_period_id', $period->id)
                    ->whereNotNull('file_path')->where('file_path', '!=', '')
                    ->latest('updated_at')->get();
            }
            return $period;
        });
    }

    public function ml()
    {
        $namaUnit = auth()->user()->unit?->nama_unit ?? 'Unit';
        $periods = $this->periodsWithRecords('ml');
        return view('Unit.riwayatMl', compact('namaUnit', 'periods'));
    }

    public function kpi()
    {
        $namaUnit = auth()->user()->unit?->nama_unit ?? 'Unit';
        $periods = $this->periodsWithRecords('kpi');
        return view('Unit.riwayatKpi', compact('namaUnit', 'periods'));
    }
}
