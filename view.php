<?php
include 'db.php';

// Handle Delete
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $result = $conn->query("SELECT photo FROM users WHERE id='$id'");
    $row = $result->fetch_assoc();
    if($row && file_exists("uploads/".$row['photo'])){
        unlink("uploads/".$row['photo']); // delete photo
    }
    $conn->query("DELETE FROM users WHERE id='$id'");
    header("Location: view.php");
    exit;
}

// Fetch all users
$result = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Users</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
  <h2>Registered Users</h2>
  <a href="index.php" class="back-link">Add New</a>

  <table>
    <tr>
      <th>ID</th>
      <th>Photo</th>
      <th>Name</th>
      <th>DOB</th>
      <th>Gender</th>
      <th>Email</th>
      <th>Phone</th>
      <th>Action</th>
    </tr>

    <?php while($row = $result->fetch_assoc()){ ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><img src="uploads/<?= $row['photo'] ?>" width="60" height="60" style="border-radius:10px;"></td>
        <td><?= $row['first_name'] . " " . $row['last_name'] ?></td>
        <td><?= $row['dob'] ?></td>
        <td><?= $row['gender'] ?></td>
        <td><?= $row['email'] ?></td>
        <td><?= $row['phone'] ?></td>
        <td><a href="view.php?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this user?')">Delete</a></td>
      </tr>
    <?php } ?>
  </table>
</div>

</body>
</html>
