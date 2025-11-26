<?php 
  session_start();
  include_once "php/config.php";
  if (!isset($_SESSION['unique_id'])) {
    header("location: login.php");
    exit();
  }
?>

<?php include_once "header.php"; ?>
<body>
  <div class="wrapper">
    <section class="users">
      <header>
        <div class="content">
          <?php 
            // Fetch logged-in user's data
            $sql = mysqli_query($conn, "SELECT * FROM users WHERE unique_id = {$_SESSION['unique_id']}");
            if (mysqli_num_rows($sql) > 0) {
              $row = mysqli_fetch_assoc($sql);
            }
          ?>
          <img src="php/images/<?php echo $row['img']; ?>" alt="">
          <div class="details">
            <span><?php echo $row['fname'] . " " . $row['lname']; ?></span>
            <p><?php echo $row['status']; ?></p>
          </div>
        </div>
        <a href="php/logout.php?logout_id=<?php echo $row['unique_id']; ?>" class="logout">Logout</a>
      </header>

      <!-- Manage Friends Button -->
      <div class="manage-friends-container" style="
        display: flex; 
        justify-content: center; 
        align-items: center; 
        margin: 10px 0;">
        <a href="php/friends.php" class="manage-friends-btn" style="
          background-color: #28a745; 
          color: white; 
          padding: 8px 15px; 
          text-decoration: none; 
          border-radius: 5px; 
          font-size: 14px; 
          font-family: Arial, sans-serif;">
          Manage Friends
        </a>
      </div>
      <br>      
      <span class="text">Select a user to start chat</span>
      <!-- <div class="search">
        <span class="text">Select a user to start chat</span>
        <input type="text" placeholder="Enter Unique ID to search">
        <button><i class="fas fa-search"></i></button>
      </div> -->
      <div class="users-list"><br>
        <?php
          $outgoing_id = $_SESSION['unique_id'];

          // Query to fetch friends only (using the friends table)
          $sql = "
            SELECT users.* 
            FROM users 
            JOIN friends ON (users.unique_id = friends.user_one OR users.unique_id = friends.user_two) 
            WHERE (friends.user_one = '$outgoing_id' OR friends.user_two = '$outgoing_id') 
              AND users.unique_id != '$outgoing_id'
            ORDER BY users.unique_id DESC
          ";
          $query = mysqli_query($conn, $sql);

          if (mysqli_num_rows($query) > 0) {
            while ($user = mysqli_fetch_assoc($query)) {
              echo '<a href="chat.php?user_id=' . $user['unique_id'] . '">
                      <div class="content">
                        <img src="php/images/' . $user['img'] . '" alt="">
                        <div class="details">
                          <span>' . $user['fname'] . " " . $user['lname'] . '</span>
                          <p>Click to start chat</p>
                        </div>
                      </div>
                    </a>';
            }
          } else {
            echo "<br><p style='text-align: center; color: #888;'>You don't have any friends yet.</p>";
          }
        ?>
      </div>
    </section>
  </div>
  <script src="javascript/users.js"></script>
</body>
</html>
