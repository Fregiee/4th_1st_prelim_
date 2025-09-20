<?php  
require_once '../classloader.php';

if (isset($_POST['insertNewUserBtn'])) {
	$username = htmlspecialchars(trim($_POST['username']));
	$email = htmlspecialchars(trim($_POST['email']));
	$password = trim($_POST['password']);
	$confirm_password = trim($_POST['confirm_password']);

	if (!empty($username) && !empty($email) && !empty($password) && !empty($confirm_password)) {

		if ($password == $confirm_password) {

			if (!$userObj->usernameExists($username)) {

				if ($userObj->registerUser($username, $email, $password)) {
					header("Location: ../login.php");
				}

				else {
					$_SESSION['message'] = "An error occured with the query!";
					$_SESSION['status'] = '400';
					header("Location: ../register.php");
				}
			}

			else {
				$_SESSION['message'] = $username . " as username is already taken";
				$_SESSION['status'] = '400';
				header("Location: ../register.php");
			}
		}
		else {
			$_SESSION['message'] = "Please make sure both passwords are equal";
			$_SESSION['status'] = '400';
			header("Location: ../register.php");
		}
	}
	else {
		$_SESSION['message'] = "Please make sure there are no empty input fields";
		$_SESSION['status'] = '400';
		header("Location: ../register.php");
	}
}

if (isset($_POST['loginUserBtn'])) {
	$email = trim($_POST['email']);
	$password = trim($_POST['password']);

	if (!empty($email) && !empty($password)) {

		if ($userObj->loginUser($email, $password)) {
			header("Location: ../index.php");
		}
		else {
			$_SESSION['message'] = "Username/password invalid";
			$_SESSION['status'] = "400";
			header("Location: ../login.php");
		}
	}

	else {
		$_SESSION['message'] = "Please make sure there are no empty input fields";
		$_SESSION['status'] = '400';
		header("Location: ../login.php");
	}

}

if (isset($_GET['logoutUserBtn'])) {
	$userObj->logout();
	header("Location: ../index.php");
}

if (isset($_POST['insertAdminArticleBtn'])) {
	$title = $_POST['title'];
	$description = $_POST['description'];
	$author_id = $_SESSION['user_id'];
	if ($articleObj->createArticle($title, $description, $author_id)) {
		header("Location: ../index.php");
	}

}

if (isset($_POST['editArticleBtn'])) {
	$title = $_POST['title'];
	$description = $_POST['description'];
	$article_id = $_POST['article_id'];
	if ($articleObj->updateArticle($article_id, $title, $description)) {
		header("Location: ../articles_submitted.php");
	}
}

if (isset($_POST['deleteArticleBtn'])) {
	 $article_id = $_POST['article_id'];

    // 1. Get article details first (so you know the user who owns it)
    $article = $articleObj->getArticles($article_id);
    $receiver_id = $article['author_id']; // the owner of the article
    $sender_id = $_SESSION['user_id'];   // the admin deleting it
	$message = "Your article titled '{$article['title']}' was deleted by an admin.";

    // 2. Delete the article
    if ($articleObj->deleteArticle($article_id)) {
        // 3. Insert a notification
        $articleObj->createNotification($sender_id, $receiver_id, $message);

        // 4. Redirect
        header("Location: ../index.php?msg=deleted");
        exit();
    }
}

if (isset($_POST['updateArticleVisibility'])) {

	$article_id = $_POST['article_id'];
	$status = $_POST['status'];
	echo $articleObj->updateArticleVisibility($article_id,$status);
}

if (isset($_POST['approveEditBtn'])) {
    $collab_id = $_POST['collab_id'];
    // Update the edit request as approved (for_edit = 1)
    $articleObj->updateEditRequestStatus($collab_id, 1);
    header("Location: ../index.php");
    exit();
}

if (isset($_POST['denyEditBtn'])) {
    $collab_id = $_POST['collab_id'];
    // Delete the request if denied
    $articleObj->deleteEditRequest($collab_id);
    header("Location: ../index.php");
    exit();
}

if (isset($_POST['addCategoryBtn'])) {
    $category_title = trim($_POST['category_title']);
    if (!empty($category_title)) {
        if ($articleObj->addCategory($category_title)) {
            header("Location: ../add_new_categories.php");
            exit;
        } else {
            die("Error: Failed to add category.");
        }
    } else {
        die("Error: Category title cannot be empty.");
    }
}

// ✅ DELETE Category
if (isset($_POST['deleteCategoryBtn'])) {
    $category_id = $_POST['category_id'];
    if ($articleObj->deleteCategory($category_id)) {
        header("Location: ../add_new_categories.php");
        exit;
    } else {
        die("Error: Failed to delete category.");
    }
}