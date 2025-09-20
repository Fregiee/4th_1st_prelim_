<?php  

require_once 'Database.php';
require_once 'User.php';
/**
 * Class for handling Article-related operations.
 * Inherits CRUD methods from the Database class.
 */
class Article extends Database {
    /**
     * Creates a new article.
     * @param string $title The article title.
     * @param string $content The article content.
     * @param int $author_id The ID of the author.
     * @return int The ID of the newly created article.
     */
    public function createArticle($title, $content, $author_id, $imageName, $category_id) {
    $sql = "INSERT INTO articles (title, content, author_id, image, is_active, category_id) 
            VALUES (?, ?, ?, ?, 0, ?)";
    return $this->executeNonQuery($sql, [$title, $content, $author_id, $imageName,$category_id]);
}


    /**
     * Retrieves articles from the database.
     * @param int|null $id The article ID to retrieve, or null for all articles.
     * @return array
     */
    public function getArticles($id = null) {
        if ($id) {
            $sql = "SELECT * FROM articles WHERE article_id = ?";
            return $this->executeQuerySingle($sql, [$id]);
        }
        $sql = "SELECT * FROM articles JOIN school_publication_users ON articles.author_id = school_publication_users.user_id ORDER BY articles.created_at DESC";
        return $this->executeQuery($sql);
    }

   public function getActiveArticles($id = null) {
    if ($id) {
        // ✅ Fetch single article with category info
        $sql = "SELECT a.*, c.category_title, u.*
                FROM articles a
                JOIN school_publication_users u ON a.author_id = u.user_id
                LEFT JOIN category c ON a.category_id = c.category_id
                WHERE a.article_id = ?";
        return $this->executeQuerySingle($sql, [$id]);
    }

    // ✅ Fetch all active articles with category info
    $sql = "SELECT a.*, c.category_title, u.*
            FROM articles a
            JOIN school_publication_users u ON a.author_id = u.user_id
            LEFT JOIN category c ON a.category_id = c.category_id
            WHERE a.is_active = 1
            ORDER BY a.created_at DESC";

    return $this->executeQuery($sql);
}


    public function getArticlesByUserID($user_id) {
        $sql = "SELECT * FROM articles 
                JOIN school_publication_users ON 
                articles.author_id = school_publication_users.user_id
                WHERE author_id = ? ORDER BY articles.created_at DESC";
        return $this->executeQuery($sql, [$user_id]);
    }
     public function getNotificationByUserID($user_id) {
        $sql = "SELECT * FROM notifications 
                JOIN school_publication_users ON 
                notifications.receiver_id = school_publication_users.user_id
                WHERE receiver_id = ? ORDER BY notifications.created_at DESC";
        return $this->executeQuery($sql, [$user_id]);
    }

    /**
     * Updates an article.
     * @param int $id The article ID to update.
     * @param string $title The new title.
     * @param string $content The new content.
     * @return int The number of affected rows.
     */
    public function updateArticle($id, $title, $content, $category_id) {
    $sql = "UPDATE articles 
            SET title = ?, content = ?, category_id = ? 
            WHERE article_id = ?";
    return $this->executeNonQuery($sql, [$title, $content, $category_id, $id]);
    }

    
    /**
     * Toggles the visibility (is_active status) of an article.
     * This operation is restricted to admin users only.
     * @param int $id The article ID to update.
     * @param bool $is_active The new visibility status.
     * @return int The number of affected rows.
     */
    public function updateArticleVisibility($id, $is_active) {
        $userModel = new User();
        if (!$userModel->isAdmin()) {
            return 0;
        }
        $sql = "UPDATE articles SET is_active = ? WHERE article_id = ?";
        return $this->executeNonQuery($sql, [(int)$is_active, $id]);
    }


    /**
     * Deletes an article.
     * @param int $id The article ID to delete.
     * @return int The number of affected rows.
     */
    public function deleteArticle($id) {
        $sql = "DELETE FROM articles WHERE article_id = ?";
        return $this->executeNonQuery($sql, [$id]);
    }

    /**
     * Inserts an edit request for an article into shared_articles.
     * @param int $article_id The ID of the article being shared.
     * @param int $collab_author_id The ID of the collaborator requesting edit access.
     * @return int The number of affected rows.
     */
    public function insertEditRequest($article_id, $collab_author_id) {
        // get the original article’s author_id
        $sql = "SELECT author_id FROM articles WHERE article_id = ?";
        $article = $this->executeQuerySingle($sql, [$article_id]);

        if (!$article) {
            return 0; // article not found
        }

        $author_id = $article['author_id'];

        $sql = "INSERT INTO shared_articles (article_id, author_id, collab_author_id, for_edit) 
                VALUES (?, ?, ?, 0)";
        return $this->executeNonQuery($sql, [$article_id, $author_id, $collab_author_id]);
    }

    public function getEditRequestByUserID($user_id) {
    $sql = "SELECT 
                shared_articles.collab_id,
                shared_articles.article_id,
                shared_articles.author_id,
                shared_articles.collab_author_id,
                shared_articles.for_edit,
                articles.title,
                articles.content,
                articles.image,
                articles.is_active,
                articles.created_at,
                u1.username AS author_name,
                u2.username AS collab_name
            FROM shared_articles
            JOIN articles ON shared_articles.article_id = articles.article_id
            JOIN school_publication_users u1 ON shared_articles.author_id = u1.user_id
            JOIN school_publication_users u2 ON shared_articles.collab_author_id = u2.user_id
            WHERE shared_articles.collab_author_id = ? 
              AND shared_articles.for_edit = 1
            ORDER BY articles.created_at DESC";

    return $this->executeQuery($sql, [$user_id]);
}

//catrgories
public function getCategoryTitleByArticleID($article_id) {
    $sql = "SELECT c.category_title 
            FROM articles a
            JOIN category c ON a.category_id = c.category_id
            WHERE a.article_id = ?";
    return $this->executeQuery($sql, [$article_id]);
}

    public function getAllCategories() {
    $sql = "SELECT * FROM category ORDER BY category_title ASC";
    return $this->executeQuery($sql);
}

}
?>