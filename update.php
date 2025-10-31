<?php include('db_conn.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Tracking System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container mt-5">
    <h2 class="text-center mb-4">📞📬 Incoming & Outgoing Tracker</h2>

    <!-- Add Record Form -->
    <form action="save.php" method="POST" class="card p-4 mb-5 shadow-sm">
      <div class="row mb-3">
        <div class="col-md-3">
          <label class="form-label">Type</label>
          <select name="type" class="form-select" required>
            <option value="">Select Type</option>
            <option value="Call">Call</option>
            <option value="Letter">Letter</option>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Direction</label>
          <select name="direction" class="form-select" required>
            <option value="">Select</option>
            <option value="Incoming">Incoming</option>
            <option value="Outgoing">Outgoing</option>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Sender/Receiver</label>
          <input type="text" name="sender_receiver" class="form-control" required>
        </div>
        <div class="col-md-3">
          <label class="form-label">Subject</label>
          <input type="text" name="subject" class="form-control">
        </div>
      </div>
      <button type="submit" class="btn btn-primary w-100">Add Record</button>
    </form>

    <!-- Display Records -->
    <div class="card shadow-sm p-3">
      <h4 class="mb-3">All Records</h4>
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Type</th>
            <th>Direction</th>
            <th>Sender/Receiver</th>
            <th>Subject</th>
            <th>Date/Time</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php
          $sql = "SELECT * FROM user ORDER BY date_time DESC";
          $result = $conn->query($sql);

          if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
              echo "<tr>
                      <td>{$row['id']}</td>
                      <td>{$row['type']}</td>
                      <td>{$row['direction']}</td>
                      <td>{$row['sender_reciever']}</td>
                      <td>{$row['subject']}</td>
                      <td>{$row['date_time']}</td>
                      <td>
                        <a href='edit.php?id={$row['id']}' class='btn btn-warning btn-sm'>Edit</a>
                        <a href='delete.php?id={$row['id']}' class='btn btn-danger btn-sm'>Delete</a>
                        <a href='print.php?id={$row['id']}' target='_blank' class='btn btn-secondary btn-sm'>Print</a>
                      </td>
                    </tr>";
            }
          } else {
            echo "<tr><td colspan='7' class='text-center'>No records found</td></tr>";
          }
        ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
