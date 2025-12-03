<?php
session_start();
include_once "config.php";

$outgoing_id = $_SESSION['unique_id'];
$searchTerm = isset($_POST['searchTerm']) ? mysqli_real_escape_string($conn, $_POST['searchTerm']) : "";

// Query to find users with whom the logged-in user has exchanged messages
$sql = "
    SELECT DISTINCT users.* 
    FROM users 
    JOIN messages 
      ON (users.unique_id = messages.outgoing_msg_id AND messages.incoming_msg_id = '$outgoing_id') 
      OR (users.unique_id = messages.incoming_msg_id AND messages.outgoing_msg_id = '$outgoing_id')
    WHERE users.unique_id != '$outgoing_id'";

// Apply search term filter
if ($searchTerm != "") {
  $sql .= " AND (users.fname LIKE '%$searchTerm%' OR users.lname LIKE '%$searchTerm%')";
}

$query = mysqli_query($conn, $sql);
$output = "";

// Check if there are matching users
if (mysqli_num_rows($query) > 0) {
  while ($row = mysqli_fetch_assoc($query)) {
    $output .= '<a href="chat.php?user_id=' . $row['unique_id'] . '">
                  <div class="content">
                    <img src="php/images/' . $row['img'] . '" alt="">
                    <div class="details">
                      <span>' . $row['fname'] . " " . $row['lname'] . '</span>
                      <p>Click to start chat</p>
                    </div>
                  </div>
                </a>';
  }
} else {
  $output = "<p style='text-align: center; color: #888;'>No users with conversations found.</p>";
}

echo $output;
?>
