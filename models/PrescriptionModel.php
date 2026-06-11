<?php
class PrescriptionModel extends Model {

    public function create(array $data): int {
        $this->execute(
            "INSERT INTO prescriptions (appointment_id, doctor_id, patient_id, diagnosis, medications, instructions, file_path)
             VALUES (?,?,?,?,?,?,?)",
            [$data['appointment_id'], $data['doctor_id'], $data['patient_id'],
             $data['diagnosis'], $data['medications'], $data['instructions'] ?? null,
             $data['file_path'] ?? null]
        );
        return (int)$this->lastInsertId();
    }

    public function findById(int $id): ?array {
        return $this->fetchOne("
            SELECT pr.*, 
                   p.name AS patient_name, p.email AS patient_email,
                   u.name AS doctor_name, s.name AS specialization,
                   a.appointment_date, a.appointment_time
            FROM prescriptions pr
            JOIN users p ON pr.patient_id = p.id
            JOIN doctors d ON pr.doctor_id = d.id
            JOIN users u ON d.user_id = u.id
            JOIN specializations s ON d.specialization_id = s.id
            JOIN appointments a ON pr.appointment_id = a.id
            WHERE pr.id = ?
        ", [$id]);
    }

    public function getByPatient(int $patientId): array {
        return $this->fetchAll("
            SELECT pr.*, u.name AS doctor_name, s.name AS specialization,
                   a.appointment_date
            FROM prescriptions pr
            JOIN doctors d ON pr.doctor_id = d.id
            JOIN users u ON d.user_id = u.id
            JOIN specializations s ON d.specialization_id = s.id
            JOIN appointments a ON pr.appointment_id = a.id
            WHERE pr.patient_id = ?
            ORDER BY pr.created_at DESC
        ", [$patientId]);
    }

    public function getByDoctor(int $doctorId): array {
        return $this->fetchAll("
            SELECT pr.*, p.name AS patient_name, a.appointment_date
            FROM prescriptions pr
            JOIN users p ON pr.patient_id = p.id
            JOIN appointments a ON pr.appointment_id = a.id
            WHERE pr.doctor_id = ?
            ORDER BY pr.created_at DESC
        ", [$doctorId]);
    }

    public function ownsFile(int $prescriptionId, int $patientId): bool {
        $r = $this->fetchOne(
            "SELECT id FROM prescriptions WHERE id=? AND patient_id=?",
            [$prescriptionId, $patientId]
        );
        return !empty($r);
    }

    public function count(): int {
        return (int)($this->fetchOne("SELECT COUNT(*) as c FROM prescriptions")['c'] ?? 0);
    }
}
