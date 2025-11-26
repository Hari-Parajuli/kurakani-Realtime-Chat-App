<?php 
  session_start();
  include_once "php/config.php";
  if(!isset($_SESSION['unique_id'])){
    header("location: login.php");
  }
?>
<?php include_once "header.php"; ?>
<head>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
  <div class="wrapper">
    <section class="chat-area">
      <header>
        <?php 
          $user_id = mysqli_real_escape_string($conn, $_GET['user_id']);
          $sql = mysqli_query($conn, "SELECT * FROM users WHERE unique_id = {$user_id}");
          if(mysqli_num_rows($sql) > 0){
            $row = mysqli_fetch_assoc($sql);
          }else{
            header("location: users.php");
          }
        ?>
        <a href="users.php" class="back-icon"><i class="fas fa-arrow-left"></i></a>
        <img src="php/images/<?php echo $row['img']; ?>" alt="">
        <div class="details">
          <span><?php echo $row['fname']. " " . $row['lname'] ?></span>
          <p><?php echo $row['status']; ?></p>
        </div>
      </header>
      <div class="chat-box"></div>
      <form action="#" class="typing-area" enctype="multipart/form-data">
        <input type="text" class="incoming_id" name="incoming_id" value="<?php echo $user_id; ?>" hidden>
        <input type="text" name="message" class="input-field" placeholder="Type a message..." autocomplete="off">
        <input type="file" name="image" class="image-field" id="image-input" accept="image/*" hidden>
        <label for="image-input" class="image-icon">
          <i class="fas fa-image"></i>
        </label>
        <button type="submit"><i class="fas fa-paper-plane"></i></button>
      </form>
    </section>
  </div>

  <script src="javascript/chat.js"></script>

  <style>
  /* Positioning the download icon next to the image */
  .img-container {
    position: relative;
    display: inline-block;
    max-width: 250px;
  }

  .download-icon {
    position: absolute;
    bottom: 30px; /* Adjusted from 10px to 30px to move it upwards */
    right: 10px;
    background: rgba(0, 0, 0, 0.7);
    color: white;
    padding: 5px;
    font-size: 16px;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    justify-content: center;
    align-items: center;
  }

  .download-icon i {
    margin: 0;
  }

  .img-container img {
    width: 100%;
    max-height: 250px;
    border-radius: 10px;
  }

  /* General Chat Styling */
  .chat-box {
    overflow-y: auto;
    max-height: 500px;
  }

  .chat .img-container img {
    width: auto;
    max-width: 250px;
    height: auto;
    max-height: 250px;
    border-radius: 10px;
    margin: 10px 0;
    cursor: pointer;
  }

  /* Removing hover effect and transformations for image messages */
  .chat .img-container img {
    transition: none;
  }

  /* Ensure download icon is always visible */
  .download-icon {
    display: block; /* Make it always visible */
    position: absolute;
    bottom: 30px; /* Adjusted from 10px to 30px to move it upwards */
    right: 10px;
    background: rgba(0, 0, 0, 0.7);
    color: white;
    padding: 5px;
    font-size: 14px;
    border-radius: 5px;
    cursor: pointer;
  }

  /* Styling the upload icon */
  .image-icon {
    font-size: 20px;
    color: #6c757d;
    cursor: pointer;
    margin: 0 10px;
    padding: 8px;
    border-radius: 5px;
    background: #f1f1f1;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    transition: background 0.3s, color 0.3s;
  }

  .image-icon:hover {
    color: #fff;
    background: #4caf50;
  }
</style>
</body>
</html>
