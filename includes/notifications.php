<?php

function sendNotification($conn, $student_id, $message){

    $sql = "INSERT INTO notifications (student_id, message, status)
            VALUES ('$student_id', '$message', 'Unread')";

    mysqli_query($conn, $sql);
}

?>