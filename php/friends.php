<?php
session_start();
require 'config.php';
require 'friend.php';

$friend = new Friend($conn);
$current_user = $_SESSION['unique_id'];

if (isset($_POST['action'])) {
    $sender = $_POST['sender'];
    $receiver = $_POST['receiver'];

    if ($_POST['action'] == 'send') {
        echo $friend->sendRequest($sender, $receiver) ? "Request Sent" : "Error";
    } elseif ($_POST['action'] == 'accept') {
        echo $friend->acceptRequest($sender, $receiver) ? "Request Accepted" : "Error";
        $friend->deleteRequest($_POST['request_id']);
    } elseif ($_POST['action'] == 'reject') {
        echo $friend->rejectRequest($sender, $receiver) ? "Request Rejected" : "Error";
        $friend->deleteRequest($_POST['request_id']);
    } elseif ($_POST['action'] == 'unfriend') {
        echo $friend->unfriend($sender, $receiver) ? "Unfriended" : "Error";
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kurakani - Real-time Chat App</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="apple-touch-icon" sizes="180x180" href="../php/images/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="../php/images/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="../php/images/favicon-16x16.png">
    <link rel="manifest" href="../php/images/site.webmanifest">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            color: white;
        }

        .friend-container {
            width: 80%;
            max-width: 1000px;
            margin: 50px auto;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            color: black;
            position: relative;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
            font-size: 1.6em;
        }

        .friend-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px;
            border-bottom: 1px solid #ddd;
            transition: all 0.3s ease;
        }

        .friend-item:hover {
            background-color: #f0f0f0;
            transform: scale(1.02);
        }

        .friend-item img {
            border-radius: 50%;
            width: 50px;
            height: 50px;
            object-fit: cover;
            margin-right: 15px;
        }

        .friend-item span {
            font-size: 1.1em;
            color: #555;
            flex: 1;
            text-align: left;
            margin-left: 10px;
        }

        .friend-item button {
            padding: 8px 15px;
            background-color: #4CAF50;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
            font-size: 0.9em;
        }

        .friend-item button:hover {
            background-color: #45a049;
        }

        .no-requests {
            text-align: center;
            color: #888;
            padding: 20px;
            font-size: 1.2em;
        }

        .search-container {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 20px;
        }

        .search-container input {
            width: 50%;
            padding: 8px 15px;
            font-size: 1em;
            border: 1px solid #ddd;
            border-radius: 20px;
            margin-right: 10px;
            background-color: #f7f7f7;
            color: #333;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .search-container input:focus {
            outline: none;
            border-color: #4E9F3D;
        }

        .search-container button {
            padding: 8px 15px;
            background-color: #4E9F3D;
            color: #fff;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-size: 1em;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .search-container button:hover {
            background-color: #1E5128;
        }

        .search-container button i {
            font-size: 1.2em;
        }

        .chat-button {
            position: absolute;
            top: 20px;
            right: 20px;
            padding: 10px 20px;
            background-color: #4E9F3D;
            color: #fff;
            text-align: center;
            border-radius: 20px;
            text-decoration: none;
            font-size: 1.1em;
            transition: background-color 0.3s;
        }

        .chat-button:hover {
            background-color: #1E5128;
            color: #fff;
            text-decoration: none;
        }

        body::-webkit-scrollbar {
            display: none; 
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .friend-container {
                width: 95%;
                margin: 20px;
            }

            .search-container {
                flex-direction: column;
                align-items: flex-start;
            }

            .search-container input {
                width: 100%;
                margin-bottom: 10px;
            }

            .friend-item {
                flex-direction: column;
                align-items: flex-start;
                margin-bottom: 15px;
            }

            .friend-item span {
                margin-bottom: 10px;
            }

            .friend-item button {
                width: 100%;
            }

            .chat-button {
                position: static;
                margin: 20px auto;
                display: block;
            }
        }

        .alert {
            position: absolute;
            top: 10px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 1000;
            display: none;
        }
    </style>
