<?php 
session_start();
if (isset($_SESSION['unique_id'])) {
    include_once "config.php";
    $outgoing_id = $_SESSION['unique_id'];
    $incoming_id = mysqli_real_escape_string($conn, $_POST['incoming_id']);
    $output = "";

    $sql = "SELECT * FROM messages 
            LEFT JOIN users ON users.unique_id = messages.outgoing_msg_id
            WHERE (outgoing_msg_id = {$outgoing_id} AND incoming_msg_id = {$incoming_id})
            OR (outgoing_msg_id = {$incoming_id} AND incoming_msg_id = {$outgoing_id}) ORDER BY msg_id";
    $query = mysqli_query($conn, $sql);

    if (mysqli_num_rows($query) > 0) {
        while ($row = mysqli_fetch_assoc($query)) {
            // Safely access array keys with checks to avoid warnings
            $message_type = isset($row['type']) ? $row['type'] : '';
            $message_content = isset($row['msg']) ? $row['msg'] : '';
            $user_image = isset($row['img']) ? $row['img'] : 'default.png';

            // Determine the message content
            // This part handles the image message and adds a download button
            $message_time = date("D, M j, h:i A, Y", strtotime($row['timestamp'])); 
            // Example: Mon, Jan 5, 10:30 PM, 2025
            
            $msg_content = ($message_type === 'image') 
            ? '<div class="img-container">
                 <img src="php/images/' . $message_content . '" alt="Image" onclick="viewImage(\'php/images/' . $message_content . '\')">
                 <div class="download-icon" onclick="downloadImage(\'php/images/' . $message_content . '\')">
                   <i class="fas fa-download"></i> 
                 </div>
               </div>
               <span class="time-stamp">'.$message_time.'</span>'
            : '<p>' . $message_content . '</p><span class="time-stamp">'.$message_time.'</span>';
            

            // Determine if the message is outgoing or incoming
            if ($row['outgoing_msg_id'] === $outgoing_id) {
                $output .= '<div class="chat outgoing">
                              <div class="details">' . $msg_content . '</div>
                            </div>';
            } else {
                $output .= '<div class="chat incoming">
                              <img src="php/images/' . $user_image . '" alt="User">
                              <div class="details">' . $msg_content . '</div>
                            </div>';
            }
        }
    } else {
        $output .= '<div class="text">No messages are available. Once you send a message, they will appear here.</div>';
    }
    echo $output;
} else {
    header("location: ../login.php");
}
?>
<style>.time-stamp {
    display: block;
    font-size: 10px;  /* Smaller text */
    color: #888; /* Subtle gray color */
    text-align: right;
    margin-top: 2px;
    font-style: italic;
}
</style>
