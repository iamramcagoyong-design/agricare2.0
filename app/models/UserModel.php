<?php
// MODEL: accounts and roles (data/users.json). Roles: farmer, specialist.
class UserModel {
    public static function all(): array { return read_json('users.json'); }

    // Email -> lowercase. Phone number -> digits (and +) only.
    public static function normalize(string $c): string {
        $c = trim($c);
        return str_contains($c, '@') ? strtolower($c) : preg_replace('/[^0-9+]/', '', $c);
    }
    public static function validContact(string $c): bool {
        return str_contains($c, '@') ? (bool)filter_var($c, FILTER_VALIDATE_EMAIL) : (bool)preg_match('/^\+?[0-9]{10,13}$/', $c);
    }
    public static function findByContact(string $c): ?array {
        $c = self::normalize($c);
        foreach (self::all() as $u) if ($u['contact'] === $c) return $u;
        return null;
    }
    public static function create(string $name, string $contact, string $password, string $role = 'farmer'): array {
        $users = self::all();
        $u = ['id' => bin2hex(random_bytes(6)), 'name' => $name, 'contact' => self::normalize($contact),
              'hash' => password_hash($password, PASSWORD_DEFAULT), 'role' => $role];
        $users[] = $u; write_json('users.json', $users);
        return $u;
    }
    public static function verify(string $contact, string $password): ?array {
        $u = self::findByContact($contact);
        return ($u && password_verify($password, $u['hash'])) ? $u : null;
    }
    public static function hasSpecialist(): bool { return (bool)array_filter(self::all(), fn($u) => $u['role'] === 'specialist'); }
}
