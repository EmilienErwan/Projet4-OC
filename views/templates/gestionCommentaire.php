<?php 
    /** 
     * Affichage de la partie admin : liste des commentaires d'un article et le bouton pour supprimer
     */
?>

<h2>Statistiques des articles</h2>
<div class="adminArticle">
    <div class="articleLine1">
        <div class="pseudo"><a href="">Pseudo</a></div>
        <div class="content"><a href="">Commentaire</a></div>
        <div class="date_creation"><a href="">Créé le :</a></div>
    </div>
    <?php for ($i=0; $i<count($comments); $i++) {?>
        <div class="articleLine1">
            <div class="pseudo"><?= $comments[$i]->getPseudo() ?></div>
            <div class="content"><?= $comments[$i]->getContent() ?></div>
            <div class="date_creation"><?= $comments[$i]->getDateCreation()->format("d/m/Y") ?></div>
            <div><a class="submit" href="index.php?action=deleteComment&id=<?= $comments[$i]->getId() ?>" <?= Utils::askConfirmation("Êtes-vous sûr de vouloir supprimer ce commentaire ?") ?> >Supprimer</a></div>
       </div>
    <?php } ?>
</div>