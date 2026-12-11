<?php

use App\Services\AuthGuard;

class AuthController {

  public static function showRegister() {
    Flight::render('auth/register', [
      'values' => ['nom'=>'','prenom'=>'','email'=>'','telephone'=>''],
      'errors' => ['nom'=>'','prenom'=>'','email'=>'','password'=>'','confirm_password'=>'','telephone'=>''],
      'success' => false
    ]);
  }

  public static function validateRegisterAjax() {
    header('Content-Type: application/json; charset=utf-8');

    try {
      $pdo  = Flight::db();
      $repo = new UserRepository($pdo);

      $req = Flight::request();

      $input = [
        'nom' => $req->data->nom,
        'prenom' => $req->data->prenom,
        'email' => $req->data->email,
        'password' => $req->data->password,
        'confirm_password' => $req->data->confirm_password,
        'telephone' => $req->data->telephone,
      ];

      $res = Validator::validateRegister($input, $repo);

      Flight::json([
        'ok' => $res['ok'],
        'errors' => $res['errors'],
        'values' => $res['values'],
      ]);
    } catch (Throwable $e) {
      http_response_code(500);
      Flight::json([
        'ok' => false,
        'errors' => ['_global' => 'Erreur serveur lors de la validation.'],
        'values' => []
      ]);
    }
  }

  public static function postRegister() {
    $pdo  = Flight::db();
    $repo = new UserRepository($pdo);
    $svc  = new UserService($repo);

    $req = Flight::request();

    $input = [
      'nom' => $req->data->nom,
      'prenom' => $req->data->prenom,
      'email' => $req->data->email,
      'password' => $req->data->password,
      'confirm_password' => $req->data->confirm_password,
      'telephone' => $req->data->telephone,
    ];

    $res = Validator::validateRegister($input, $repo);

    if ($res['ok']) {
      $id = (int)$svc->register($res['values'], (string)$input['password']);

      // L'adresse n'est pas encore vérifiée : on envoie (simule) un lien de confirmation.
      try {
        self::issueVerification(
          $id,
          (string)$res['values']['email'],
          EmailVerificationRepository::PURPOSE_REGISTRATION
        );
      } catch (Throwable $e) {
        self::appendEmailLog('erreur inscription id=' . $id . ' : ' . $e->getMessage());
      }

      Flight::render('auth/register', [
        'values' => ['nom'=>'','prenom'=>'','email'=>'','telephone'=>''],
        'errors' => ['nom'=>'','prenom'=>'','email'=>'','password'=>'','confirm_password'=>'','telephone'=>''],
        'success' => true
      ]);
      return;
    }

    Flight::render('auth/register', [
      'values' => $res['values'],
      'errors' => $res['errors'],
      'success' => false
    ]);
  }

  // Nombre maximum de demandes par e-mail / IP sur une fenêtre de 15 minutes.
  private const RESET_MAX_PER_EMAIL = 3;
  private const RESET_MAX_PER_IP = 10;
  private const RESET_WINDOW_MINUTES = 15;
  private const RESET_TOKEN_TTL_MINUTES = 30;

  /** Écrit une ligne dans le journal des e-mails simulés (dossier misc/, ignoré par git). */
  private static function appendResetLog(string $message): void {
    $dir = __DIR__ . '/../../misc';
    if (!is_dir($dir)) {
      @mkdir($dir, 0775, true);
    }
    $line = '[' . date('Y-m-d H:i:s') . '] ' . $message . PHP_EOL;
    @file_put_contents($dir . '/password_resets.log', $line, FILE_APPEND);
  }

  /** Simule l'envoi de l'e-mail : le lien de réinitialisation est écrit dans le journal. */
  private static function sendResetLink(string $email, string $token): void {
    $link = BASE_URL . '/reset-password?token=' . urlencode($token);
    self::appendResetLog("destinataire={$email} lien={$link}");
  }

  /** Journal des e-mails de vérification (dossier misc/, ignoré par git). */
  private static function appendEmailLog(string $message): void {
    EmailVerificationService::appendLog($message);
  }

  /** Crée un jeton neuf et invalide les anciens du même type pour ce membre. */
  private static function issueVerification(int $membreId, string $email, string $purpose): void {
    EmailVerificationService::issue(Flight::db(), $membreId, $email, $purpose);
  }

  public static function showForgotPassword() {
    Flight::render('auth/forgot_password', [
      'values' => ['email' => ''],
      'errors' => ['email' => '', '_global' => ''],
      'success' => false
    ]);
  }

