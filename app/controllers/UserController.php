<?php
require_once PATH_APP . '/validator.php';
require_once PATH_MODELS.'/UserModel.php';
class UserController
{
    public function Login()
    {
        if(!\UserModel::UserIsLogged()){
            require_once PATH_VUES. '/login.php';
        }else{
            header('location:'.PATH_DEF.'/');
        }
    }
    public function Register()
    {
        if(!\UserModel::UserIsLogged()){
            require_once PATH_VUES. '/register.php';
        }else{
            header('location:'.PATH_DEF.'/');
        }
    }
    public function PostRegister(){
        $_SESSION['old_form_infos']['register'] = $_POST;
        $rules = [
            'nom' => ['required', 'min:2'],
            'prenom' => ['required', 'min:2'],
            'email' => ['required', 'email'],
            'psedo' => ['required', 'min:2'],
            'mdp' => ['required','min:8','securePassword']
        ];
        $validator = new \Validator($_POST);
        $validator->validate($rules);
        if($validator->isValid()){
            if(\UserModel::Register($validator->getSanitizedData())){
                header("Location:".PATH_DEF."/");
                exit();
            }else{
                $_SESSION['error'] = $validator->getResult();
                $_SESSION['error'] += ['GlobalMsg' => "une erreur est survenu"];
                header("Location:".PATH_DEF."/register");
                exit();
            }
        }else{
            $_SESSION['error'] = $validator->getResult();
            header("Location:".PATH_DEF."/register");
            exit();
        }
    }

    public function PostLogin(){

        $_SESSION['old_form_infos']['login'] = $_POST;
        $rules = [
            "identifiant" =>['required','min:2'],
            'mdp' => ['required','min:8','securePassword'],
        ];
        $validator = new \Validator($_POST);
        $validator->validate($rules);
        if($validator->isValid()){
            if(\UserModel::Login($validator->getSanitizedData())){
                var_dump("sucsses");
                header("Location:".PATH_DEF."/");
                exit();
            }else{
                $_SESSION['error'] = $validator->getResult();
                $_SESSION['error'] += ['GlobalMsg' => "identifiant ou mot de pass incorect"];
                header("Location:".PATH_DEF."/login");
                exit();
            }
        }else{
            $_SESSION['error'] = $validator->getResult();
            header("Location:".PATH_DEF."/login");
            exit();
        }
    }

    public function Logout() : void {
        unset($_SESSION['old_form_infos']);
        $_SESSION['user']->Logout();
    }
}