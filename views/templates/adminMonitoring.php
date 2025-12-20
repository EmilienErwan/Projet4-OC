<?php 
    /** 
     * Affichage de la partie admin : liste des articles avec vues commentaires et date
     */
    $dir = $_GET["dir"] ?? "asc";
    $nextDir = ($dir ==="asc") ?"desc":"asc";
    if ($dir === "asc") {
        $fleche = "\u{02C4}";
    } else {
        $fleche = "\u{02C5}";
    }
?>

<h2>Statistiques des articles</h2>
<div class="adminArticle">
    <div class="articleLine1">
        <div class="title"><a href="index.php?action=showStats&order=title&dir=<?= $nextDir ?>">Titre</a></div>
        <div class="view"><a href="index.php?action=showStats&order=view&dir=<?= $nextDir ?>">Vues</a></div>
        <div class="comment"><a href="index.php?action=showStats&order=comment&dir=<?= $nextDir ?>">Commentaires</a></div>
        <div class="date_creation"><a href="index.php?action=showStats&order=date_creation&dir=<?= $nextDir ?>">Créé le : <?= $fleche ?></a></div>
    </div>
    <?php for ($i=0; $i<count($article); $i++) { ?>
        <div class="articleLine1"> 
            <?php  $articleCom = new ArticleManager(); ?>
            <div class="title"><?= $article[$i]->getTitle() ?></div>
            <div class="view"><?= $article[$i]->getView() ?></div>
            <div class="comment"><?=  $articleCom->countComment($article[$i]->getId()) ?></div>
            <div class="date_creation"><?= $article[$i]->getDateCreation()->format("d/m/Y") ?></div>
       </div>
       <?php } ?>
</div>