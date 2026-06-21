<?php
require_once PATH_BDD . '/BDD_manager.php';

class JeuModel
{
/*  -||------------------------------------------||-  */
/*   ||                 atribut                  ||-  */
/*  -||------------------------------------------||-  */
    private int $id;
    private string $nom;
    private string|null $visual;

/*  -||------------------------------------------||-  */
/*   ||               constructeur               ||-  */
/*  -||------------------------------------------||-  */
    public function __construct(int $id, string $nom, string|null $visual)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->visual = $visual;
    }

/*  -||------------------------------------------||-  */
/*   ||             Getters et Setters           ||-  */
/*  -||------------------------------------------||-  */
/*   ||                 Getters:                 ||-  */
/*  -||------------------------------------------||-  */
    public function getId(): int { return $this->id; }
    public function getNom(): string { return $this->nom; }
    public function getVisual(): string|null { return $this->visual; }

/*  -||------------------------------------------||-  */
/*   ||                 Setter:                  ||-  */
/*  -||------------------------------------------||-  */
    public function setId(int $id): void { $this->id = $id; }
    public function setNom(string $nom): void { $this->nom = $nom; }
    public function setVisual(string $v): void { $this->visual = $v; }
/*  -||------------------------------------------||-  */

/*   ||          fonction utilitaire +           ||-  */
/*   ||                 CRUD                     ||-  */
/*  -||------------------------------------------||-  */
    public static function GetAll(): array
    {
        return \BDD_manager::BDD_Request("SELECT * FROM jeux", [], true);
    }

    public static function GetById(int $id): array
    {
        return \BDD_manager::BDD_Request("SELECT * FROM jeux WHERE id = :id", ["id" => $id], false);
    }

    public static function Create(): array
    {
        $result = \BDD_manager::BDD_Request(
            "INSERT INTO jeux (nom, visual) VALUES (:nom, :visual)",
            [
                'nom' => $_POST['nom'],
                'visual' => $_POST['visual'] ?? NULL
            ],
            false
        );
        return $result;
    }

    public static function Update(int $id): array
    {
        $result = \BDD_manager::BDD_Request(
            "UPDATE jeux SET nom = :nom, visual = :visual WHERE id = :id",
            [
                'nom' => $_POST['nom'],
                'visual' => $_POST['visual'] ?? NULL,
                'id' => $id
            ],
            false
        );
        return $result;
    }

    public static function Delete(int $id): array
    {
        return \BDD_manager::BDD_Request("DELETE FROM jeux WHERE id = :id", ["id" => $id], false);
    }
/*  -||------------------------------------------||-  */
/*   ||                   ---                    ||-  */
/*  -||------------------------------------------||-  */
}