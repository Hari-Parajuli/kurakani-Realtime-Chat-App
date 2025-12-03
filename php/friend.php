<?php
class Friend {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function sendRequest($sender, $receiver) {
        // Check if there is already a pending friend request from sender to receiver
        $sql = "SELECT * FROM friend_request WHERE sender = ? AND receiver = ? AND status = 'pending'";
        if ($stmt = $this->conn->prepare($sql)) {
            $stmt->bind_param("ii", $sender, $receiver);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                return false; // There is already a pending friend request from sender to receiver
            }
        }

        // Check if there is already a pending friend request from receiver to sender
        $sql = "SELECT * FROM friend_request WHERE sender = ? AND receiver = ? AND status = 'pending'";
        if ($stmt = $this->conn->prepare($sql)) {
            $stmt->bind_param("ii", $receiver, $sender);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                return false; // There is already a pending friend request from receiver to sender
            }
        }

        // Check if the users are already friends
        $sql = "SELECT * FROM friends WHERE (user_one = ? AND user_two = ?) OR (user_one = ? AND user_two = ?)";
        if ($stmt = $this->conn->prepare($sql)) {
            $stmt->bind_param("iiii", $sender, $receiver, $receiver, $sender);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                return false; // The users are already friends
            }
        }

        // Send the friend request
        $sql = "INSERT INTO friend_request (sender, receiver, status) VALUES (?, ?, 'pending')";
        if ($stmt = $this->conn->prepare($sql)) {
            $stmt->bind_param("ii", $sender, $receiver);
            return $stmt->execute();
        }
        return false;
    }

    public function acceptRequest($sender, $receiver) {
        $sql = "INSERT INTO friends (user_one, user_two) VALUES (?, ?)";
        if ($stmt = $this->conn->prepare($sql)) {
            $stmt->bind_param("ii", $sender, $receiver);
            return $stmt->execute();
        }
        return false;
    }

    public function rejectRequest($sender, $receiver) {
        $sql = "DELETE FROM friend_request WHERE sender = ? AND receiver = ?";
        if ($stmt = $this->conn->prepare($sql)) {
            $stmt->bind_param("ii", $sender, $receiver);
            return $stmt->execute();
        }
        return false;
    }

    public function deleteRequest($request_id) {
        $sql = "DELETE FROM friend_request WHERE id = ?";
        if ($stmt = $this->conn->prepare($sql)) {
            $stmt->bind_param("i", $request_id);
            return $stmt->execute();
        }
        return false;
    }

    public function unfriend($user_one, $user_two) {
        $sql = "DELETE FROM friends WHERE (user_one = ? AND user_two = ?) OR (user_one = ? AND user_two = ?)";
        if ($stmt = $this->conn->prepare($sql)) {
            $stmt->bind_param("iiii", $user_one, $user_two, $user_two, $user_one);
            return $stmt->execute();
        }
        return false;
    }
}
?>