<?php
// Starts session
session_start();

// Gets username from sign-in
$creatorUsername = $_SESSION["username"];

// If there is a POST request, run the php file (adds chatroom to SQL database)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Gets data passed via js fetch
    $chatroomName = $_POST["chatName"];
    $roomKey = $_POST["chatKey"];

    // Gets server information to create connection
    $servername = "localhost";
    $username = "436_mysql_user";
    $password = "123pwd456";
    $dbname = "436db";

    // Creates connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Verifies connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    // Makes the variables safe for SQL insertion and cleans up whitespace
    $chatroomName = $conn->real_escape_string(trim($chatroomName));
    $roomKey = $conn->real_escape_string(trim($roomKey));
    $creatorUsername = $conn->real_escape_string(trim($creatorUsername));

    // Checks if a chatroom (SQL table) with the same name exists in the database
    $sql_check = "SELECT * FROM list_of_chatrooms WHERE chatroomName = '$chatroomName'";
    $result = $conn->query($sql_check);

    // Sees if any rows are returned. If any are, returns a json respose indicating failure
    if ($result->num_rows > 0) {
        echo json_encode(array("status" => "failure", "message" => "Chatroom name already taken"));
    }
    // If no rows are returned (chatroom does not exist already), adds the new chatroom to the SQL table
    else {
        // Inserts new row
        $sql_insert = "INSERT INTO list_of_chatrooms (chatroomName, roomKey, creatorUsername)
                       VALUES ('$chatroomName', '$roomKey', '$creatorUsername')";

        // If the insertion is successful, returns a json response indicating success
        // Else, returns a json response indicating failure
        if ($conn->query($sql_insert) === TRUE) {
            echo json_encode(array("status" => "success", "message" => "Chatroom created successfully"));
        } else {
            echo json_encode(array("status" => "failure", "message" => "Insert error: " . $conn->error));
        }
    }

    // Closes the connection
    $conn->close();
}
?>