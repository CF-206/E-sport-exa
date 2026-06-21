<?php
require_once PATH_BDD . '/BDD_manager.php';
class AbsenceModel
{
/*  -||------------------------------------------||-  */
/*   ||                 atribut                  ||-  */
/*  -||------------------------------------------||-  */    
    private int $id;
    private int $id_joueur;
    private int $id_match;

/*  -||------------------------------------------||-  */
/*   ||               constructeur               ||-  */
/*  -||------------------------------------------||-  */
    public function __construct(int $id, int $id_joueur, int $id_match)
    {
        $this->id = $id;
        $this->id_joueur = $id_joueur;
        $this->id_match = $id_match;
    }

/*  -||------------------------------------------||-  */
/*   ||             Getters et Setters           ||-  */
/*  -||------------------------------------------||-  */
/*   ||                 Getters:                 ||-  */
/*  -||------------------------------------------||-  */
    public function getId(): int { return $this->id; }
    public function getIdJoueur(): int { return $this->id_joueur; }
    public function getIdMatch(): int { return $this->id_match; }

/*  -||------------------------------------------||-  */
/*   ||                 Setter:                  ||-  */
/*  -||------------------------------------------||-  */
    public function setId(int $id): void { $this->id = $id; }
    public function setIdJoueur(int $id_joueur): void { $this->id_joueur = $id_joueur; }
    public function setIdMatch(int $id_match): void { $this->id_match = $id_match; }

/*  -||------------------------------------------||-  */
/*   ||          fonction utilitaire +           ||-  */
/*   ||                 CRUD                     ||-  */
/*  -||------------------------------------------||-  */    
    public static function GetAll(): array
    {
        return \BDD_manager::BDD_Request("SELECT * FROM absences", [], true);
    }

    public static function GetById(int $id): array
    {
        return \BDD_manager::BDD_Request("SELECT * FROM absences WHERE id = :id", ["id" => $id], false);
    }

    public static function Create(): array
    {
        $result = \BDD_manager::BDD_Request(
            "INSERT INTO absences (id_joueur, id_match) VALUES (:id_joueur, :id_match)",
            [
                'id_joueur' => $_POST['id_joueur'],
                'id_match' => $_POST['id_match']
            ],
            false
        );
        return $result;
    }

    public static function GetPlayerAbs(int $id) : array {
        $result = \BDD_manager::BDD_Request("SELECT * FROM absences WHERE id_joueur = :id", ["id" => $id], true);
        return $result;
    }

    public static function Update(int $id): array
    {
        $result = \BDD_manager::BDD_Request(
            "UPDATE absences SET id_joueur = :id_joueur, id_match = :id_match WHERE id = :id",
            [
                'id_joueur' => $_POST['id_joueur'],
                'id_match' => $_POST['id_match'],
                'id' => $id
            ],
            false
        );
        return $result;
    }

    public static function Delete(int $id): array
    {
        return \BDD_manager::BDD_Request("DELETE FROM absences WHERE id = :id", ["id" => $id], false);
    }
/*  -||------------------------------------------||-  */
/*   ||                   ---                    ||-  */
/*  -||------------------------------------------||-  */    
}