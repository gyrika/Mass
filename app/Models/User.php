<?php

namespace App\Models;

class User extends BaseModel
{
    public function findByUsernameOrEmail(string $identifier): ?array
    {
        $sql = 'SELECT u.*, r.name AS role_name, r.code AS role_code
                FROM users u
                INNER JOIN roles r ON r.id = u.role_id
                WHERE u.deleted_at IS NULL
                  AND u.is_active = 1
                  AND (u.username = :username_identifier OR u.email = :email_identifier)
                LIMIT 1';

        $statement = $this->db->prepare($sql);
        $statement->execute([
            'username_identifier' => $identifier,
            'email_identifier' => $identifier,
        ]);

        return $statement->fetch() ?: null;
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT u.*, r.name AS role_name, r.code AS role_code FROM users u INNER JOIN roles r ON r.id = u.role_id WHERE u.id = :id AND u.deleted_at IS NULL LIMIT 1');
        $statement->execute(['id' => $id]);
        return $statement->fetch() ?: null;
    }

    public function all(): array
    {
        $sql = 'SELECT u.id, u.role_id, u.full_name, u.username, u.email, u.last_login_at, u.is_active, u.created_at, r.name AS role_name
                FROM users u
                INNER JOIN roles r ON r.id = u.role_id
                WHERE u.deleted_at IS NULL
                ORDER BY u.id DESC';
        return $this->db->query($sql)->fetchAll();
    }

    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM users WHERE deleted_at IS NULL')->fetchColumn();
    }

    public function countActive(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM users WHERE deleted_at IS NULL AND is_active = 1')->fetchColumn();
    }

    public function create(array $data): int
    {
        $statement = $this->db->prepare('
            INSERT INTO users (role_id, full_name, username, email, phone, password_hash, is_active, created_by, updated_by)
            VALUES (:role_id, :full_name, :username, :email, :phone, :password_hash, :is_active, :created_by, :updated_by)
        ');
        $statement->execute($data);

        return (int) $this->db->lastInsertId();
    }

    public function updateRoleAndStatus(int $id, int $roleId, bool $active, int $updatedBy): void
    {
        $statement = $this->db->prepare('UPDATE users SET role_id = :role_id, is_active = :is_active, updated_by = :updated_by, updated_at = CURRENT_TIMESTAMP WHERE id = :id');
        $statement->execute([
            'id' => $id,
            'role_id' => $roleId,
            'is_active' => $active ? 1 : 0,
            'updated_by' => $updatedBy,
        ]);
    }
}
