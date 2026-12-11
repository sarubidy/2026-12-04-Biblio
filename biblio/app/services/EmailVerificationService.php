<?php

/**
 * Émission des liens de vérification d'adresse e-mail.
 * L'envoi est simulé : le lien est écrit dans misc/email_verifications.log (ignoré par git).
 */
class EmailVerificationService
{
    public static function appendLog(string $message): void
    {
        $dir = __DIR__ . '/../../misc';
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        $line = '[' . date('Y-m-d H:i:s') . '] ' . $message . PHP_EOL;
        @file_put_contents($dir . '/email_verifications.log', $line, FILE_APPEND);
    }

    public static function issue(PDO $pdo, int $membreId, string $email, string $purpose): void
    {
        $repo = new EmailVerificationRepository($pdo);
        $token = bin2hex(random_bytes(32));

        $repo->invalidateForMember($membreId, $purpose);
        $repo->createRequest(
            $membreId,
            strtolower(trim($email)),
            hash('sha256', $token),
            $purpose,
            (string)($_SERVER['REMOTE_ADDR'] ?? 'inconnue')
        );

        $link = BASE_URL . '/verify-email?token=' . urlencode($token);
        self::appendLog("objet={$purpose} destinataire={$email} lien={$link}");
    }
}
