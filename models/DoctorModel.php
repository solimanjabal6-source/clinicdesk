<?php
class DoctorModel extends Model {

    public function getAll(): array {
        return $this->fetchAll("
            SELECT d.*, u.name, u.email, u.phone, u.avatar, u.is_active,
                   s.name AS specialization
            FROM doctors d
            JOIN users u ON d.user_id = u.id
            JOIN specializations s ON d.specialization_id = s.id
            ORDER BY u.name
        ");
    }

    public function findById(int $doctorId): ?array {
        return $this->fetchOne("
            SELECT d.*, u.name, u.email, u.phone, u.avatar,
                   s.name AS specialization
            FROM doctors d
            JOIN users u ON d.user_id = u.id
            JOIN specializations s ON d.specialization_id = s.id
            WHERE d.id = ?
        ", [$doctorId]);
    }

    public function findByUserId(int $userId): ?array {
        return $this->fetchOne("
            SELECT d.*, u.name, u.email, u.phone, u.avatar,
                   s.name AS specialization
            FROM doctors d
            JOIN users u ON d.user_id = u.id
            JOIN specializations s ON d.specialization_id = s.id
            WHERE d.user_id = ?
        ", [$userId]);
    }

    public function create(int $userId, array $data): int {
        $this->execute(
            "INSERT INTO doctors (user_id, specialization_id, license_number, bio, consultation_fee, available_days, start_time, end_time)
             VALUES (?,?,?,?,?,?,?,?)",
            [$userId, $data['specialization_id'], $data['license_number'] ?? null,
             $data['bio'] ?? null, $data['consultation_fee'] ?? 0,
             $data['available_days'] ?? 'Mon,Tue,Wed,Thu,Fri',
             $data['start_time'] ?? '09:00:00', $data['end_time'] ?? '17:00:00']
        );
        return (int)$this->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        return $this->execute(
            "UPDATE doctors SET specialization_id=?, bio=?, consultation_fee=?,
             available_days=?, start_time=?, end_time=? WHERE id=?",
            [$data['specialization_id'], $data['bio'] ?? null, $data['consultation_fee'] ?? 0,
             $data['available_days'] ?? 'Mon,Tue,Wed,Thu,Fri',
             $data['start_time'] ?? '09:00:00', $data['end_time'] ?? '17:00:00', $id]
        );
    }

    public function count(): int {
        return (int)($this->fetchOne("SELECT COUNT(*) as c FROM doctors")['c'] ?? 0);
    }

    public function getSpecializations(): array {
        return $this->fetchAll("SELECT * FROM specializations ORDER BY name");
    }
}
