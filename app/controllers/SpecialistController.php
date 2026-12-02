<?php
// CONTROLLER: specialist pages (verification console and catalog management).
class SpecialistController {
    public function console(): void { require_role('specialist'); view('console', ['active' => 'console']); }
    public function manage(): void {
        require_role('specialist');
        view('manage', ['active' => 'manage', 'categories' => DiseaseModel::CATEGORIES, 'crops' => DiseaseModel::CROPS, 'severities' => DiseaseModel::SEVERITY]);
    }
}
