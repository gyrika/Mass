<?php

namespace App\Models;

class AuditLog extends BaseModel
{
    public function recent(int $limit = 20): array
    {
        $statement = $this->db->prepare('
            SELECT al.*, u.full_name
            FROM audit_logs al
            LEFT JOIN users u ON u.id = al.user_id
            ORDER BY al.id DESC
            LIMIT :limit
        ');
        $statement->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    public function create(array $data): void
    {
        $statement = $this->db->prepare('
            INSERT INTO audit_logs (user_id, action, entity_type, entity_id, description, ip_address, user_agent, old_values, new_values)
            VALUES (:user_id, :action, :entity_type, :entity_id, :description, :ip_address, :user_agent, :old_values, :new_values)
        ');
        $statement->execute($data);
    }
}
