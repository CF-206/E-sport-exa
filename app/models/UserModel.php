<?php
require_once PATH_BDD . '/BDD_manager.php';
session_start();
class UserModel
{
/*  -||------------------------------------------||-  */
/*   ||                 atribut                  ||-  */
/*  -||------------------------------------------||-  */
    private int $id;
    private string $nom;
    private string $prenom;
    private string $email;
    private string $psedo;
    private string $mdp;
    private int|null $id_role;
    private int|null $id_equipe;

/*  -||------------------------------------------||-  */
/*   ||               constructeur               ||-  */
/*  -||------------------------------------------||-  */
    public function __construct(int $id, int|null $id_role, string $nom, string $prenom, string $email, string $psedo, string $mdp, int|null $id_equipe)
    {
        $this->id = $id;
        $this->id_role = $id_role;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
        $this->psedo = $psedo;
        $this->mdp = $mdp;
        $this->id_equipe = $id_equipe;
    }

/*  -||------------------------------------------||-  */
/*   ||             Getters et Setters           ||-  */
/*  -||------------------------------------------||-  */
/*   ||                 Getters:                 ||-  */
/*  -||------------------------------------------||-  */
    public function getId(): int
    {
        return $this->id;
    }
    public function getNom(): string
    {
        return $this->nom;
    }
    public function getPrenom(): string
    {
        return $this->prenom;
    }
    public function getEmail(): string
    {
        return $this->email;
    }
    public function getPsedo(): string
    {
        return $this->psedo;
    }
    public function getMdp(): string
    {
        return $this->mdp;
    }
    public function getIdEquipe(): int | null
    {
        return $this->id_equipe;
    }
    public function getIdRole(): int | null
    {
        return $this->id_role;
    }
/*  -||------------------------------------------||-  */
/*   ||                 Setter:                  ||-  */
/*  -||------------------------------------------||-  */
    public function setId(int $id): void
    {
        $this->id = $id;
    }
    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }
    public function setPrenom(string $prenom): void
    {
        $this->prenom = $prenom;
    }
    public function setEmail(string $email): void
    {
        $this->email = $email;
    }
    public function setPsedo(string $psedo): void
    {
        $this->psedo = $psedo;
    }
    public function setMdp(string $mdp): void
    {
        $this->mdp = $mdp;
    }
    public function setIdEquipe(int $id_equipe): void
    {
        $this->id_equipe = $id_equipe;
    }
    public function setIdRole(int $id_role): void
    {
        $this->id_role = $id_role;
    }
/*  -||------------------------------------------||-  */
/*   ||          fonction utilitaire +           ||-  */
/*   ||                 CRUD                     ||-  */
/*  -||------------------------------------------||-  */

    public static function UserIsLogged(): bool
    {
        return isset($_SESSION['user']);
    }

    public static function Register(array $info) : bool
    {
        if (self::UserIsLogged() == false) {
            $chekexiste = \BDD_manager::BDD_Request('SELECT * FROM users WHERE email = :email OR psedo = :psedo',['email'=>$info['email'],'psedo'=>$info['psedo']],false);
            if(!$chekexiste['returnval']){
                $mdp =  password_hash($info['mdp'], PASSWORD_BCRYPT);
                $result = \BDD_manager::BDD_Request("INSERT INTO users (id_role, nom, prenom, email, psedo, mdp, id_equipe) VALUES (:id_role, :nom, :prenom, :email, :psedo, :mdp, :id_equipe)",
                [
                    'id_role' => $info['id_role'] ?? NULL,
                    'nom' => $info['nom'],
                    'prenom' => $info['prenom'],
                    'email' => $info['email'],
                    'psedo' => $info['psedo'],
                    'mdp' => $mdp,
                    'id_equipe' => $info['id_equipe'] ?? NULL,
                ],false);
    
                if ($result['success']) {
                    $lastid = (int) $result['returnval']['lastInsertId'];
                    $_SESSION['user'] = new UserModel($lastid,$_POST['id_role'] ?? NULL, $_POST['nom'],$_POST['prenom'],$_POST['email'],$_POST['psedo'],$mdp,$_POST['id_equipe'] ?? NULL);
                    return true;
                }else{
                    return false;
                }
            }else{
                return false;
            }
        }else{
            return false;
        }
    }

    public static function Login(array $info)
    {
        if(self::UserIsLogged() == false){
            if(!empty($info['identifiant']) && !empty($info['mdp'])){
                $result = \BDD_manager::BDD_Request(
                    "SELECT * FROM users WHERE psedo = :ident OR email = :ident limit 1",
                    ['ident'=>$info['identifiant']],
                    false
                );
                if($result["success"] == false || empty($result['returnval'])){
                    return false;
                }else{
                    $u=$result['returnval'];
                    if (password_verify($info['mdp'], $u['mdp'])) {
                        $_SESSION['user'] = new UserModel(
                            $u['id'],
                            $u['id_role'] ?? NULL,
                            $u['nom'],
                            $u['prenom'],
                            $u['email'],
                            $u['psedo'],
                            $u['mdp'],
                            $u['id_equipe'] ?? NULL
                        );
                    }else{
                        return false;
                    }
                }
            }
        }
    }

    public function Logout() : void
    {
        unset($_SESSION['user']);
        header('location:'.PATH_DEF.'/');
    }

    public function GetUser(int $id): array
    {
        $result = \BDD_manager::BDD_Request("SELECT * FROM users WHERE id = :id", ["id"=>$id], false);
        return $result;
    }

    public function UpdateUser()
    {
        $result = \BDD_manager::BDD_Request("UPDATE users SET nom = :nom, prenom = :prenom, email = :email, psedo = :psedo, mdp = :mdp, id_equipe = :id_equipe, id_role = :id_role WHERE id = :id",
        [
            "nom"=>$_SESSION["user"]->getNom(),
            "prenom"=>$_SESSION["user"]->getPrenom(),
            "email"=>$_SESSION["user"]->getEmail(),
            "psedo"=>$_SESSION["user"]->getPsedo(),
            "mdp"=>$_SESSION["user"]->getMdp(),
            "id_equipe"=>$_SESSION["user"]->getIdEquipe(),
            "id_role"=>$_SESSION["user"]->getIdRole(),
            "id"=>$_SESSION["user"]->getId()
        ],false);
        return $result;
    }

    public function DeleteUser(int $id): array
    {
        $result = \BDD_manager::BDD_Request("DELETE FROM users WHERE id = :id",["id"=>$id],false);
        return $result;
    }
/*  -||------------------------------------------||-  */
/*   ||                   ---                    ||-  */
/*  -||------------------------------------------||-  */
}
