<main>
    <form action="<?= PATH_DEF ?>/register" method="post">
        <span><?php if(isset($_SESSION['error']) && !empty($_SESSION['error']['GlobalMsg'])){echo $_SESSION['error']['GlobalMsg'];} ?> </span>
        <label for="nom">nom:</label>
        <input type="text" name="nom" id="nom" placeholder="Dubois" value="<?php if(isset($_SESSION['old_form_infos']['register']['nom'])){echo($_SESSION['old_form_infos']['register']['nom']);}?>">
        <span class="error"></span>
        <label for="prenom">prénom:</label> 
        <input type="text" name="prenom" id="prenom" placeholder="Alex" value="<?php if(isset($_SESSION['old_form_infos']['register']['prenom'])){echo $_SESSION['old_form_infos']['register']['prenom'];}?>">
        <span class="error"></span>
        <label for="email">email:</label>
        <input type="email" name="email" id="email" placeholder="ex:hello@gmail.com" value="<?php if(isset($_SESSION['old_form_infos']['register']['email'])){echo $_SESSION['old_form_infos']['register']['email'];}?>">
        <span class="error"></span>
        <label for="psedo">pseudo:</label>
        <input type="text" name="psedo" id="psedo" placeholder="the_king" value="<?php if(isset($_SESSION['old_form_infos']['register']['psedo'])){echo $_SESSION['old_form_infos']['register']['psedo'];} ?>">
        <span class="error"></span>
        <label for="mdp">mot de pass:</label>
        <input type="password" name="mdp" id="mdp" placeholder="HelloW@rlMdp1" value="<?php if(isset($_SESSION['old_form_infos']['register']['mdp'])){echo $_SESSION['old_form_infos']['register']['mdp'];} ?>">
        <span class="error"></span>
        <input type="submit" value="envoyer">
    </form>
</main>