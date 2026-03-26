<?php

namespace App\Models;

class LoginHistory extends BaseModel
{
    public function recent(int $limit = 20): array
    {
        $statement = $this->db->prepare('
            SELECT lh.*, u.full_name
            FROM login_history lh
            LEFT JOIN users u ON u.id = lh.user_id
            ORDER BY lh.id DESC
            LIMIT :limit
        ');
        $statement->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    public function record(?int $userId, string $identifier, string $status, string $ip, string $userAgent): void
    {
        $statement = $this->db->prepare('
            INSERT INTO login_history (user_id, login_identifier, status, ip_address, user_agent)
            VALUES (:user_id, :login_identifier, :status, :ip_address, :user_agent)
        ');
        $statement->execute([
            'user_id' => $userId,
            'login_identifier' => $identifier,
            'status' => $status,
            'ip_address' => $ip,
            'user_agent' => $userAgent,
        ]);
    }
}
