<?php
include('db_conn.php');

if (isset($_GET['id'])) {
  $id = $_GET['id'];
  $sql = "SELECT * FROM user WHERE id = $id";
  $result = $conn->query($sql);
  $row = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Print Record</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    @media print {
      .btn { display: none; }
    }
  </style>
</head>
<body class="p-5">
  <div class="container">
    <h2 class="text-center mb-4">📋 Record Details</h2>
    <table class="table table-bordered">
      <tr><th>ID</th><td><?php echo $row['id']; ?></td></tr>
      <tr><th>Type</th><td><?php echo $row['type']; ?></td></tr>
      <tr><th>Direction</th><td><?php echo $row['direction']; ?></td></tr>
      <tr><th>Sender/Reciever</th><td><?php echo $row['sender_reciever']; ?></td></tr>
      <tr><th>Subject</th><td><?php echo $row['subject']; ?></td></tr>
      <tr><th>Date/Time</th><td><?php echo $row['date_time']; ?></td></tr>
      <tr><th>Description</th><td><?php echo $row['description']; ?></td></tr>


      
    </table>
    <button onclick="window.print()" class="btn btn-primary">🖨️ Print</button>
  </div>
</body>
</html>