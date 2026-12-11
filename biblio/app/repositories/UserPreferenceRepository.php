<?php

namespace App\Repositories;

use PDO;

class UserPreferenceRepository
{
    public function __construct(private PDO $db) {}

    public function get(int $memberId, string $key, string $default = ''): string
    {
        $stmt = $this->db->prepare('SELECT valeur FROM user_preference WHERE membre_id = :membre_id AND cle = :cle');
        $stmt->execute([':membre_id' => $memberId, ':cle' => $key]);
        $value = $stmt->fetchColumn();
        return $value === false ? $default : (string) $value;
    }

    public function save(int $memberId, string $key, string $value): void
    {
        $stmt = $this->db->prepare('
            INSERT INTO user_preference (membre_id, cle, valeur, date_modification)
            VALUES (:membre_id, :cle, :valeur, CURRENT_TIMESTAMP)
            ON CONFLICT(membre_id, cle) DO UPDATE
            SET valeur = excluded.valeur, date_modification = CURRENT_TIMESTAMP
        ');
        $stmt->execute([':membre_id' => $memberId, ':cle' => $key, ':valeur' => $value]);
    }
}
