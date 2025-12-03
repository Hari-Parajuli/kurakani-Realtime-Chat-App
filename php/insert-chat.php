<?php 
session_start();
if (isset($_SESSION['unique_id'])) {
    include_once "config.php";
    $outgoing_id = $_SESSION['unique_id'];
    $incoming_id = mysqli_real_escape_string($conn, $_POST['incoming_id']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $image_uploaded = isset($_FILES['image']) && $_FILES['image']['name'] !== "";

    if (!empty($message) || $image_uploaded) {
        if (!empty($message)) {
            $sql = mysqli_query($conn, "INSERT INTO messages (incoming_msg_id, outgoing_msg_id, msg)
                                        VALUES ({$incoming_id}, {$outgoing_id}, '{$message}')");
        }
        if ($image_uploaded) {
            $image_name = time() . "_" . basename($_FILES['image']['name']);
            $image_tmp_name = $_FILES['image']['tmp_name'];
            $image_folder = "images/" . $image_name;
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];

            if (in_array(mime_content_type($image_tmp_name), $allowed_types) && move_uploaded_file($image_tmp_name, $image_folder)) {
                $sql = mysqli_query($conn, "INSERT INTO messages (incoming_msg_id, outgoing_msg_id, msg, type)
                                            VALUES ({$incoming_id}, {$outgoing_id}, '{$image_name}', 'image')");
            }
        }
    }
} else {
    header("location: ../login.php");
}
?>
