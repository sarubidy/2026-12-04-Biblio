<?php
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
      $svc->register($res['values'], (string)$input['password']);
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

  public static function showForgotPassword() {
    Flight::render('auth/forgot_password', [
      'values' => ['email' => '', 'telephone' => ''],
      'errors' => ['email' => '', 'telephone' => '', 'password' => '', 'confirm_password' => '', '_global' => ''],
      'success' => false
    ]);
  }

  public static function postForgotPassword() {
    $pdo  = Flight::db();
    $repo = new UserRepository($pdo);
    $svc  = new UserService($repo);
    $req  = Flight::request();

    $email = trim((string)($req->data->email ?? ''));
    $telephone = Validator::normalizeTelephone($req->data->telephone ?? '');
    $password = (string)($req->data->password ?? '');
    $confirm = (string)($req->data->confirm_password ?? '');

    $errors = ['email' => '', 'telephone' => '', 'password' => '', 'confirm_password' => '', '_global' => ''];
    $values = ['email' => $email, 'telephone' => $telephone];

    if ($email === '') {
      $errors['email'] = "L'email est obligatoire.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $errors['email'] = "L'email n'est pas valide.";
    }

    if ($telephone === '' || strlen($telephone) < 8 || strlen($telephone) > 15 || !preg_match('/^[0-9]+$/', $telephone)) {
      $errors['telephone'] = "Le téléphone doit contenir entre 8 et 15 chiffres.";
    }

    if (strlen($password) < 8) {
      $errors['password'] = "Le mot de passe doit contenir au moins 8 caractères.";
    }

    if (strlen($confirm) < 8) {
      $errors['confirm_password'] = "Veuillez confirmer le mot de passe (min 8 caractères).";
    } elseif ($password !== $confirm) {
      $errors['confirm_password'] = "Les mots de passe ne correspondent pas.";
      if ($errors['password'] === '') $errors['password'] = "Vérifiez le mot de passe et sa confirmation.";
    }

    $hasError = false;
    foreach ($errors as $msg) {
      if ($msg !== '') { $hasError = true; break; }
    }

    if (!$hasError) {
      $ok = $svc->resetPassword($email, $telephone, $password);
      if ($ok) {
        Flight::render('auth/forgot_password', [
          'values' => ['email' => '', 'telephone' => ''],
          'errors' => ['email' => '', 'telephone' => '', 'password' => '', 'confirm_password' => '', '_global' => ''],
          'success' => true
        ]);
        return;
      }
      $errors['_global'] = "Aucun compte ne correspond à cet email et ce numéro de téléphone.";
    }

    Flight::render('auth/forgot_password', [
      'values' => $values,
      'errors' => $errors,
      'success' => false
    ]);
  }
}
