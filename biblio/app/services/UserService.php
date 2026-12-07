<?php
class UserService {
  private $repo;

  public function __construct(UserRepository $repo) {
    $this->repo = $repo;
  }

  public function register(array $values, $plainPassword) {
    $hash = password_hash((string)$plainPassword, PASSWORD_DEFAULT);
    return $this->repo->create(
      $values['nom'],
      $values['prenom'],
      $values['email'],
      $hash,
      $values['telephone']
    );
  }

  public function login($email, $passwd) {
    $user = $this->repo->findByEmail((string)$email);
    if (!$user) {
      return null;
    }

    if (!password_verify((string)$passwd, (string)$user['password_hash'])) {
      return null;
    }

    return $user;
  }

  public function resetPassword($email, $telephone, $newPassword) {
    $user = $this->repo->findByEmailAndTelephone((string)$email, (string)$telephone);
    if (!$user) {
      return false;
    }

    $hash = password_hash((string)$newPassword, PASSWORD_DEFAULT);
    return $this->repo->updatePassword((int)$user['id'], $hash);
  }
}

