<?php
// MODEL: disease catalog data and CRUD (data/diseases.json).
class DiseaseModel {
    const CATEGORIES = ['Fungal', 'Bacterial', 'Viral', 'Pest', 'Weather', 'Soil / Nutrient'];
    const CROPS = ['Rice', 'Corn / Maize', 'Cassava', 'Fruit Trees', 'Vegetables', 'Other'];
    const SEVERITY = ['High', 'Moderate', 'Low'];

    private static function lines($t): array { return array_values(array_filter(array_map('trim', explode("\n", (string)$t)))); }

    // Fills in fields that older records don't have, so old data keeps working.
    private static function normalize(array $d): array {
        if (!empty($d['image']) && str_starts_with($d['image'], '/uploads/')) $d['image'] = 'public' . $d['image'];
        if (empty($d['crop']) || !in_array($d['crop'], self::CROPS, true)) {
            $p = strtolower($d['plant'] ?? '');
            $d['crop'] = preg_match('/rice|palay/', $p) ? 'Rice' : (preg_match('/corn|maize/', $p) ? 'Corn / Maize'
                : (preg_match('/cassava|manihot/', $p) ? 'Cassava' : (preg_match('/mango|banana|citrus|coconut|papaya|durian|pomelo/', $p) ? 'Fruit Trees' : 'Vegetables')));
        }
        if (!in_array($d['severity'] ?? '', self::SEVERITY, true)) $d['severity'] = 'Moderate';
        foreach (['scientific', 'climate', 'vector'] as $k) $d[$k] = $d[$k] ?? '';
        return $d;
    }

    public static function all(): array { return array_map([self::class, 'normalize'], read_json('diseases.json')); }   // READ

    public static function validate(array $in): ?string {
        foreach (['name', 'plant', 'symptoms', 'cause'] as $f) if (trim($in[$f] ?? '') === '') return 'Please fill in all required fields';
        if (!in_array($in['category'] ?? '', self::CATEGORIES, true)) return 'Please choose a category';
        if (!in_array($in['crop'] ?? '', self::CROPS, true)) return 'Please choose a crop group';
        return in_array($in['severity'] ?? '', self::SEVERITY, true) ? null : 'Please choose a severity';
    }

    private static function fields(array $in): array {
        $o = [];
        foreach (['name', 'scientific', 'plant', 'crop', 'category', 'severity', 'climate', 'symptoms', 'cause', 'vector'] as $k) $o[$k] = trim($in[$k] ?? '');
        $o['prevention'] = self::lines($in['prevention'] ?? ''); $o['treatment'] = self::lines($in['treatment'] ?? '');
        return $o;
    }

    public static function create(array $in, ?string $image): array {                  // CREATE
        $list = self::all();
        $d = ['id' => (string)round(microtime(true) * 1000)] + self::fields($in) + ['image' => $image];
        $list[] = $d; write_json('diseases.json', $list);
        return $d;
    }

    public static function update(string $id, array $in, ?string $image, bool $removeImage): ?array {   // UPDATE
        $list = self::all();
        foreach ($list as $i => $d) {
            if ($d['id'] !== $id) continue;
            if ($image || $removeImage) { delete_upload($d['image'] ?? null); $d['image'] = $image; }
            $list[$i] = array_merge($d, self::fields($in));
            write_json('diseases.json', $list);
            return $list[$i];
        }
        return null;
    }

    public static function delete(string $id): bool {                                  // DELETE
        $list = self::all();
        foreach ($list as $i => $d) {
            if ($d['id'] !== $id) continue;
            delete_upload($d['image'] ?? null);
            array_splice($list, $i, 1); write_json('diseases.json', $list);
            return true;
        }
        return false;
    }
}
