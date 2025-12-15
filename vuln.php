
if (isset($_GET['Submit'])) {
    $id = $_GET['id'];

    $query = "SELECT first_name, last_name FROM users WHERE user_id = '$id';";
    $result = mysqli_query($GLOBALS["___mysqli_ston"], $query);

    if (mysqli_num_rows($result) > 0) {
        echo "User ID exists in the database.";
    } else {
        echo "User ID is missing from the database.";
    }
}

