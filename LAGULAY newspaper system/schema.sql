CREATE TABLE school_publication_users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    is_admin TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

    CREATE TABLE articles (
        article_id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        content TEXT NOT NULL,
        author_id INT NOT NULL,
        is_active TINYINT(1) NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        image VARCHAR(255) NOT NULL,
        category_id INT,
        FOREIGN KEY (author_id) REFERENCES school_publication_users(user_id) ON DELETE CASCADE
        FOREIGN KEY (category_id) REFERENCES category(category_id) ON DELETE CASCADE
    );


CREATE TABLE notifications (
    notification_id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    notif_body VARCHAR(255) NOT NULL,
    FOREIGN KEY (sender_id) REFERENCES school_publication_users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES school_publication_users(user_id) ON DELETE CASCADE
);

CREATE TABLE shared_articles (
    collab_id INT AUTO_INCREMENT PRIMARY KEY,
    article_id INT NOT NULL,
    author_id INT NOT NULL,
    collab_author_id INT NOT NULL,
    for_edit TINYINT(1) NOT NULL DEFAULT 0,
    FOREIGN KEY (author_id) REFERENCES school_publication_users(user_id) ON DELETE CASCADE
    FOREIGN KEY (collab_author_id) REFERENCES school_publication_users(user_id) ON DELETE CASCADE
);


CREATE TABLE category (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_title VARCHAR(255) NOT NULL
);
