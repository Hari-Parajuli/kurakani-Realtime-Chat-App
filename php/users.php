<?php
session_start();
include_once "config.php";

$outgoing_id = $_SESSION['unique_id'];
$output = ""; // Default to an empty output

if (isset($_POST['searchTerm']) && !empty($_POST['searchTerm'])) {
    $searchTerm = mysqli_real_escape_string($conn, $_POST['searchTerm']);

    // Query to find friends based on unique_id (search by friend’s ID)
    $sql = "
        SELECT users.* 
        FROM users
        JOIN friends 
            ON (users.unique_id = friends.user_one OR users.unique_id = friends.user_two)
        WHERE (friends.user_one = '$outgoing_id' OR friends.user_two = '$outgoing_id') 
          AND users.unique_id != '$outgoing_id' 
          AND users.unique_id = '$searchTerm'
    ";
    $query = mysqli_query($conn, $sql);

    if (mysqli_num_rows($query) > 0) {
        include_once "data.php"; // Load user data for results
    } else {
        $output = "No friend found with this ID.";
    }
} else {
    // Handle initial load or cases where no searchTerm is provided
    $sql = "
        SELECT users.* 
        FROM users
        JOIN friends 
            ON (users.unique_id = friends.user_one OR users.unique_id = friends.user_two)
        WHERE (friends.user_one = '$outgoing_id' OR friends.user_two = '$outgoing_id') 
          AND users.unique_id != '$outgoing_id'
    ";
    $query = mysqli_query($conn, $sql);

    if (mysqli_num_rows($query) > 0) {
        include_once "data.php"; // Load user data for results
    } else {
        $output = "<p style='text-align: center; color: #888;'>You don't have any friends yet.</p>";
    }
}

echo $output;
?>
