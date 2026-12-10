<?php
class UserRepository {
  private $pdo;

  public function __construct(PDO $pdo) {
    $this->pdo = $pdo;
  }

  public function emailExists($email) {
    $st = $this->pdo->prepare("SELECT 1 FROM membre WHERE email = ? LIMIT 1");
    $st->execute([(string)$email]);
    return (bool)$st->fetchColumn();
  }

  public function create($nom, $prenom, $email, $hash, $telephone, $roleId = 1) {
    $st = $this->pdo->prepare("
      INSERT INTO membre (nom, prenoms, email, password_hash, telephone, role_id)
      VALUES (?, ?, ?, ?, ?, ?)
    ");
    $st->execute([
      (string)$nom,
      (string)$prenom,
      (string)$email,
      (string)$hash,
      (string)$telephone,
      (int)$roleId
    ]);
    return $this->pdo->lastInsertId();
  }

  public function findByEmail($email) {
    $st = $this->pdo->prepare("
      SELECT m.*, r.nom AS role
      FROM membre m
      LEFT JOIN roles r ON r.id = m.role_id
      WHERE m.email = ?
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
      WHERE m.email = ? AND m.telephone = ?
      LIMIT 1
    ");
    $st->execute([(string)$email, (string)$telephone]);
    $user = $st->fetch(PDO::FETCH_ASSOC);
    return $user ?: null;
  }

  public function updatePassword($id, $hash) {
    $st = $this->pdo->prepare("UPDATE membre SET password_hash = ? WHERE id = ?");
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
      ORDER BY m.id DESC
    ");
    return $st->fetchAll(PDO::FETCH_ASSOC);
  }

  /**
   * Liste filtrée / triée côté serveur.
   * $f : q (texte), role_id (int|null), sort (id|nom|prenoms|email|telephone|role), dir (ASC|DESC)
   */
  public function search(array $f = []) {
    $where = [];
    $params = [];

    $q = trim((string)($f['q'] ?? ''));
    if ($q !== '') {
      // % et _ saisis par l'utilisateur sont cherchés littéralement
      $params[':q'] = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q) . '%';
      $where[] = "(m.nom LIKE :q ESCAPE '\\' OR m.prenoms LIKE :q ESCAPE '\\' OR m.email LIKE :q ESCAPE '\\' OR m.telephone LIKE :q ESCAPE '\\')";
    }
    if (!empty($f['role_id'])) {
      $where[] = 'm.role_id = :role';
      $params[':role'] = (int)$f['role_id'];
    }

    // Colonnes de tri autorisées uniquement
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
      " . ($where ? 'WHERE ' . implode(' AND ', $where) : '') . "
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
      WHERE m.id = ?
      LIMIT 1
    ");
    $st->execute([(int)$id]);
    $user = $st->fetch(PDO::FETCH_ASSOC);
    return $user ?: null;
  }

  public function update($id, $nom, $prenom, $email, $telephone, $roleId) {
    $st = $this->pdo->prepare("
      UPDATE membre
      SET nom = ?, prenoms = ?, email = ?, telephone = ?, role_id = ?
      WHERE id = ?
    ");
    return $st->execute([
      (string)$nom,
      (string)$prenom,
      (string)$email,
      (string)$telephone,
      (int)$roleId,
      (int)$id
    ]);
  }

  public function delete($id) {
    $st = $this->pdo->prepare("DELETE FROM membre WHERE id = ?");
    return $st->execute([(int)$id]);
  }

  public function emailExistsExceptId($email, $id) {
    $st = $this->pdo->prepare("SELECT 1 FROM membre WHERE email = ? AND id <> ? LIMIT 1");
    $st->execute([(string)$email, (int)$id]);
    return (bool)$st->fetchColumn();
  }
}