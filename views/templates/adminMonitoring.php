<?php 
    /** 
     * Affichage de la partie admin : liste des articles avec un bouton "modifier" pour chacun. 
     * Et un formulaire pour ajouter un article. 
     */
?>

<h2>Statistiques des articles</h2>
<div class="adminArticle">
    <div class="articleLine1">
        <div class="title"><a href="index.php?action=showStats&order=title">Titre</a></div>
        <div class="view"><a href="index.php?action=showStats&order=view">Vues</a></div>
        <div class="comment"><a href="index.php?action=showStats&order=comment">Commentaires</a></div>
        <div class="date_creation"><a href="index.php?action=showStats&order=date_creation">Créé le :</a></div>
    </div>
    <?php for ($i=0; $i<count($article); $i++) { if ($i%2 == 0) {?>
        <div class="articleLine1">
            <?php }else{?> <div class="articleLine2"> <?php } $articleCom = new ArticleManager(); ?>
            <div class="title"><?= $article[$i]->getTitle() ?></div>
            <div class="view"><?= $article[$i]->getView() ?></div>
            <div class="comment"><?=  $articleCom->countComment($article[$i]->getId()) ?></div>
            <div class="date_creation"><?= $article[$i]->getDateCreation()->format("d/m/Y") ?></div>
       </div>
    <?php } ?>
</div>