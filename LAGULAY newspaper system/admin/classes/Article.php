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
    public function createArticle($title, $content, $author_id) {
        $sql = "INSERT INTO articles (title, content, author_id, is_active) VALUES (?, ?, ?, 1)";
        return $this->executeNonQuery($sql, [$title, $content, $author_id]);
    }
    public function createNotification($sender_id, $receiver_id, $message) {
        $sql = "INSERT INTO notifications (sender_id, receiver_id, notif_body) VALUES (?, ?, ?)";
        return $this->executeNonQuery($sql, [$sender_id, $receiver_id, $message]);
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
        $sql = "SELECT * FROM articles 
                JOIN school_publication_users ON 
                articles.author_id = school_publication_users.user_id 
                ORDER BY articles.created_at DESC";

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
    public function getPendingArticles($id = null) {
        if ($id) {
            $sql = "SELECT * FROM articles WHERE article_id = ?";
            return $this->executeQuerySingle($sql, [$id]);
        }
        $sql = "SELECT * FROM articles 
                JOIN school_publication_users ON 
                articles.author_id = school_publication_users.user_id 
                WHERE is_active = 0 ORDER BY articles.created_at DESC";
                
        return $this->executeQuery($sql);
    }


    public function getArticlesByUserID($user_id) {
        $sql = "SELECT * FROM articles 
                JOIN school_publication_users ON 
                articles.author_id = school_publication_users.user_id
                WHERE author_id = ? ORDER BY articles.created_at DESC";
        return $this->executeQuery($sql, [$user_id]);
    }

    /**
     * Updates an article.
     * @param int $id The article ID to update.
     * @param string $title The new title.
     * @param string $content The new content.
     * @return int The number of affected rows.
     */
    public function updateArticle($id, $title, $content) {
        $sql = "UPDATE articles SET title = ?, content = ? WHERE article_id = ?";
        return $this->executeNonQuery($sql, [$title, $content, $id]);
    }
    
    /**
     * Toggles the visibility (is_active status) of an article.
     * This operation is restricted to admin users only.
     * @param int $id The article ID to update.
     * @param bool $is_active The new visibility status.
     * @return int The number of affected rows.
     */
    public function updateArticleVisibility($id, $is_active) {
        $sql = "UPDATE articles SET is_active = ? WHERE article_id = ?";
        return $this->executeNonQuery($sql, [$is_active, $id]);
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

    public function getEditRequest($id = null) {
        if ($id) {
            $sql = "SELECT * FROM shared_articles 
                    JOIN articles ON shared_articles.article_id = articles.article_id
                    JOIN school_publication_users ON shared_articles.collab_author_id = school_publication_users.user_id
                    WHERE shared_articles.collab_id = ?";
            return $this->executeQuerySingle($sql, [$id]);
        }

        $sql = "SELECT * FROM shared_articles 
                JOIN articles ON shared_articles.article_id = articles.article_id
                JOIN school_publication_users ON shared_articles.collab_author_id = school_publication_users.user_id
                WHERE shared_articles.for_edit = 0
                ORDER BY shared_articles.collab_id DESC";

        return $this->executeQuery($sql);
    }
    public function updateEditRequestStatus($collab_id, $status) {
    $sql = "UPDATE shared_articles SET for_edit = ? WHERE collab_id = ?";
    return $this->executeNonQuery($sql, [$status, $collab_id]);
    }

    public function deleteEditRequest($collab_id) {
        $sql = "DELETE FROM shared_articles WHERE collab_id = ?";
        return $this->executeNonQuery($sql, [$collab_id]);
    }
    public function getAllCategories() {
    $sql = "SELECT * FROM category ORDER BY category_title ASC";
    return $this->executeQuery($sql);
    }

    public function addCategory($category_title) {
        $sql = "INSERT INTO category (category_title) VALUES (?)";
        return $this->executeNonQuery($sql, [$category_title]);
    }

    public function deleteCategory($category_id) {
        $sql = "DELETE FROM category WHERE category_id = ?";
        return $this->executeNonQuery($sql, [$category_id]);
    }


}
?>