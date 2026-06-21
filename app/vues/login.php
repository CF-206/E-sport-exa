<main>
    <form action="<?= PATH_DEF ?>/login" method="post">
        <span><?php if(isset($_SESSION['error']) && !empty($_SESSION['error']['GlobalMsg'])){echo $_SESSION['error']['GlobalMsg'];} ?> </span>
        <label for="identifiant">identifiant:</label>
        <input type="text" name="identifiant" id="identifiant" placeholder="email/pseudo" value="<?php if(isset($_SESSION['old_form_infos']['login']['identifiant'])){echo($_SESSION['old_form_infos']['login']['identifiant']);} ?>">
        <span class="error"><?php if(isset($_SESSION['error']) && !$_SESSION['error']['identifiant']['is_valid']){echo $_SESSION['error']['identifiant']['message'];} ?></span>
        <label for="mdp">mot de pass:</label>
        <input type="password" name="mdp" id="mdp" value="<?php if(isset($_SESSION['old_form_infos']['login']['mdp'])){echo($_SESSION['old_form_infos']['login']['mdp']);} ?>">
        <span class="error"><?php if(isset($_SESSION['error']) && !$_SESSION['error']['mdp']['is_valid']){echo $_SESSION['error']['mdp']['message'];} ?></span>
        <input type="submit" value="envoyer">
    </form>
</main>