</head>
<body>

    <div class="friend-container">
        <h2>Friend Requests</h2>

        <div id="message-container" class="alert alert-warning alert-dismissible fade show" role="alert">
            <strong>Message:</strong> <span id="message-content"></span>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>

        <?php
        // Display Pending Requests
        $sql = "SELECT friend_request.id, users.fname, users.lname, users.img, friend_request.sender 
                FROM friend_request 
                JOIN users ON friend_request.sender = users.unique_id 
                WHERE friend_request.receiver = ? AND friend_request.status = 'pending'";

        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("i", $current_user);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $img_path = "images/{$row['img']}";
                    echo "<div class='friend-item'>
                            <img src='{$img_path}' alt='Profile Image'>
                            <span>{$row['fname']} {$row['lname']}</span>
                            <div>
                                <button onclick=\"handleRequest('accept', {$row['sender']}, {$row['id']})\">Accept</button>
                                <button onclick=\"handleRequest('reject', {$row['sender']}, {$row['id']})\">Reject</button>
                            </div>
                          </div>";
                }
            } else {
                echo "<p class='no-requests'>No friend requests found.</p>";
            }
        } else {
            echo "Error preparing statement: " . $conn->error;
        }
        ?>

        <h2>Your Friends</h2>

        <?php
        // Display Friends
        $sql = "SELECT users.fname, users.lname, users.img, users.unique_id 
                FROM friends 
                JOIN users ON (friends.user_one = users.unique_id OR friends.user_two = users.unique_id)
                WHERE (friends.user_one = ? OR friends.user_two = ?) AND users.unique_id != ?";

        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("iii", $current_user, $current_user, $current_user);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $img_path = "images/{$row['img']}";
                    echo "<div class='friend-item'>
                            <img src='{$img_path}' alt='Profile Image'>
                            <span>{$row['fname']} {$row['lname']}</span>
                            <div>
                                <button onclick=\"handleRequest('unfriend', {$row['unique_id']}, '')\">Unfriend</button>
                            </div>
                          </div>";
                }
            } else {
                echo "<p class='no-requests'>No friends found.</p>";
            }
        } else {
            echo "Error preparing statement: " . $conn->error;
        }
        ?>

        <h2>Search Users</h2>
        <form method="POST" id="searchForm">
        <div class="search-container">
            <input type="text" name="search" placeholder="Search by name" required>
            <button type="submit"><i class="material-icons">search</i></button>
        </div>
        </form>

        <?php
        if (isset($_POST['search'])) {
            $search = $_POST['search'];
            $sql = "SELECT unique_id, fname, lname, img FROM users WHERE (fname LIKE ? OR lname LIKE ?) AND unique_id != ?";
            if ($stmt = $conn->prepare($sql)) {
                $search_param = "%{$search}%";
                $stmt->bind_param("ssi", $search_param, $search_param, $current_user);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $img_path = "images/{$row['img']}";
                        echo "<div class='friend-item'>
                                <img src='{$img_path}' alt='Profile Image'>
                                <span>{$row['fname']} {$row['lname']}</span>
                                <div>
                                    <button onclick=\"handleRequest('send', {$row['unique_id']}, '')\">Send Request</button>
                                </div>
                              </div>";
                    }
                } else {
                    echo "<p class='no-requests'>No users found.</p>";
                }
            }
        }
        ?>

        <a href="../users.php" class="chat-button">Chat</a>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        function handleRequest(action, receiver, requestId) {
            const formData = new FormData();
            formData.append('action', action);
            formData.append('receiver', receiver);
            formData.append('sender', <?php echo $current_user; ?>);
            if (requestId) formData.append('request_id', requestId);

            fetch('friends.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                showMessage(data);
                setTimeout(() => {
                    location.reload();
                }, 2000);
            });
        }

        function showMessage(message) {
            const messageContainer = document.getElementById("message-container");
            const messageContent = document.getElementById("message-content");
            messageContent.innerHTML = message;
            messageContainer.style.display = "block";
            setTimeout(() => { messageContainer.style.display = "none"; }, 3000);
        }
    </script>

</body>
</html>