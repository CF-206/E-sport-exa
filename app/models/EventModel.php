<?php
require_once PATH_BDD . '/BDD_manager.php';

class Event
{
/*  -||------------------------------------------||-  */
/*   ||                 atribut                  ||-  */
/*  -||------------------------------------------||-  */
    private int $id;
    private string $nom;
    private string|null $visual;
    private int $id_jeu;
    private string $date_start;
    private string $date_end;

/*  -||------------------------------------------||-  */
/*   ||               constructeur               ||-  */
/*  -||------------------------------------------||-  */
    public function __construct(int $id, string $nom, string|null $visual, int $id_jeu, string $date_start, string $date_end)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->visual = $visual;
        $this->id_jeu = $id_jeu;
        $this->date_start = $date_start;
        $this->date_end = $date_end;
    }

/*  -||------------------------------------------||-  */
/*   ||             Getters et Setters           ||-  */
/*  -||------------------------------------------||-  */
/*   ||                 Getters:                 ||-  */
/*  -||------------------------------------------||-  */
    public function getId(): int { return $this->id; }
    public function getNom(): string { return $this->nom; }
    public function getVisual(): string|null { return $this->visual; }
    public function getIdJeu(): int { return $this->id_jeu; }
    public function getDateStart(): string { return $this->date_start; }
    public function getDateEnd(): string { return $this->date_end; }

/*  -||------------------------------------------||-  */
/*   ||                 Setter:                  ||-  */
/*  -||------------------------------------------||-  */
    public function setId(int $id): void { $this->id = $id; }
    public function setNom(string $nom): void { $this->nom = $nom; }
    public function setVisual(string $v): void { $this->visual = $v; }
    public function setIdJeu(int $id): void { $this->id_jeu = $id; }
    public function setDateStart(string $d): void { $this->date_start = $d; }
    public function setDateEnd(string $d): void { $this->date_end = $d; }

/*  -||------------------------------------------||-  */
/*   ||          fonction utilitaire +           ||-  */
/*   ||                 CRUD                     ||-  */
/*  -||------------------------------------------||-  */
    public static function GetAll(): array
    {
        return \BDD_manager::BDD_Request("SELECT * FROM events", [], true);
    }

    public static function GetEventByFilter(array $option = [])
    {
        $sql = "SELECT * FROM events WHERE 1=1";
        $params = [];

        if (isset($option['id'])) {
            $sql .= " AND id = :id";
            $params['id'] = (int)$option['id'];
        }
        if (!empty($option['nom'])) {
            $sql .= " AND nom ILIKE :nom";
            $params['nom'] = '%' . $option['nom'] . '%';
        }
        if (isset($option['id_jeu'])) {
            $sql .= " AND id_jeu = :id_jeu";
            $params['id_jeu'] = (int)$option['id_jeu'];
        }

        // exact date_start / date_end
        if (!empty($option['date_start'])) {
            $sql .= " AND date_start = :date_start";
            $params['date_start'] = $option['date_start'];
        }
        if (!empty($option['date_end'])) {
            $sql .= " AND date_end = :date_end";
            $params['date_end'] = $option['date_end'];
        }

        // range filters (date_start)
        if (!empty($option['date_from'])) {
            $sql .= " AND date_start >= :date_from";
            $params['date_from'] = $option['date_from'];
        }
        if (!empty($option['date_to'])) {
            $sql .= " AND date_start <= :date_to";
            $params['date_to'] = $option['date_to'];
        }

        // order_by sanitize (allow column and optional direction)
        if (!empty($option['order_by']) && preg_match('/^[a-z0-9_]+( (ASC|DESC))?$/i', $option['order_by'])) {
            $sql .= " ORDER BY " . $option['order_by'];
        } else {
            $sql .= " ORDER BY id DESC";
        }

        // limit / offset
        $fetchAll = true;
        if (isset($option['limit'])) {
            $limit = (int)$option['limit'];
            if ($limit > 0) {
                $sql .= " LIMIT " . $limit;
                if ($limit === 1) $fetchAll = false;
            }
        }
        if (isset($option['offset'])) {
            $sql .= " OFFSET " . (int)$option['offset'];
        }

        if (!empty($option['single'])) {
            $fetchAll = false;
        }

        return \BDD_manager::BDD_Request($sql, $params, $fetchAll);
    }


    public static function GetById(int $id): array
    {
        return \BDD_manager::BDD_Request("SELECT * FROM events WHERE id = :id", ["id" => $id], false);
    }

    public static function Create(): array
    {
        $result = \BDD_manager::BDD_Request(
            "INSERT INTO events (nom, visual, id_jeu, date_start, date_end) VALUES (:nom, :visual, :id_jeu, :date_start, :date_end)",
            [
                'nom' => $_POST['nom'],
                'visual' => $_POST['visual'],
                'id_jeu' => $_POST['id_jeu'],
                'date_start' => $_POST['date_start'],
                'date_end' => $_POST['date_end']
            ],
            false
        );
        return $result;
    }

    public static function Update(int $id): array
    {
        $result = \BDD_manager::BDD_Request(
            "UPDATE events SET nom = :nom, visual = :visual, id_jeu = :id_jeu, date_start = :date_start, date_end = :date_end WHERE id = :id",
            [
                'nom' => $_POST['nom'],
                'visual' => $_POST['visual'] ?? NULL,
                'id_jeu' => $_POST['id_jeu'],
                'date_start' => $_POST['date_start'],
                'date_end' => $_POST['date_end'],
                'id' => $id
            ],
            false
        );
        return $result;
    }

    public static function Delete(int $id): array
    {
        return \BDD_manager::BDD_Request("DELETE FROM events WHERE id = :id", ["id" => $id], false);
    }
/*  -||------------------------------------------||-  */
/*   ||                   ---                    ||-  */
/*  -||------------------------------------------||-  */
}