<?php 
    /** 
     * Affichage de la partie admin : liste des articles avec un bouton "modifier" pour chacun. 
     * Et un formulaire pour ajouter un article. 
     */
?>

<h2>Statistiques des articles</h2>
<div class="adminArticle">
    <div class="articleLine1">
        <div class="title"><?= "titre" ?></div>
        <div class="view"><?= "nbVues" ?></div>
        <div class="comment"><?= "nbCommentaires" ?></div>
        <div class="date_creation"><?= "date création" ?></div>
    </div>
    <?php for ($i=0; $i<count($article); $i++) { if($i==0 || $i%2 == 0){?>
        <div class="articleLine1">
            <?php }else{ ?> <div class="articleLine2"></div> <?php } $articleCom = new ArticleManager(); ?>
            <div class="title"><?= $article[$i]->getTitle() ?></div>
            <div class="view"><?= $article[$i]->getView() ?></div>
        <div class="comment"><?=  $articleCom->countComment($article[$i]->getId()) ?></div>
            <div class="date_creation"><?= $article[$i]->getDateCreation()->format("d/m/Y") ?></div>
       </div>
    <?php } ?>
</div>