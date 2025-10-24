<?php
// Starts session
session_start();

// Gets username from sign-in and assigns it to screenname
$screenname = $_SESSION["username"];

// If there is a POST request, run the php file (joins a chatroom in the SQL database)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Gets data passed via js fetch
    $chatroomName = $_POST['chatroomName'];
    $enteredKey = $_POST['chatKey'];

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
    $enteredKey = $conn->real_escape_string(trim($enteredKey));

    // Checks if the chatroom exists in the list of chatrooms (SQL table)
    $sql_check = "SELECT roomKey FROM list_of_chatrooms WHERE chatroomName = '$chatroomName'";
    $result = $conn->query($sql_check);

    // If it doesn't exist, states an error and aborts
    if ($result->num_rows === 0) {
        echo json_encode(["status" => "failure", "message" => "Chatroom not found."]);
        exit;
    }

    // Gets the key of the selected chatroom from the SQL table
    $row = $result->fetch_assoc();
    $actualKey = trim($row['roomKey']);

    // Checks if the entered key from the user matches the actual key of the chatroom or is an empty string.
    // If it matches, adds the user to the current chatrooms occupants table. Otherwise, states and error
    if ($actualKey !== '' && $actualKey !== $enteredKey) {
        echo json_encode(["status" => "failure", "message" => "Invalid key."]);
    } else {
        $sql_insert = "INSERT INTO current_chatrooms_occupants (screenname, chatroomName)
                       VALUES ('$screenname', '$chatroomName')";

        // If the insertion is successful, states a success message. Otherwise, states a failure message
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