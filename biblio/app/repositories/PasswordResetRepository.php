<?php

/**
 * Gestion des jetons de réinitialisation de mot de passe.
 * Les jetons sont stockés hachés (SHA-256) et ont une durée de vie limitée.
 */
class PasswordResetRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /** Nombre de demandes récentes pour une adresse e-mail (toutes demandes confondues). */
    public function countRecentByEmail(string $email, int $minutes = 15): int
    {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) FROM password_reset
            WHERE email = :email
              AND created_at >= datetime('now', :offset)
        ");
        $stmt->execute([
            ':email' => strtolower($email),
            ':offset' => '-' . $minutes . ' minutes',
        ]);
        return (int) $stmt->fetchColumn();
    }

    /** Nombre de demandes récentes depuis une adresse IP. */
    public function countRecentByIp(string $ip, int $minutes = 15): int
    {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) FROM password_reset
            WHERE ip = :ip
              AND created_at >= datetime('now', :offset)
        ");
        $stmt->execute([
            ':ip' => $ip,
            ':offset' => '-' . $minutes . ' minutes',
        ]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Enregistre une demande. Le jeton (token_hash) peut être NULL pour une adresse inconnue :
     * on conserve tout de même la demande pour appliquer la limite sans révéler l'existence du compte.
     */
    public function createRequest(?int $membreId, string $email, ?string $tokenHash, ?string $ip): void
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO password_reset (id_membre, email, token_hash, expires_at, created_at, ip)
            VALUES (
                :membre,
                :email,
                :token,
                CASE WHEN :token2 IS NULL THEN NULL ELSE datetime('now', '+30 minutes') END,
                datetime('now'),
                :ip
            )
        ");
        $stmt->execute([
            ':membre' => $membreId,
            ':email' => strtolower($email),
            ':token' => $tokenHash,
            ':token2' => $tokenHash,
            ':ip' => $ip,
        ]);
    }

    /** Invalide les jetons encore actifs d'un membre (un seul jeton valide à la fois). */
    public function invalidateActiveForMember(int $membreId): void
    {
        $stmt = $this->pdo->prepare("
            UPDATE password_reset
            SET used_at = datetime('now')
            WHERE id_membre = :membre AND used_at IS NULL
        ");
        $stmt->execute([':membre' => $membreId]);
    }

    /** Retourne la demande valide (non utilisée, non expirée) correspondant à un hash de jeton. */
    public function findValidByTokenHash(string $tokenHash): ?array
    {
        $stmt = $this->pdo->prepare("
            SELECT pr.*, m.email AS membre_email
            FROM password_reset pr
            INNER JOIN membre m ON m.id = pr.id_membre
            WHERE pr.token_hash = :token
              AND pr.used_at IS NULL
              AND pr.expires_at IS NOT NULL
              AND pr.expires_at > datetime('now')
              AND m.deleted_at IS NULL
            LIMIT 1
        ");
        $stmt->execute([':token' => $tokenHash]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /** Marque un jeton comme utilisé (usage unique). */
    public function markUsed(int $id): void
    {
        $stmt = $this->pdo->prepare("UPDATE password_reset SET used_at = datetime('now') WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }

    /** Marque un jeton comme utilisé et invalide tous les autres jetons du membre. */
    public function consume(int $id, int $membreId): void
    {
        $this->pdo->beginTransaction();
        try {
            $this->markUsed($id);
            $this->invalidateActiveForMember($membreId);
            $this->pdo->commit();
        } catch (\Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }
}
