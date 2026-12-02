<?php
// CONTROLLER: JSON API for the catalog. GET = public. POST = create/update/delete (specialists only).
class DiseaseController {
    public function api(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') json_out(DiseaseModel::all());
        if (post_too_large()) json_out(['error' => 'Photo too large. Use an image under 2 MB.'], 413);
        if (!is_specialist()) json_out(['error' => 'Specialists only'], 401);
        if (!csrf_ok()) json_out(['error' => 'Session expired. Refresh the page.'], 403);

        $action = $_POST['action'] ?? ''; $id = (string)($_POST['id'] ?? '');
        if ($action === 'delete') DiseaseModel::delete($id) ? json_out(['ok' => true]) : json_out(['error' => 'Not found'], 404);
        if ($action === 'create' || $action === 'update') {
            if ($error = DiseaseModel::validate($_POST)) json_out(['error' => $error], 400);
            [$image, $uploadError] = handle_upload('image');
            if ($uploadError) json_out(['error' => $uploadError], 400);
            if ($action === 'create') json_out(DiseaseModel::create($_POST, $image), 201);
            $d = DiseaseModel::update($id, $_POST, $image, !empty($_POST['remove_image']));
            $d ? json_out($d) : json_out(['error' => 'Not found'], 404);
        }
        json_out(['error' => 'Unknown action'], 400);
    }
}
