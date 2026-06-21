<?php
require_once PATH_MODELS.'/UserModel.php';
?>

<header>
    <h1><a href="<?= PATH_DEF.'/'?>">E-SPORT-EXA</a></h1>
    <nav>
        <ul>
            <?php if(!\UserModel::UserIsLogged()){?>
                <li><a href="<?= PATH_DEF.'/login'?>">Login</a></li>
                <li><a href="<?= PATH_DEF.'/register'?>">Register</a></li>
            <?php }else{?>
                <li><a href=""><img src="" alt="/"><p>psedo</p></a></li>
                <li><a href="<?= PATH_DEF.'/logout' ?>">logout</a></li>
            <?php } ?>
            <li><a href="<?= PATH_DEF.'/jeu'?>">Jeux</a></li>
            <li><a href="<?= PATH_DEF.'/match'?>">Match</a></li>
            <li><a href="<?= PATH_DEF.'/events'?>">Events</a></li>
        </ul>
    </nav>
</header>