<?php
// CONTROLLER: public disease catalog page.
class CatalogController {
    public function index(): void {
        view('catalog', ['active' => 'catalog', 'diseaseCount' => count(DiseaseModel::all()), 'verifiedCount' => ReportModel::verifiedCount()]);
    }
}