  public static function postForgotPassword() {
    $pdo  = Flight::db();
    $repo = new UserRepository($pdo);
    $resetRepo = new PasswordResetRepository($pdo);
    $req  = Flight::request();

    $email = strtolower(trim((string)($req->data->email ?? '')));
    $values = ['email' => $email];
    $errors = ['email' => '', '_global' => ''];

    if ($email === '') {
      $errors['email'] = "L'email est obligatoire.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $errors['email'] = "L'email n'est pas valide.";
    }

    if ($errors['email'] !== '') {
      Flight::render('auth/forgot_password', [
        'values' => $values,
        'errors' => $errors,
        'success' => false
      ]);
      return;
    }

    $ip = (string)($_SERVER['REMOTE_ADDR'] ?? 'inconnue');

    // Limite par adresse e-mail et par IP. En cas de dépassement, on ne crée pas de jeton
    // mais on affiche le même message générique (pas d'indice sur l'existence du compte).
    $limited = $resetRepo->countRecentByEmail($email, self::RESET_WINDOW_MINUTES) >= self::RESET_MAX_PER_EMAIL
      || $resetRepo->countRecentByIp($ip, self::RESET_WINDOW_MINUTES) >= self::RESET_MAX_PER_IP;

    if ($limited) {
      self::appendResetLog("limite atteinte email={$email} ip={$ip}");
    } else {
      $user = $repo->findByEmail($email);
      if ($user) {
        $token = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $token);
        $resetRepo->invalidateActiveForMember((int)$user['id']);
        $resetRepo->createRequest((int)$user['id'], $email, $tokenHash, $ip);
        self::sendResetLink($email, $token);
      } else {
        // Adresse inconnue : on enregistre quand même la demande pour la limite,
        // sans jeton, et on n'envoie rien.
        $resetRepo->createRequest(null, $email, null, $ip);
      }
    }

