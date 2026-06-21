<?php
require_once PATH_BDD . '/BDD_manager.php';

class RoleModel
{
/*  -||------------------------------------------||-  */
/*   ||                 atribut                  ||-  */
/*  -||------------------------------------------||-  */
    private int $id;
    private string $nom_role;

/*  -||------------------------------------------||-  */
/*   ||               constructeur               ||-  */
/*  -||------------------------------------------||-  */
    public function __construct(int $id, string $nom_role)
    {
        $this->id = $id;
        $this->nom_role = $nom_role;
    }

/*  -||------------------------------------------||-  */
/*   ||             Getters et Setters           ||-  */
/*  -||------------------------------------------||-  */
/*   ||                 Getters:                 ||-  */
/*  -||------------------------------------------||-  */
    public function getId(): int { return $this->id; }
    public function getNomRole(): string { return $this->nom_role; }

/*  -||------------------------------------------||-  */
/*   ||                 Setter:                  ||-  */
/*  -||------------------------------------------||-  */
    public function setId(int $id): void { $this->id = $id; }
    public function setNomRole(string $n): void { $this->nom_role = $n; }

/*  -||------------------------------------------||-  */
/*   ||          fonction utilitaire +           ||-  */
/*   ||                 CRUD                     ||-  */
/*  -||------------------------------------------||-  */
    public static function GetAll(): array
    {
        return \BDD_manager::BDD_Request("SELECT * FROM roles", [], true);
    }

    public static function GetById(int $id): array
    {
        return \BDD_manager::BDD_Request("SELECT * FROM roles WHERE id = :id", ["id" => $id], false);
    }

    public static function Create(): array
    {
        $result = \BDD_manager::BDD_Request(
            "INSERT INTO roles (nom_role) VALUES (:nom_role)",
            [
                'nom_role' => $_POST['nom_role'] ?? ''
            ],
            false
        );
        return $result;
    }

    public static function Update(int $id): array
    {
        $result = \BDD_manager::BDD_Request(
            "UPDATE roles SET nom_role = :nom_role WHERE id = :id",
            [
                'nom_role' => $_POST['nom_role'] ?? '',
                'id' => $id
            ],
            false
        );
        return $result;
    }

    public static function Delete(int $id): array
    {
        return \BDD_manager::BDD_Request("DELETE FROM roles WHERE id = :id", ["id" => $id], false);
    }
/*  -||------------------------------------------||-  */
/*   ||                   ---                    ||-  */
/*  -||------------------------------------------||-  */
}