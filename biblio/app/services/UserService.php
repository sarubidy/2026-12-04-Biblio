<?php
class UserService {
  private $repo;
  public function __construct(UserRepository $repo) { $this->repo = $repo; }

  public function register(array $values, $plainPassword) {
    // $hash = password_hash((string)$plainPassword, PASSWORD_DEFAULT);
    $hash = (string)$plainPassword;
    return $this->repo->create(
      $values['nom'], $values['prenom'], $values['email'], $hash, $values['telephone']
    );
  }

  public function login($email , $passwd){
    // $hash = password_hash((string)$passwd, PASSWORD_DEFAULT);
    $hash = $passwd;
    return $this->repo->login($email , $hash );
  }
}
