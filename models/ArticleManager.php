<?php

/**
 * Classe qui gère les articles.
 */
class ArticleManager extends AbstractEntityManager 
{
    private bool $desc = true;
    function toggle(): void{
        $this->desc = !$this->desc;
    }
    function getDesc(): bool{
        return $this->desc;
    }
    public function addView(int $id){
        $sql = "UPDATE article SET view = view + 1 WHERE id = ?";
        $this->db->query($sql, [$id]);
    }
    /**
     * Compte le nombre de commentaires d'un article
     * @return int
     */
    public function countComment(int $id) : ?int
    {
        $sql = "SELECT COUNT(*) FROM comment WHERE id_article = ?";
        $count = $this->db->query($sql, [$id]);
        return $count->fetchColumn();
    }
    /**
     * Récupère tous les articles.
     * @return array : un tableau d'objets Article.
     */
    public function getAllArticles() : array
    {
        $sql = "SELECT * FROM article";
        $result = $this->db->query($sql);
        $articles = [];

        while ($article = $result->fetch()) {
            $articles[] = new Article($article);
        }
        return $articles;
    }
    /**
     * Récupère tous les articles trier par
     * @return array : un tableau d'objets Article.
     */
    public function getAllArticlesOrderBy(?string $order, string $dir) : array
    {
        if (!in_array($dir, ["asc","desc"])) {
            $dir = "asc";
        }
        $articles = [];
        $triArticles = [];
        if ($order === "comment") {
            $sql = "SELECT id FROM article";
            $result = $this->db->query($sql);
            while ($articlesATrier = $result->fetch()) {
                $triArticles[] = ["id" => $articlesATrier['id'], "comment" => self::countComment($articlesATrier["id"])];
            }
            usort($triArticles, function($a,$b) use ($dir){
                return $dir ==="asc" ? $a["comment"] <=> $b["comment"] : $b["comment"] <=> $a["comment"];
            });
            foreach ($triArticles as $data) {
                $articles[] = self::getArticleById($data["id"]);
            }
        }else{
            $sql = "SELECT * FROM article ORDER BY $order $dir";
            $result = $this->db->query($sql);

            while ($article = $result->fetch()) {
                $articles[] = new Article($article);
            }
        }
        return $articles;
    }
    
    /**
     * Récupère un article par son id.
     * @param int $id : l'id de l'article.
     * @return Article|null : un objet Article ou null si l'article n'existe pas.
     */
    public function getArticleById(int $id) : ?Article
    {
        $sql = "SELECT * FROM article WHERE id = :id";
        $result = $this->db->query($sql, ['id' => $id]);
        $article = $result->fetch();
        if ($article) {
            return new Article($article);
        }
        return null;
    }

    /**
     * Ajoute ou modifie un article.
     * On sait si l'article est un nouvel article car son id sera -1.
     * @param Article $article : l'article à ajouter ou modifier.
     * @return void
     */
    public function addOrUpdateArticle(Article $article) : void 
    {
        if ($article->getId() == -1) {
            $this->addArticle($article);
        } else {
            $this->updateArticle($article);
        }
    }

    /**
     * Ajoute un article.
     * @param Article $article : l'article à ajouter.
     * @return void
     */
    public function addArticle(Article $article) : void
    {
        $sql = "INSERT INTO article (id_user, title, content, view, date_creation) VALUES (:id_user, :title, :content, :view, NOW())";
        $this->db->query($sql, [
            'id_user' => $article->getIdUser(),
            'title' => $article->getTitle(),
            'content' => $article->getContent(),
            'view' => $article->getView()
        ]);
    }

    /**
     * Modifie un article.
     * @param Article $article : l'article à modifier.
     * @return void
     */
    public function updateArticle(Article $article) : void
    {
        $sql = "UPDATE article SET title = :title, content = :content, date_update = NOW() WHERE id = :id";
        $this->db->query($sql, [
            'title' => $article->getTitle(),
            'content' => $article->getContent(),
            'id' => $article->getId()
        ]);
    }

    /**
     * Supprime un article.
     * @param int $id : l'id de l'article à supprimer.
     * @return void
     */
    public function deleteArticle(int $id) : void
    {
        $sql = "DELETE FROM article WHERE id = :id";
        $this->db->query($sql, ['id' => $id]);
    }
}