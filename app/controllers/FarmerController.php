<?php
// CONTROLLER: farmer pages (status tracker and report intake form).
class FarmerController {
    public function dashboard(): void {
        require_role('farmer');
        view('dashboard', ['active' => 'reports', 'reports' => ReportModel::forFarmer(current_user()['id'])]);
    }
    public function newReport(): void {
        require_role('farmer');
        $diseases = DiseaseModel::all(); $pre = null;
        foreach ($diseases as $d) if ($d['id'] === ($_GET['disease'] ?? '')) $pre = $d;
        view('report_new', ['active' => 'new', 'diseases' => $diseases, 'pre' => $pre]);
    }
}
