<?php
require_once PATH_BDD . '/BDD_manager.php';

class MatchModel
{
/*  -||------------------------------------------||-  */
/*   ||                 atribut                  ||-  */
/*  -||------------------------------------------||-  */
    private int $id;
    private int|null $id_events;
    private string $date;
    private int $id_equipe_1;
    private int $id_equipe_2;

/*  -||------------------------------------------||-  */
/*   ||               constructeur               ||-  */
/*  -||------------------------------------------||-  */
    public function __construct(int $id, int|null $id_events, string $date, int $id_equipe_1, int $id_equipe_2)
    {
        $this->id = $id;
        $this->id_events = $id_events;
        $this->date = $date;
        $this->id_equipe_1 = $id_equipe_1;
        $this->id_equipe_2 = $id_equipe_2;
    }

/*  -||------------------------------------------||-  */
/*   ||             Getters et Setters           ||-  */
/*  -||------------------------------------------||-  */
/*   ||                 Getters:                 ||-  */
/*  -||------------------------------------------||-  */
    public function getId(): int { return $this->id; }
    public function getIdEvents(): int|null { return $this->id_events; }
    public function getDate(): string { return $this->date; }
    public function getIdEquipe1(): int { return $this->id_equipe_1; }
    public function getIdEquipe2(): int { return $this->id_equipe_2; }

/*  -||------------------------------------------||-  */
/*   ||                 Setter:                  ||-  */
/*  -||------------------------------------------||-  */
    public function setId(int $id): void { $this->id = $id; }
    public function setIdEvents(int $id_events): void { $this->id_events = $id_events; }
    public function setDate(string $date): void { $this->date = $date; }
    public function setIdEquipe1(int $id): void { $this->id_equipe_1 = $id; }
    public function setIdEquipe2(int $id): void { $this->id_equipe_2 = $id; }

/*  -||------------------------------------------||-  */
/*   ||          fonction utilitaire +           ||-  */
/*   ||                 CRUD                     ||-  */
/*  -||------------------------------------------||-  */
    public static function GetMatchByFilter(array $option = [])
    {
        $sql = "SELECT * FROM match WHERE 1=1";
        $params = [];

        if (isset($option['id'])) {
            $sql .= " AND id = :id";
            $params['id'] = (int)$option['id'];
        }
        if (isset($option['id_events'])) {
            $sql .= " AND id_events = :id_events";
            $params['id_events'] = (int)$option['id_events'];
        }
        if (isset($option['id_equipe_1'])) {
            $sql .= " AND id_equipe_1 = :id_equipe_1";
            $params['id_equipe_1'] = (int)$option['id_equipe_1'];
        }
        if (isset($option['id_equipe_2'])) {
            $sql .= " AND id_equipe_2 = :id_equipe_2";
            $params['id_equipe_2'] = (int)$option['id_equipe_2'];
        }

        if (!empty($option['date'])) {
            $sql .= " AND date = :date";
            $params['date'] = $option['date'];
        } else {
            if (!empty($option['date_from'])) {
                $sql .= " AND date >= :date_from";
                $params['date_from'] = $option['date_from'];
            }
            if (!empty($option['date_to'])) {
                $sql .= " AND date <= :date_to";
                $params['date_to'] = $option['date_to'];
            }
        }

        // order_by (basic sanitize: allow letters, numbers, underscore and optional direction)
        if (!empty($option['order_by']) && preg_match('/^[a-z0-9_]+( (ASC|DESC))?$/i', $option['order_by'])) {
            $sql .= " ORDER BY " . $option['order_by'];
        } else {
            $sql .= " ORDER BY id DESC";
        }

        // limit / offset (integers only)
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

    public static function GetAll(): array
    {
        return \BDD_manager::BDD_Request("SELECT * FROM match", [], true);
    }

    public static function GetById(int $id): array
    {
        return \BDD_manager::BDD_Request("SELECT * FROM match WHERE id = :id", ["id" => $id], false);
    }

    public static function Create(): array
    {
        $result = \BDD_manager::BDD_Request(
            "INSERT INTO match (id_events, date, id_equipe_1, id_equipe_2) VALUES (:id_events, :date, :id_equipe_1, :id_equipe_2)",
            [
                'id_events' => $_POST['id_events'] ?? NULL,
                'date' => $_POST['date'],
                'id_equipe_1' => $_POST['id_equipe_1'],
                'id_equipe_2' => $_POST['id_equipe_2']
            ],
            false
        );
        return $result;
    }

    public static function Update(int $id): array
    {
        $result = \BDD_manager::BDD_Request(
            "UPDATE match SET id_events = :id_events, date = :date, id_equipe_1 = :id_equipe_1, id_equipe_2 = :id_equipe_2 WHERE id = :id",
            [
                'id_events' => $_POST['id_events'] ?? NULL,
                'date' => $_POST['date'],
                'id_equipe_1' => $_POST['id_equipe_1'],
                'id_equipe_2' => $_POST['id_equipe_2'],
                'id' => $id
            ],
            false
        );
        return $result;
    }

    public static function Delete(int $id): array
    {
        return \BDD_manager::BDD_Request("DELETE FROM match WHERE id = :id", ["id" => $id], false);
    }
/*  -||------------------------------------------||-  */
/*   ||                   ---                    ||-  */
/*  -||------------------------------------------||-  */
}