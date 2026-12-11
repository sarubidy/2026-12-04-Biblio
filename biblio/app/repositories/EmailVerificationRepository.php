<?php

/**
 * Jetons de vérification d'adresse e-mail.
 * Deux usages : vérification à l'inscription et confirmation d'un changement d'adresse.
 * Les jetons sont stockés hachés (SHA-256), expirent et ne servent qu'une fois.
 */
class EmailVerificationRepository
{
    public const PURPOSE_REGISTRATION = 'registration';
    public const PURPOSE_CHANGE = 'change';

    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function invalidateForMember(int $membreId, string $purpose): void
    {
        $stmt = $this->pdo->prepare("
            UPDATE email_verification
            SET used_at = datetime('now')
            WHERE id_membre = :membre AND purpose = :purpose AND used_at IS NULL
        ");
        $stmt->execute([':membre' => $membreId, ':purpose' => $purpose]);
    }

    public function createRequest(int $membreId, string $email, string $tokenHash, string $purpose, ?string $ip): void
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO email_verification (id_membre, email, token_hash, purpose, expires_at, created_at, ip)
            VALUES (:membre, :email, :token, :purpose, datetime('now', '+24 hours'), datetime('now'), :ip)
        ");
        $stmt->execute([
            ':membre' => $membreId,
            ':email' => strtolower($email),
            ':token' => $tokenHash,
            ':purpose' => $purpose,
            ':ip' => $ip,
        ]);
    }

    public function findValidByTokenHash(string $tokenHash): ?array
    {
        $stmt = $this->pdo->prepare("
            SELECT ev.*, m.email AS current_email
            FROM email_verification ev
            INNER JOIN membre m ON m.id = ev.id_membre
            WHERE ev.token_hash = :token
              AND ev.used_at IS NULL
              AND ev.expires_at > datetime('now')
              AND m.deleted_at IS NULL
            LIMIT 1
        ");
        $stmt->execute([':token' => $tokenHash]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function findPendingChangeForMember(int $membreId): ?array
    {
        $stmt = $this->pdo->prepare("
            SELECT ev.*
            FROM email_verification ev
            WHERE ev.id_membre = :membre
              AND ev.purpose = :purpose
              AND ev.used_at IS NULL
              AND ev.expires_at > datetime('now')
            ORDER BY ev.id DESC
            LIMIT 1
        ");
        $stmt->execute([':membre' => $membreId, ':purpose' => self::PURPOSE_CHANGE]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /** Une autre demande de changement vise-t-elle déjà cette adresse ? */
    public function pendingChangeExistsForOtherMember(string $email, int $excludeMemberId): bool
    {
        $stmt = $this->pdo->prepare("
            SELECT 1 FROM email_verification
            WHERE LOWER(email) = LOWER(:email)
              AND purpose = :purpose
              AND used_at IS NULL
              AND expires_at > datetime('now')
              AND id_membre <> :membre
            LIMIT 1
        ");
        $stmt->execute([
            ':email' => strtolower($email),
            ':purpose' => self::PURPOSE_CHANGE,
            ':membre' => $excludeMemberId,
        ]);
        return (bool) $stmt->fetchColumn();
    }

    public function markUsed(int $id): void
    {
        $stmt = $this->pdo->prepare("UPDATE email_verification SET used_at = datetime('now') WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }

    public function consume(int $id, int $membreId, string $purpose): void
    {
        $this->pdo->beginTransaction();
        try {
            $this->markUsed($id);
            $this->invalidateForMember($membreId, $purpose);
            $this->pdo->commit();
        } catch (\Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }
}
