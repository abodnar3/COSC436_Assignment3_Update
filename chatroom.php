<?php
// Starts session
session_start();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="./index.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index</title>
</head>

<body>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            // Functions for displaying/hiding overlays
            function showOverlay(overlayId) {
                overlayId.style.display = 'flex';
            }
            function hideOverlay(overlayId) {
                overlayId.style.display = 'none';
            }

            // Get help overlay, open/close buttons
            const helpDisplay = document.getElementById("help-overlay");
            const helpBtn = document.getElementById("helpBtn");
            const closeHelpBtn = document.getElementById("help-closeBtn");
            helpBtn.addEventListener('click', () => {
                showOverlay(helpDisplay);
            });
            closeHelpBtn.addEventListener('click', () => {
                hideOverlay(helpDisplay);
            });

            // Get logout overlay, open/close buttons
            const logoutDisplay = document.getElementById("logout-overlay");
            const logoutBtn = document.getElementById("logoutBtn")
            const closeLogout = document.getElementById("logout-closeBtn");
            logoutBtn.addEventListener('click', () => {
                showOverlay(logoutDisplay);
            });
            closeLogout.addEventListener('click', () => {
                hideOverlay(logoutDisplay);
            });

            // Get chat overlay, open/close buttons
            const chatDisplay = document.getElementById("chatroom-add-overlay");
            const chatBtn = document.getElementById("add-rooms");
            const closeChat = document.getElementById("addChat-closeBtn");
            chatBtn.addEventListener('click', () => {
                showOverlay(chatDisplay);
            });
            closeChat.addEventListener('click', () => {
                hideOverlay(chatDisplay);
            });

            // Gets join-chatroom overlay, close button
            const join_overlay = document.getElementById('chatroom-join-overlay');
            const join_close_btn = document.getElementById('joinChat-closeBtn');
            join_close_btn.addEventListener("click", () => hideOverlay(join_overlay));

            // joinChatroom() function.
            // Joins a chatroom given a name and a key. If the room is unlocked, joins immediately. Otherwise,
            // prompts the user for a key and allows them to join if it is correct
            function joinChatroom(chatroom_name, chatroom_key) {
                const join_overlay = document.getElementById('chatroom-join-overlay');
                const join_form = document.getElementById('join-chatroom-form');
                const join_message = document.getElementById('joinChat-overlay-message');

                if (chatroom_key.trim() !== '') {
                    showOverlay(join_overlay);
                    join_form.onsubmit = async (e) => {
                        e.preventDefault();
                        const entered_key = document.getElementById('join-chatKey').value.trim();

                        const data = new FormData();
                        data.append('chatroomName', chatroom_name);
                        data.append('chatKey', entered_key);

                        try {
                            const response = await fetch('join_chatroom.php', {
                                method: 'POST',
                                body: data,
                                headers: { 'Accept': 'application/json' }
                            });

                            const result = await response.json();

                            if (result.status === 'success') {
                                join_message.textContent = 'Joined successfully!';
                                hideOverlay(join_overlay);
                                updateCurrentRoom(chatroom_name);
                                join_form.reset();
                            }
                            else {
                                join_message.textContent = 'Error joining chatroom.';
                            }
                        } catch (error) {
                            join_message.textContent = 'Error joining chatroom.';
                        }
                    };
                }
                else {
                    fetchJoin(chatroom_name, '');
                }
            }

            // fetchJoin function.
            async function fetchJoin(chatroom_name, chatroom_key) {
                const data = new FormData();
                data.append('chatroomName', chatroom_name);
                data.append('chatKey', chatroom_key);

                try {
                    // sends the data (user's inputs) asynchronously
                    const response = await fetch('join_chatroom.php', {
                        method: 'POST',
                        body: data,
                        headers: {
                            'Accept': 'application/json'
                        }
                    });

                    // checks for http errors
                    if (!response.ok) {
                        throw new Error(`HTTP error! Status: ${response.status}`);
                    }

                    // parses the json result
                    const result = await response.json();

                    // handles response -> if successful, displays a message stating so and adds the new chatroom
                    // to the list (also resets the form). Else, only displays an error message, indicating failure
                    if (result.status === "success") {
                        updateCurrentRoom(chatroom_name);
                    }
                    else {
                        alert(result.message);
                    }

                    // catches any errors, prints them in the console, and displays an error message
                } catch (error) {
                    alert("Error joining chatroom.");
                }
            }

            // updateCurrentRoom function.
            function updateCurrentRoom(room_name) {
                document.getElementById('current-room').textContent = room_name;
                document.getElementById('joined-chatroom-log').innerHTML = '';
            }

            // addChatroom() function.
            // Adds a chatroom (in the front-end) given a name and a key. Does this by adding a row to the list of
            // chatrooms with its name, status, and a join button
            function addChatroom(chatroom_name, chatroom_key) {
                // References the chatroom list table
                const chatroom_list = document.getElementById("available-chatroom-list");

                // Sets status -> locked or unlocked (if key is empty, the room is unlocked)
                let status = 'locked';
                if (chatroom_key.trim() === '') {
                    status = 'unlocked';
                }

                // Creates a new row
                const new_row = document.createElement("tr");

                // Creates the name column
                const col_1 = document.createElement("td");
                col_1.textContent = chatroom_name;

                // Creates the status column
                const col_2 = document.createElement("td");
                col_2.textContent = status;

                // Creates the join column
                const col_3 = document.createElement("td");
                const join_btn = document.createElement("button");
                join_btn.textContent = "Join";
                join_btn.addEventListener("click", () => joinChatroom(chatroom_name, chatroom_key));
                col_3.appendChild(join_btn);

                // Adds all columns to the row, and the row to the table
                new_row.appendChild(col_1);
                new_row.appendChild(col_2);
                new_row.appendChild(col_3);
                chatroom_list.appendChild(new_row);
            }

            // references html elements
            const chatroom_add_form = document.getElementById('add-chatroom-form');
            const submission_message = document.getElementById('addChat-overlay-message');
            
            // adds event listener when submitting the form
            chatroom_add_form.addEventListener('submit', async (e) => {

                // prevents the page from reloading
                e.preventDefault();

                // references the user's inputs for adding a chatroom
                const room_name = chatroom_add_form.chatName.value.trim();
                const room_key = chatroom_add_form.chatKey.value.trim();

                // if no input is entered for the chatroom name, returns & prompts user to re-enter inputs
                if (!room_name) {
                    submission_message.textContent = "Chatroom name is required";
                    return;
                }

                // stores user's inputs as a FormData object to be sent via fetch
                const data = new FormData(chatroom_add_form);

                try {
                    // sends the data (user's inputs) asynchronously
                    const response = await fetch('add_chatroom.php', {
                        method: 'POST',
                        body: data,
                        headers: {
                            'Accept': 'application/json'
                        }
                    });

                    // checks for http errors
                    if (!response.ok) {
                        throw new Error(`HTTP error! Status: ${response.status}`);
                    }

                    // parses the json result
                    const result = await response.json();

                    // handles response -> if successful, displays a message stating so and adds the new chatroom
                    // to the list (also resets the form). Else, only displays an error message, indicating failure
                    if (result.status === "success") {
                        submission_message.textContent = "Chatroom added successfully!";
                        chatroom_add_form.reset();
                        addChatroom(room_name, room_key);
                    }
                    else {
                        submission_message.textContent = "Error submitting form.";
                    }

                    // catches any errors, prints them in the console, and displays an error message
                } catch (error) {
                    console.log(error);
                    submission_message.textContent = "Error submitting form.";
                }
            })
        });
    </script>
    <table>
        <tr>
            <th class="page-header">Chat Room via PHP Web Sockets</th>
        </tr>
        <tr>
            <td>By: Cristopher Castro, Alexsander Boyd, & Andrew Bodnar</td>
            <td><button id="helpBtn" class="helpBtn">Help</button></td>
            <td><button id="logoutBtn" class="logoutBtn">Logout</button></td>
        </tr>
    </table>
    <div id="help-overlay" class="help-overlay">
        <div class="overlay-help">
            <button id="help-closeBtn" class="help-closeBtn">&times;</button>
            <h1>Welcome To Our Chatroom!</h1>
            <p>Test</p>
        </div>
    </div>
    <div id="logout-overlay" class="logout-overlay">
        <div id="overlay-logout" class="overlay-logout">
            <button id="logout-closeBtn" class="logout-closeBtn">&times;</button>
            <h1>Are You Sure You Want To Logout?</h1>
            <button id='logout' class="logout" onclick="window.location.href='index.php'">Yes</button>
        </div>
    </div>
    <div class="blank-cell">
    </div>
    <div id="chatroom-add-overlay" class="chat-overlay">
        <div id="chatAdd-overlay-chat" class="overlay-chat">
            <form id="add-chatroom-form">
                <button id="addChat-closeBtn" class="chat-closeBtn">&times;</button>
                <label for="chatName">Chatroom Name:</label><br>
                <input type="text" id="chatName" name="chatName" required><br>
                <label for="chatKey">Chatroom Key:</label><br>
                <input type="text" id="add-chatKey" name="chatKey"><br>
                <input type="submit" id="addRoom" value="Submit">
            </form>
            <div id="addChat-overlay-message"></div>
        </div>
    </div>
    <div class="chatrooms-container">
        <table class="chatroom-tb">
            <thead class="chatroom-thead">
                <tr>
                    <th colspan="3">
                        <h1 class="available-rooms">Available Rooms</h1>
                        <button id="add-rooms" class="add-rooms">+</button>
                    </th>
                </tr>
            </thead>
            <tr class="room-headers">
                <th>Room Name</th>
                <th>Status</th>
                <th>Join?</th>
            </tr>
            <tbody id="available-chatroom-list">
                <!-- rows to be populated here -->
            </tbody>
        </table>
        <table class="chatroom">
            <thead class="chatroom-thead">
                <tr>
                    <th id="current-room" class="current-room">Room Name</th>
                </tr>
            </thead>
            <tbody id="joined-chatroom-log">
                <!-- rows to be populated here -->
            </tbody>
        </table>
    </div>
    <div id="chatroom-join-overlay" class="chat-overlay">
        <div id="chatJoin-overlay-chat" class="overlay-chat">
            <form id="join-chatroom-form">
                <button id="joinChat-closeBtn" class="chat-closeBtn">&times;</button>
                <label for="chatKey">Enter Key:</label><br>
                <input type="text" id="join-chatKey" name="chatKey"><br>
                <input type="submit" id="joinRoom" value="Submit">
            </form>
            <div id="joinChat-overlay-message"></div>
        </div>
    </div>
    <div class="user-msgBox">
        <form action="" method="POST">
            <input type="text" id="user-msg" class="user-msg" name="user-msg" placeholder="Type New Message Here"
                required>
            <input type="submit" id="send-msg" class="send-msg" value="Send Message">
        </form>
    </div>
    <button onclick="window.location.href='index.php'">Go back to index.php</button>
</body>
</html>