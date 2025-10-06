<?php include "db.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Offers Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>

.back-btn {
        position: absolute;
        top: 20px;
        left: 20px;
        background: #6c757d;
        color: white;
        padding: 8px 14px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
        transition: 0.3s;
    }
    .back-btn:hover {
        background: #5a6268;
    }

    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 20px;
      background: #f9f9f9;
    }

    h2 {
      text-align: center;
      color: #800000;
      margin-bottom: 20px;
      flex: 1;
    }

    .top-bar {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
      gap: 10px;
    }

    .logout-btn {
      background: #d9534f;
      color: #fff;
      padding: 8px 16px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      text-decoration: none;
      font-size: 14px;
      transition: 0.3s;
    }

    .logout-btn:hover {
      background: #c9302c;
    }

    form {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      background: #fff;
      padding: 15px;
      border-radius: 6px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      margin-bottom: 20px;
    }

    form input, form button {
      flex: 1 1 200px;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 4px;
      font-size: 14px;
    }

    form button {
      background: #800000;
      color: #fff;
      cursor: pointer;
      transition: 0.3s;
    }

    form button:hover {
      background: #a00000;
    }

    .table-container {
      overflow-x: auto;
      background: #fff;
      padding: 15px;
      border-radius: 6px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      min-width: 700px;
    }

    th, td {
      border: 1px solid #ddd;
      padding: 10px;
      text-align: center;
      font-size: 14px;
    }

    th {
      background: #800000;
      color: #fff;
    }

    td a {
      margin: 0 5px;
      padding: 5px 10px;
      border-radius: 4px;
      text-decoration: none;
      font-size: 12px;
      display: inline-block;
    }

    td a:first-child {
      background: #5bc0de;
      color: #fff;
    }

    td a:last-child {
      background: #d9534f;
      color: #fff;
    }

    td a:hover {
      opacity: 0.8;
    }

    /* ✅ Mobile Responsiveness */
    @media(max-width: 768px) {
      .top-bar {
        flex-direction: column;
        text-align: center;
      }

      form {
        flex-direction: column;
      }

      form input, form button {
        width: 100%;
      }

      table {
        min-width: unset;
      }

      th, td {
        font-size: 12px;
        padding: 8px;
      }

      .logout-btn {
        font-size: 12px;
        padding: 6px 12px;
      }
    }

    /* ✅ Extra Small Devices */
    @media(max-width: 500px) {
      table, thead, tbody, th, td, tr {
        display: block;
      }

      thead {
        display: none;
      }

      tr {
        margin-bottom: 15px;
        border: 1px solid #ddd;
        border-radius: 6px;
        background: #fff;
        padding: 10px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
      }

      td {
        text-align: left;
        padding: 8px 10px;
        border: none;
        position: relative;
      }

      td:before {
        content: attr(data-label);
        font-weight: bold;
        display: block;
        margin-bottom: 5px;
        color: #800000;
      }
    }
  </style>
</head>
<body>

<a href="admin-dashboard.php" class="back-btn"><i class="fa fa-arrow-left"></i> Back</a>

  <div class="top-bar">
    <h2>Manage Offers</h2>
    <!-- <a href="offers.php" class="logout-btn">Logout</a> -->
  </div>

  <form action="save_offer.php" method="POST" enctype="multipart/form-data">
  <input type="text" name="title" placeholder="Offer Title" required>
  <input type="text" name="description" placeholder="Offer Description" required>
  <input type="date" name="valid_until" required>
  <input type="file" name="image" accept="image/*" required>
  <button type="submit">Add Offer</button>
</form>

  <div class="table-container">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Title</th>
          <th>Description</th>
          <th>Image</th>
          <!-- <th>Discount %</th> -->
          <th>Valid Until</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php
        $result = $conn->query("SELECT * FROM offers ORDER BY id DESC");
        if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              echo "<tr>
    <td data-label='ID'>{$row['id']}</td>
    <td data-label='Title'>{$row['title']}</td>
    <td data-label='Description'>{$row['description']}</td>
    <td data-label='Image'>";
      if (!empty($row['image'])) {
          echo "<img src='uploads/{$row['image']}' alt='Offer Image' width='80'>";
      } else {
          echo "No Image";
      }
echo "</td>
    <td data-label='Valid Until'>{$row['valid_until']}</td>
    <td data-label='Status'>".($row['status'] ? "Active" : "Inactive")."</td>
    <td data-label='Actions'>
      <a href='toggle_offer.php?id={$row['id']}&status={$row['status']}'>Toggle</a>
      <a href='delete_offer.php?id={$row['id']}'>Delete</a>
    </td>
</tr>";
          }
        } else {
          echo "<tr><td colspan='7'>No offers available</td></tr>";
        }
      ?>
      </tbody>
    </table>
  </div>

</body>
</html>
