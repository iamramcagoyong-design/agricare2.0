<?php
// CONTROLLER: JSON API for reports.
// GET = my reports (farmer) or all reports (specialist). POST: create (farmer), review (specialist), delete.
class ReportController {
    public function api(): void {
        $u = current_user();
        if (!$u) json_out(['error' => 'Log in first'], 401);
        if ($_SERVER['REQUEST_METHOD'] === 'GET') json_out(is_specialist() ? ReportModel::all() : ReportModel::forFarmer($u['id']));
        if (post_too_large()) json_out(['error' => 'Photos too large. Use images under 2 MB each.'], 413);
        if (!csrf_ok()) json_out(['error' => 'Session expired. Refresh the page.'], 403);

        $action = $_POST['action'] ?? '';
        if ($action === 'create' && is_farmer()) {
            [$photos, $err] = handle_uploads('photos');
            if ($err) json_out(['error' => $err], 400);
            if ($error = ReportModel::validate($_POST, $photos)) { foreach ($photos as $p) delete_upload($p); json_out(['error' => $error], 400); }
            json_out(ReportModel::create($u, $_POST, $photos), 201);
        }
        if ($action === 'review' && is_specialist()) {
            $r = ReportModel::review((string)($_POST['id'] ?? ''), $_POST, $u['name']);
            $r ? json_out($r) : json_out(['error' => 'Not found'], 404);
        }
        if ($action === 'delete') {
            $ok = ReportModel::delete((string)($_POST['id'] ?? ''), is_specialist() ? null : $u['id']);
            $ok ? json_out(['ok' => true]) : json_out(['error' => 'Cannot delete this report'], 400);
        }
        json_out(['error' => 'Not allowed'], 403);
    }
}
