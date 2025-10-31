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
  <title>Edit Record</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container mt-5">
    <h2 class="mb-4">✏️ Edit Record</h2>

    <form action="update.php" method="POST" class="card p-4 shadow-sm">
      <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
      <div class="row mb-3">
        <div class="col-md-3">
          <label class="form-label">Type</label>
          <select name="type" class="form-select" required>
            <option value="Call" <?php if($row['type']=='Call') echo 'selected'; ?>>Call</option>
            <option value="Letter" <?php if($row['type']=='Letter') echo 'selected'; ?>>Letter</option>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Direction</label>
          <select name="direction" class="form-select" required>
            <option value="Incoming" <?php if($row['direction']=='Incoming') echo 'selected'; ?>>Incoming</option>
            <option value="Outgoing" <?php if($row['direction']=='Outgoing') echo 'selected'; ?>>Outgoing</option>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Sender/Receiver</label>
          <input type="text" name="sender_reciever" value="<?php echo $row['sender_reciever']; ?>" class="form-control" required>
        </div>
        <div class="col-md-3">
          <label class="form-label">Subject</label>
          <input type="text" name="subject" value="<?php echo $row['subject']; ?>" class="form-control">
        </div>
      </div>
      <button type="submit" class="btn btn-success w-100">Update Record</button>
    </form>
  </div>
</body>
</html>
