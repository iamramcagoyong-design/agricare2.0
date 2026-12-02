<?php
// MODEL: farmer diagnosis reports and the specialist review (data/reports.json).
class ReportModel {
    const SYMPTOMS = ['Yellowing spots', 'Leaf blight', 'Wilting canopy', 'Root rot / mushy', 'Powdery residue', 'Stem boreholes'];
    const STATUSES = ['Pending', 'Under Review', 'Verified'];
    const URGENCY = ['Critical', 'Moderate', 'Low'];

    public static function all(): array {
        $l = read_json('reports.json');
        usort($l, fn($a, $b) => $b['createdAt'] <=> $a['createdAt']);
        return $l;
    }
    public static function forFarmer(string $id): array { return array_values(array_filter(self::all(), fn($r) => $r['farmerId'] === $id)); }
    public static function verifiedCount(): int { return count(array_filter(self::all(), fn($r) => $r['status'] === 'Verified')); }

    public static function validate(array $in, array $photos): ?string {
        if (trim($in['crop'] ?? '') === '' || trim($in['location'] ?? '') === '') return 'Crop variety and farm location are required';
        if (!strtotime($in['dateNoticed'] ?? '')) return 'Please enter the date you first noticed the problem';
        if (!$photos) return 'Please upload at least one clear photo';
        return null;
    }

    public static function create(array $user, array $in, array $photos): array {              // CREATE
        $symptoms = array_values(array_intersect(self::SYMPTOMS, (array)($in['symptoms'] ?? [])));
        $r = ['id' => bin2hex(random_bytes(5)), 'farmerId' => $user['id'], 'farmer' => $user['name'],
              'crop' => trim($in['crop']), 'plotSize' => trim($in['plotSize'] ?? ''), 'symptoms' => $symptoms,
              'dateNoticed' => $in['dateNoticed'], 'location' => trim($in['location']), 'notes' => trim($in['notes'] ?? ''),
              'reportedAs' => trim($in['reportedAs'] ?? ''), 'photos' => $photos, 'status' => 'Pending', 'urgency' => 'Moderate',
              'diagnosis' => '', 'prescription' => '', 'reviewedBy' => '', 'createdAt' => time(), 'updatedAt' => time()];
        $l = read_json('reports.json'); $l[] = $r; write_json('reports.json', $l);
        return $r;
    }

    public static function review(string $id, array $in, string $specialist): ?array {         // UPDATE (specialist)
        $l = read_json('reports.json');
        foreach ($l as $i => $r) {
            if ($r['id'] !== $id) continue;
            if (in_array($in['status'] ?? '', self::STATUSES, true)) $r['status'] = $in['status'];
            if (in_array($in['urgency'] ?? '', self::URGENCY, true)) $r['urgency'] = $in['urgency'];
            $r['diagnosis'] = trim($in['diagnosis'] ?? ''); $r['prescription'] = trim($in['prescription'] ?? '');
            $r['reviewedBy'] = $specialist; $r['updatedAt'] = time();
            $l[$i] = $r; write_json('reports.json', $l);
            return $r;
        }
        return null;
    }

    public static function delete(string $id, ?string $onlyOwner = null): bool {               // DELETE
        $l = read_json('reports.json');
        foreach ($l as $i => $r) {
            if ($r['id'] !== $id) continue;
            if ($onlyOwner !== null && ($r['farmerId'] !== $onlyOwner || $r['status'] !== 'Pending')) return false;
            foreach ($r['photos'] as $p) delete_upload($p);
            array_splice($l, $i, 1); write_json('reports.json', $l);
            return true;
        }
        return false;
    }
}
