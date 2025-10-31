<?php
include('db_conn.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $type = $_POST['type'];
  $direction = $_POST['direction'];
  $sender_reciever = $_POST['sender_reciever'];
  $subject = $_POST['subject'];
  $description = $_POST['description'];


  $sql = "INSERT INTO user (type, direction, sender_reciever,description ,subject,date_time)
          VALUES ('$type', '$direction', '$sender_reciever','$description', '$subject',Now())";

  if ($conn->user($sql) === TRUE) {
    header("Location: index.php");
    exit();
  } else {
    echo "Error: " . $conn->error;
  }
}
?>