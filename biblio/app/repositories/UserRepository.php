<?php
class UserRepository {
  private $pdo;

  public function __construct(PDO $pdo) {
    $this->pdo = $pdo;
  }

  public function emailExists($email, $excludeId = null) {
    if ($excludeId !== null) {
      $st = $this->pdo->prepare("SELECT 1 FROM membre WHERE LOWER(email) = LOWER(?) AND id <> ? AND deleted_at IS NULL LIMIT 1");
      $st->execute([(string)$email, (int)$excludeId]);
    } else {
      $st = $this->pdo->prepare("SELECT 1 FROM membre WHERE LOWER(email) = LOWER(?) AND deleted_at IS NULL LIMIT 1");
      $st->execute([(string)$email]);
    }
    return (bool)$st->fetchColumn();
  }

  public function create($nom, $prenom, $email, $hash, $telephone, $roleId = 1, $emailVerifiedAt = null) {
    $st = $this->pdo->prepare("
      INSERT INTO membre (nom, prenoms, email, password_hash, telephone, role_id, email_verified_at)
      VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $st->execute([
      (string)$nom,
      (string)$prenom,
      strtolower((string)$email),
      (string)$hash,
      (string)$telephone,
      (int)$roleId,
      $emailVerifiedAt
    ]);
    return $this->pdo->lastInsertId();
  }

  public function findByEmail($email) {
    $st = $this->pdo->prepare("
      SELECT m.*, r.nom AS role
      FROM membre m
      LEFT JOIN roles r ON r.id = m.role_id
      WHERE LOWER(m.email) = LOWER(?) AND m.deleted_at IS NULL
      LIMIT 1
    ");
    $st->execute([(string)$email]);
    $user = $st->fetch(PDO::FETCH_ASSOC);
    return $user ?: null;
  }

  public function findByEmailAndTelephone($email, $telephone) {
    $st = $this->pdo->prepare("
      SELECT m.*, r.nom AS role
      FROM membre m
      LEFT JOIN roles r ON r.id = m.role_id
      WHERE LOWER(m.email) = LOWER(?) AND m.telephone = ? AND m.deleted_at IS NULL
      LIMIT 1
    ");
    $st->execute([(string)$email, (string)$telephone]);
    $user = $st->fetch(PDO::FETCH_ASSOC);
    return $user ?: null;
  }

  public function updatePassword($id, $hash) {
    $st = $this->pdo->prepare("UPDATE membre SET password_hash = ? WHERE id = ? AND deleted_at IS NULL");
    return $st->execute([(string)$hash, (int)$id]);
  }

  public function getRoles() {
    $st = $this->pdo->query("SELECT id, nom FROM roles ORDER BY id ASC");
    return $st->fetchAll(PDO::FETCH_ASSOC);
  }

  public function findAllWithRoles() {
    $st = $this->pdo->query("
      SELECT m.id, m.nom, m.prenoms, m.email, m.telephone, m.role_id, r.nom AS role
      FROM membre m
      LEFT JOIN roles r ON r.id = m.role_id
      WHERE m.deleted_at IS NULL
      ORDER BY m.id DESC
    ");
    return $st->fetchAll(PDO::FETCH_ASSOC);
  }

  /**
   * Liste filtrée / triée côté serveur.
   * $f : q (texte), role_id (int|null), sort (id|nom|prenoms|email|telephone|role), dir (ASC|DESC)
   */
  public function search(array $f = []) {
    $where = ["m.deleted_at IS NULL"];
    $params = [];

    $q = trim((string)($f['q'] ?? ''));
    if ($q !== '') {
      $params[':q'] = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q) . '%';
      $where[] = "(m.nom LIKE :q ESCAPE '\\' OR m.prenoms LIKE :q ESCAPE '\\' OR m.email LIKE :q ESCAPE '\\' OR m.telephone LIKE :q ESCAPE '\\')";
    }
    if (!empty($f['role_id'])) {
      $where[] = 'm.role_id = :role';
      $params[':role'] = (int)$f['role_id'];
    }

    $sortable = [
      'id' => 'm.id',
      'nom' => 'm.nom COLLATE NOCASE',
      'prenoms' => 'm.prenoms COLLATE NOCASE',
      'email' => 'm.email COLLATE NOCASE',
      'telephone' => 'm.telephone',
      'role' => 'r.nom',
    ];
    $orderBy = $sortable[$f['sort'] ?? 'id'] ?? $sortable['id'];
    $dir = strtoupper((string)($f['dir'] ?? 'DESC')) === 'ASC' ? 'ASC' : 'DESC';

    $sql = "
      SELECT m.id, m.nom, m.prenoms, m.email, m.telephone, m.role_id, r.nom AS role
      FROM membre m
      LEFT JOIN roles r ON r.id = m.role_id
      WHERE " . implode(' AND ', $where) . "
      ORDER BY $orderBy $dir, m.id DESC
    ";
    $st = $this->pdo->prepare($sql);
    $st->execute($params);
    return $st->fetchAll(PDO::FETCH_ASSOC);
  }

  public function findById($id) {
    $st = $this->pdo->prepare("
      SELECT m.*, r.nom AS role
      FROM membre m
      LEFT JOIN roles r ON r.id = m.role_id
      WHERE m.id = ? AND m.deleted_at IS NULL
      LIMIT 1
    ");
    $st->execute([(int)$id]);
    $user = $st->fetch(PDO::FETCH_ASSOC);
    return $user ?: null;
  }

  public function update($id, $nom, $prenom, $email, $telephone, $roleId) {
    $st = $this->pdo->prepare("
      UPDATE membre
      SET nom = ?, prenoms = ?, email = ?, telephone = ?, role_id = ?,
          email_verified_at = datetime('now')
      WHERE id = ? AND deleted_at IS NULL
    ");
    return $st->execute([
      (string)$nom,
      (string)$prenom,
      strtolower((string)$email),
      (string)$telephone,
      (int)$roleId,
      (int)$id
    ]);
  }

  public function updateProfile($id, $nom, $prenom, $telephone) {
    // L'email n'est pas modifié ici : un changement d'adresse doit être vérifié avant remplacement.
    $st = $this->pdo->prepare("
      UPDATE membre
      SET nom = ?, prenoms = ?, telephone = ?
      WHERE id = ? AND deleted_at IS NULL
    ");
    return $st->execute([
      (string)$nom,
      (string)$prenom,
      (string)$telephone,
      (int)$id
    ]);
  }

  /** Applique une nouvelle adresse e-mail après vérification du lien. */
  public function updateEmailVerified($id, $email) {
    $st = $this->pdo->prepare("
      UPDATE membre
      SET email = ?, email_verified_at = datetime('now')
      WHERE id = ? AND deleted_at IS NULL
    ");
    return $st->execute([strtolower((string)$email), (int)$id]);
  }

  public function markEmailVerified($id) {
    $st = $this->pdo->prepare("
      UPDATE membre SET email_verified_at = datetime('now')
      WHERE id = ? AND deleted_at IS NULL
    ");
    return $st->execute([(int)$id]);
  }

  public function delete($id) {
    // Suppression logique
    $st = $this->pdo->prepare("UPDATE membre SET deleted_at = datetime('now','localtime') WHERE id = ? AND deleted_at IS NULL");
    return $st->execute([(int)$id]);
  }

  public function hardDelete($id) {
    $st = $this->pdo->prepare("DELETE FROM membre WHERE id = ?");
    return $st->execute([(int)$id]);
  }

  public function countCommandesForMembre($id) {
    $st = $this->pdo->prepare("SELECT COUNT(*) FROM commande WHERE id_membre = ?");
    $st->execute([(int)$id]);
    return (int)$st->fetchColumn();
  }

  public function emailExistsExceptId($email, $id) {
    $st = $this->pdo->prepare("SELECT 1 FROM membre WHERE LOWER(email) = LOWER(?) AND id <> ? AND deleted_at IS NULL LIMIT 1");
    $st->execute([(string)$email, (int)$id]);
    return (bool)$st->fetchColumn();
  }
}
