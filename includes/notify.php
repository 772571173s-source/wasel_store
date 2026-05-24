<?php

function send_notification($conn, $user_id, $message){

    $conn->query("
        INSERT INTO notifications (user_id, message)
        VALUES ($user_id, '$message')
    ");
}