<?php  
require_once '../classloader.php';

if (isset($_POST['insertNewUserBtn'])) {
    $username = htmlspecialchars(trim($_POST['username']));
    $email = htmlspecialchars(trim($_POST['email']));
    $contact_number = isset($_POST['contact_number']) ? htmlspecialchars(trim($_POST['contact_number'])) : null;
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $is_admin = isset($_POST['is_admin']) ? 1 : 0;
    $is_client = 1; // ✅ Default to client unless you have a dropdown/radio for this

    if (!empty($username) && !empty($email) && !empty($password) && !empty($confirm_password)) {

        if ($password === $confirm_password) {

            if (!$userObj->usernameExists($username)) {

                if ($userObj->registerUser($username, $email, $password, $contact_number, $is_client, $is_admin)) {
                    header("Location: ../login.php");
                    exit();
                } else {
                    $_SESSION['message'] = "An error occurred with the query!";
                    $_SESSION['status'] = '400';
                    header("Location: ../register.php");
                    exit();
                }
            } else {
                $_SESSION['message'] = $username . " as username is already taken";
                $_SESSION['status'] = '400';
                header("Location: ../register.php");
                exit();
            }
        } else {
            $_SESSION['message'] = "Please make sure both passwords are equal";
            $_SESSION['status'] = '400';
            header("Location: ../register.php");
            exit();
        }
    } else {
        $_SESSION['message'] = "Please make sure there are no empty input fields";
        $_SESSION['status'] = '400';
        header("Location: ../register.php");
        exit();
    }
}

if (isset($_POST['loginUserBtn'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($email) && !empty($password)) {

        // ✅ Attempt login
        $loggedIn = $userObj->loginUser($email, $password);

        if ($loggedIn) {
            // Redirect user after successful login
            header("Location: ../index.php");
            exit;
        } else {
            // Invalid email or password
            $_SESSION['message'] = "Username/password invalid";
            $_SESSION['status'] = "400";
            header("Location: ../login.php");
            exit;
        }
    } else {
        // Missing fields
        $_SESSION['message'] = "Please make sure there are no empty input fields";
        $_SESSION['status'] = '400';
        header("Location: ../login.php");
        exit;
    }

}


if (isset($_GET['logoutUserBtn'])) {
	$userObj->logout();
	header("Location: ../login.php");
}

if (isset($_POST['updateUserBtn'])) {
	$contact_number = htmlspecialchars($_POST['contact_number']);
	$bio_description = htmlspecialchars($_POST['bio_description']);
	if ($userObj->updateUser($contact_number, $bio_description, $_SESSION['user_id'])) {
		header("Location: ../profile.php");
	}
}

if (isset($_POST['insertOfferBtn'])) {
    $user_id = $_SESSION['user_id'];
    $proposal_id = $_POST['proposal_id'];
    $description = htmlspecialchars($_POST['description']);

    if ($offerObj->createOffer($user_id, $description, $proposal_id)) {
        $_SESSION['message'] = "Offer submitted successfully!";
        $_SESSION['status'] = '200';
        header("Location: ../index.php");
    } else {
        $_SESSION['message'] = "You already submitted an offer for this proposal!";
        $_SESSION['status'] = '400';
        header("Location: ../index.php");
    }
}


if (isset($_POST['updateOfferBtn'])) {
	$description = htmlspecialchars($_POST['description']);
	$offer_id = $_POST['offer_id'];
	if ($offerObj->updateOffer($description, $offer_id)) {
		$_SESSION['message'] = "Offer updated successfully!";
		$_SESSION['status'] = '200';
		header("Location: ../index.php");
	}
}

if (isset($_POST['deleteOfferBtn'])) {
	$offer_id = $_POST['offer_id'];
	if ($offerObj->deleteOffer($offer_id)) {
		$_SESSION['message'] = "Offer deleted successfully!";
		$_SESSION['status'] = '200';
		header("Location: ../index.php");
	}
}

if (isset($_POST['addCategoryBtn'])) {
    $category_name = htmlspecialchars(trim($_POST['category_name']));
    if (!empty($category_name)) {
        if ($categoryObj->createCategory($category_name)) {
            $_SESSION['message'] = "Category added successfully!";
            $_SESSION['status'] = "200";
        } else {
            $_SESSION['message'] = "Failed to add category.";
            $_SESSION['status'] = "400";
        }
    }
    header("Location: ../edit_categories.php");
    exit;
}

if (isset($_POST['addSubcategoryBtn'])) {
    $subcategory_name = htmlspecialchars(trim($_POST['subcategory_name']));
    $category_id = intval($_POST['category_id']);
    if (!empty($subcategory_name) && $category_id > 0) {
        if ($categoryObj->createSubcategory($subcategory_name, $category_id)) {
            $_SESSION['message'] = "Subcategory added successfully!";
            $_SESSION['status'] = "200";
        } else {
            $_SESSION['message'] = "Failed to add subcategory.";
            $_SESSION['status'] = "400";
        }
    }
    header("Location: ../edit_categories.php");
    exit;
}
