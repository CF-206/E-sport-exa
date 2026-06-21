<?php
require_once PATH_BDD . '/BDD_manager.php';

class EquipeModel
{
/*  -||------------------------------------------||-  */
/*   ||                 atribut                  ||-  */
/*  -||------------------------------------------||-  */
    private int $id;
    private string $nom;
    private int|null $id_coach;

/*  -||------------------------------------------||-  */
/*   ||               constructeur               ||-  */
/*  -||------------------------------------------||-  */
    public function __construct(int $id, string $nom, int|null $id_coach)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->id_coach = $id_coach;
    }

/*  -||------------------------------------------||-  */
/*   ||             Getters et Setters           ||-  */
/*  -||------------------------------------------||-  */
/*   ||                 Getters:                 ||-  */
/*  -||------------------------------------------||-  */
    public function getId(): int { return $this->id; }
    public function getNom(): string { return $this->nom; }
    public function getIdCoach(): int|null { return $this->id_coach; }


/*  -||------------------------------------------||-  */
/*   ||                 Setter:                  ||-  */
/*  -||------------------------------------------||-  */
    public function setId(int $id): void { $this->id = $id; }
    public function setNom(string $nom): void { $this->nom = $nom; }
    public function setIdCoach(int $id_coach): void { $this->id_coach = $id_coach; }

/*  -||------------------------------------------||-  */
/*   ||          fonction utilitaire +           ||-  */
/*   ||                 CRUD                     ||-  */
/*  -||------------------------------------------||-  */
    public static function GetAll(): array
    {
        return \BDD_manager::BDD_Request("SELECT * FROM equipes", [], true);
    }

    public static function GetById(int $id): array
    {
        return \BDD_manager::BDD_Request("SELECT * FROM equipes WHERE id = :id", ["id" => $id], false);
    }

    public static function Create(): array
    {
        $result = \BDD_manager::BDD_Request(
            "INSERT INTO equipes (nom, id_coach) VALUES (:nom, :id_coach)",
            [
                'nom' => $_POST['nom'] ?? '',
                'id_coach' => $_POST['id_coach'] ?? NULL
            ],
            false
        );
        return $result;
    }

    public static function Update(int $id): array
    {
        $result = \BDD_manager::BDD_Request(
            "UPDATE equipes SET nom = :nom, id_coach = :id_coach WHERE id = :id",
            [
                'nom' => $_POST['nom'] ?? '',
                'id_coach' => $_POST['id_coach'] ?? NULL,
                'id' => $id
            ],
            false
        );
        return $result;
    }

    public static function Delete(int $id): array
    {
        return \BDD_manager::BDD_Request("DELETE FROM equipes WHERE id = :id", ["id" => $id], false);
    }
/*  -||------------------------------------------||-  */
/*   ||                   ---                    ||-  */
/*  -||------------------------------------------||-  */
}