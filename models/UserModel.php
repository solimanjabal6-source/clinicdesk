<?php
class UserModel extends Model {

    public function findByEmail(string $email): ?array {
        return $this->fetchOne("SELECT * FROM users WHERE email = ? AND is_active = 1", [$email]);
    }

    public function findById(int $id): ?array {
        return $this->fetchOne("SELECT * FROM users WHERE id = ?", [$id]);
    }

    public function getAll(string $role = ''): array {
        if ($role) {
            return $this->fetchAll("SELECT * FROM users WHERE role = ? ORDER BY created_at DESC", [$role]);
        }
        return $this->fetchAll("SELECT * FROM users ORDER BY role, created_at DESC");
    }

    public function create(array $data): int {
        $this->execute(
            "INSERT INTO users (name, email, password, role, phone) VALUES (?,?,?,?,?)",
            [$data['name'], $data['email'], password_hash($data['password'], PASSWORD_BCRYPT, ['cost'=>12]),
             $data['role'], $data['phone'] ?? null]
        );
        return (int)$this->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $fields = [];
        $params = [];
        foreach (['name','email','phone','is_active'] as $f) {
            if (isset($data[$f])) {
                $fields[] = "$f = ?";
                $params[] = $data[$f];
            }
        }
        if (!$fields) return false;
        $params[] = $id;
        return $this->execute("UPDATE users SET " . implode(', ', $fields) . " WHERE id = ?", $params);
    }

    public function updatePassword(int $id, string $password): bool {
        return $this->execute(
            "UPDATE users SET password = ? WHERE id = ?",
            [password_hash($password, PASSWORD_BCRYPT, ['cost'=>12]), $id]
        );
    }

    public function delete(int $id): bool {
        return $this->execute("UPDATE users SET is_active = 0 WHERE id = ?", [$id]);
    }

    public function countByRole(): array {
        return $this->fetchAll("SELECT role, COUNT(*) as total FROM users WHERE is_active=1 GROUP BY role");
    }

    public function verifyPassword(string $password, string $hash): bool {
        return password_verify($password, $hash);
    }
}
