<?php
class AppointmentModel extends Model {

    public function getAll(array $filters = []): array {
        $where = ['1=1'];
        $params = [];
        if (!empty($filters['status'])) {
            $where[] = 'a.status = ?'; $params[] = $filters['status'];
        }
        if (!empty($filters['doctor_id'])) {
            $where[] = 'd.id = ?'; $params[] = $filters['doctor_id'];
        }
        if (!empty($filters['patient_id'])) {
            $where[] = 'a.patient_id = ?'; $params[] = $filters['patient_id'];
        }
        if (!empty($filters['date'])) {
            $where[] = 'a.appointment_date = ?'; $params[] = $filters['date'];
        }
        $sql = "SELECT a.*, 
                       p.name AS patient_name, p.phone AS patient_phone,
                       u.name AS doctor_name, s.name AS specialization,
                       d.id AS doctor_id
                FROM appointments a
                JOIN users p ON a.patient_id = p.id
                JOIN doctors d ON a.doctor_id = d.id
                JOIN users u ON d.user_id = u.id
                JOIN specializations s ON d.specialization_id = s.id
                WHERE " . implode(' AND ', $where) . "
                ORDER BY a.appointment_date DESC, a.appointment_time DESC";
        return $this->fetchAll($sql, $params);
    }

    public function findById(int $id): ?array {
        return $this->fetchOne("
            SELECT a.*, 
                   p.name AS patient_name, p.phone AS patient_phone, p.email AS patient_email,
                   u.name AS doctor_name, s.name AS specialization,
                   d.id AS doctor_id, d.consultation_fee
            FROM appointments a
            JOIN users p ON a.patient_id = p.id
            JOIN doctors d ON a.doctor_id = d.id
            JOIN users u ON d.user_id = u.id
            JOIN specializations s ON d.specialization_id = s.id
            WHERE a.id = ?
        ", [$id]);
    }

    public function create(array $data): int {
        $this->execute(
            "INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, reason)
             VALUES (?,?,?,?,?)",
            [$data['patient_id'], $data['doctor_id'], $data['appointment_date'],
             $data['appointment_time'], $data['reason'] ?? null]
        );
        return (int)$this->lastInsertId();
    }

    public function updateStatus(int $id, string $status, string $notes = ''): bool {
        return $this->execute(
            "UPDATE appointments SET status=?, notes=? WHERE id=?",
            [$status, $notes, $id]
        );
    }

    public function countByStatus(): array {
        return $this->fetchAll("SELECT status, COUNT(*) as total FROM appointments GROUP BY status");
    }

    public function getStats(string $period = 'month'): array {
        $interval = ($period === 'week') ? '7 DAY' : '30 DAY';
        return $this->fetchAll(
            "SELECT DATE(appointment_date) as date, COUNT(*) as total
             FROM appointments WHERE appointment_date >= DATE_SUB(CURDATE(), INTERVAL $interval)
             GROUP BY DATE(appointment_date) ORDER BY date"
        );
    }

    public function isSlotTaken(int $doctorId, string $date, string $time, int $excludeId = 0): bool {
        $result = $this->fetchOne(
            "SELECT id FROM appointments WHERE doctor_id=? AND appointment_date=? AND appointment_time=?
             AND status != 'cancelled' AND id != ?",
            [$doctorId, $date, $time, $excludeId]
        );
        return !empty($result);
    }

    public function exportCsv(array $filters = []): array {
        return $this->getAll($filters);
    }
}
