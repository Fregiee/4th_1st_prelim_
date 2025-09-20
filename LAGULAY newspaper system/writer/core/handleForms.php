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

if (isset($_POST['insertArticleBtn'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $author_id = $_SESSION['user_id'];
    $category_id = $_POST['category_id']; // ✅ Use category_id from the dropdown

    $imageName = null; 
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $targetDir =  __DIR__ . "/../../images/"; 
        $imageName = time() . "_" . basename($_FILES['image']['name']); 
        $targetFile = $targetDir . $imageName;

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            die("Error uploading image");
        }
    }

    // --- Save article with image name and category ---
    if ($articleObj->createArticle($title, $description, $author_id, $imageName, $category_id, )) {
        header("Location: ../index.php");
        exit; // ✅ Good practice after header redirect
    }
}


if (isset($_POST['editArticleBtn'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $article_id = $_POST['article_id'];
    $category_id = $_POST['category_id']; // ✅ get category from dropdown

    if ($articleObj->updateArticle($article_id, $title, $description, $category_id)) {
        header("Location: ../articles_submitted.php");
        exit;
    } else {
        die("Error updating article.");
    }
}


if (isset($_POST['deleteArticleBtn'])) {
	$article_id = $_POST['article_id'];
	echo $articleObj->deleteArticle($article_id);
}

if (isset($_POST['editRequestBtn'])) {
	$article_id = $_POST['article_id'];

    $article = $articleObj->getArticles($article_id);
    $receiver_id = $article['author_id']; // the owner of the article 
	$user = $userObj->getUsers($_SESSION['user_id']);
	
	$message = "Your article titled '{$article['title']}' has a request edit from '{$user['username']}'.";

	$articleObj->createNotification($sender_id, $receiver_id, $message);
}

if (isset($_POST['requestEditbtn'])) {
    $article_id = $_POST['article_id'];
    $collab_author_id = $_SESSION['user_id']; // the one requesting edit

    if ($articleObj->insertEditRequest($article_id, $collab_author_id)) {
        header("Location: ../index.php?success=RequestSent");
    } else {
        header("Location: ../index.php?error=RequestFailed");
    }
    exit;
}