    Flight::render('auth/forgot_password', [
      'values' => ['email' => ''],
      'errors' => ['email' => '', '_global' => ''],
      'success' => true
    ]);
  }

  public static function showResetPassword() {
    $token = trim((string)(Flight::request()->query['token'] ?? ''));
    $valid = false;

    if ($token !== '' && preg_match('/^[a-f0-9]{64}$/i', $token)) {
      $resetRepo = new PasswordResetRepository(Flight::db());
      $valid = $resetRepo->findValidByTokenHash(hash('sha256', $token)) !== null;
    }

    Flight::render('auth/reset_password', [
      'token' => $token,
      'valid' => $valid,
      'errors' => ['password' => '', 'confirm_password' => '', '_global' => ''],
      'success' => false
    ]);
  }

  public static function postResetPassword() {
    $pdo = Flight::db();
    $resetRepo = new PasswordResetRepository($pdo);
    $userRepo = new UserRepository($pdo);
    $req = Flight::request();

    $token = trim((string)($req->data->token ?? ''));
    $password = (string)($req->data->password ?? '');
    $confirm = (string)($req->data->confirm_password ?? '');
    $errors = ['password' => '', 'confirm_password' => '', '_global' => ''];

    $request = null;
    if ($token !== '' && preg_match('/^[a-f0-9]{64}$/i', $token)) {
      $request = $resetRepo->findValidByTokenHash(hash('sha256', $token));
    }

    if (!$request) {
      Flight::render('auth/reset_password', [
        'token' => '',
        'valid' => false,
        'errors' => $errors,
        'success' => false
      ]);
      return;
    }

    if (strlen($password) < 8) {
      $errors['password'] = "Le nouveau mot de passe doit contenir au moins 8 caractères.";
    }
    if ($password !== $confirm) {
      $errors['confirm_password'] = "Les mots de passe ne correspondent pas.";
    }

    if ($errors['password'] !== '' || $errors['confirm_password'] !== '') {
      Flight::render('auth/reset_password', [
        'token' => $token,
        'valid' => true,
        'errors' => $errors,
        'success' => false
      ]);
      return;
    }

    $userRepo->updatePassword((int)$request['id_membre'], password_hash($password, PASSWORD_DEFAULT));
    $resetRepo->consume((int)$request['id'], (int)$request['id_membre']);
    self::appendResetLog("mot de passe réinitialisé email=" . $request['membre_email']);

    Flight::render('auth/reset_password', [
      'token' => '',
      'valid' => false,
      'errors' => $errors,
      'success' => true
    ]);
  }

  /** Page de résultat après clic sur un lien de vérification. */
  public static function verifyEmail() {
    $token = trim((string)(Flight::request()->query['token'] ?? ''));
    $repo = new EmailVerificationRepository(Flight::db());

    $row = null;
    if ($token !== '' && preg_match('/^[a-f0-9]{64}$/i', $token)) {
      $row = $repo->findValidByTokenHash(hash('sha256', $token));
    }

    if (!$row) {
      Flight::render('auth/verify_email', [
        'success' => false,
        'invalid' => true,
        'message' => 'Ce lien de vérification est invalide ou a expiré. Vous pouvez demander un nouveau lien.',
        'email' => '',
      ]);
      return;
    }

    $membreId = (int)$row['id_membre'];
    $purpose = (string)$row['purpose'];
    $userRepo = new UserRepository(Flight::db());

    try {
      if ($purpose === EmailVerificationRepository::PURPOSE_REGISTRATION) {
        $userRepo->markEmailVerified($membreId);
        $repo->consume((int)$row['id'], $membreId, $purpose);
        $message = 'Votre adresse e-mail est maintenant vérifiée. Vous pouvez vous connecter.';
      } elseif ($purpose === EmailVerificationRepository::PURPOSE_CHANGE) {
        $newEmail = strtolower(trim((string)$row['email']));

        if ($userRepo->emailExists($newEmail, $membreId)) {
          $repo->consume((int)$row['id'], $membreId, $purpose);
          Flight::render('auth/verify_email', [
            'success' => false,
            'invalid' => false,
            'message' => 'Cette adresse e-mail est déjà utilisée par un autre compte. Le changement n\'a pas été appliqué.',
            'email' => '',
          ]);
          return;
        }

        $userRepo->updateEmailVerified($membreId, $newEmail);
        $repo->consume((int)$row['id'], $membreId, $purpose);

        if (session_status() === PHP_SESSION_NONE) {
          session_start();
        }
        if (isset($_SESSION['user']['id']) && (int)$_SESSION['user']['id'] === $membreId) {
          $_SESSION['user']['email'] = $newEmail;
        }

        $message = 'Votre nouvelle adresse e-mail a été vérifiée et remplace maintenant l\'ancienne.';
      } else {
        $repo->consume((int)$row['id'], $membreId, $purpose);
        Flight::render('auth/verify_email', [
          'success' => false,
          'invalid' => true,
          'message' => 'Ce type de vérification est inconnu.',
          'email' => '',
        ]);
        return;
      }
    } catch (Throwable $e) {
      self::appendEmailLog('erreur verification id=' . $membreId . ' : ' . $e->getMessage());
      Flight::render('auth/verify_email', [
        'success' => false,
        'invalid' => false,
        'message' => 'Une erreur est survenue pendant la vérification. Veuillez réessayer.',
        'email' => '',
      ]);
      return;
    }

    Flight::render('auth/verify_email', [
      'success' => true,
      'invalid' => false,
      'message' => $message,
      'email' => (string)$row['email'],
    ]);
  }

  public static function showResendVerification() {
    $email = trim((string)(Flight::request()->query['email'] ?? ''));

    Flight::render('auth/resend_verification', [
      'values' => ['email' => $email],
      'errors' => ['email' => '', '_global' => ''],
      'success' => false,
    ]);
  }

  public static function postResendVerification() {
    $req = Flight::request();
    $email = strtolower(trim((string)($req->data->email ?? '')));
    $values = ['email' => $email];
    $errors = ['email' => '', '_global' => ''];

    if ($email === '') {
      $errors['email'] = "L'email est obligatoire.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $errors['email'] = "L'email n'est pas valide.";
    }

    if ($errors['email'] !== '') {
      Flight::render('auth/resend_verification', [
        'values' => $values,
        'errors' => $errors,
        'success' => false,
      ]);
      return;
    }

    $userRepo = new UserRepository(Flight::db());
    $user = $userRepo->findByEmail($email);

    // Même réponse que le compte existe ou non : pas d'énumération des adresses.
    if ($user && empty($user['email_verified_at'])) {
      try {
        self::issueVerification(
          (int)$user['id'],
          (string)$user['email'],
          EmailVerificationRepository::PURPOSE_REGISTRATION
        );
      } catch (Throwable $e) {
        self::appendEmailLog('erreur renvoi verification id=' . $user['id'] . ' : ' . $e->getMessage());
      }
    }

    Flight::render('auth/resend_verification', [
      'values' => ['email' => ''],
      'errors' => ['email' => '', '_global' => ''],
      'success' => true,
    ]);
  }

  /** Renvoie le lien de confirmation d'un changement d'adresse (utilisateur connecté). */
  public static function postResendChangeVerification() {
    AuthGuard::requireLogin();
    $user = AuthGuard::currentUser();
    $repo = new EmailVerificationRepository(Flight::db());
    $pending = $repo->findPendingChangeForMember((int)$user['id']);

    if ($pending) {
      try {
        self::issueVerification(
          (int)$user['id'],
          (string)$pending['email'],
          EmailVerificationRepository::PURPOSE_CHANGE
        );
      } catch (Throwable $e) {
        self::appendEmailLog('erreur renvoi changement id=' . $user['id'] . ' : ' . $e->getMessage());
      }
    }

    Flight::redirect(BASE_URL . '/profil');
  }
}
