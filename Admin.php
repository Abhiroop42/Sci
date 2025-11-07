<?php
// ✅ Database Connection
$conn = new mysqli("localhost", "root", "Abhiroop@7767", "sci_conference");
if ($conn->connect_error) {
    die("<p style='color:red;'>❌ Connection failed: " . $conn->connect_error . "</p>");
}

// ✅ Update payment status when button clicked
if (isset($_GET['id']) && isset($_GET['update'])) {
    $id = intval($_GET['id']);
    $new_status = $conn->real_escape_string($_GET['update']);
    $conn->query("UPDATE sci_2025_reg_tbl SET pay_status = '$new_status' WHERE srno = $id");
    header("Location: Admin.php"); // Refresh
    exit();
}

// ✅ Always fetch data — filters optional
$where = [];
if (!empty($_GET['category'])) {
    $category = $conn->real_escape_string($_GET['category']);
    $where[] = "cata = '$category'";
}
if (!empty($_GET['country'])) {
    $country = $conn->real_escape_string($_GET['country']);
    
    // 💡 CORRECTED LOGIC FOR INTERNATIONAL FILTER
    if ($country === 'Non-India') {
        $where[] = "country != 'India'"; // Filters for all non-Indian countries
    } else {
        $where[] = "country = '$country'"; // Filters for 'India' or any specific country name
    }
}
if (!empty($_GET['pay_status'])) {
    $pay_status = $conn->real_escape_string($_GET['pay_status']);
    $where[] = "pay_status = '$pay_status'";
}

$query = "SELECT srno, fname1, lname1, email1, org, cata, country, pay_status FROM sci_2025_reg_tbl";
if (count($where) > 0) {
    $query .= " WHERE " . implode(" AND ", $where);
}
// Optional: limit rows (you can remove LIMIT to show all)
$query .= " ORDER BY srno ASC";

$result = $conn->query($query);
$message = ($result && $result->num_rows > 0)
    ? "✅ Connected & Data Loaded Successfully"
    : "⚠️ No records found in sci_2025_reg_tbl.";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>SCI 2025 - Admin Dashboard</title>
  <style>
    body {font-family: Arial, sans-serif; background-color: #f8f9fc; margin: 0;}
    header {background-color: #003366; color: #fff; padding: 15px; text-align: center;}
    .container {padding: 20px;}
    form {background: white; padding: 15px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);
          display: flex; flex-wrap: wrap; gap: 10px; align-items: center;}
    select, button {padding: 8px; border-radius: 5px; border: 1px solid #ccc; font-size: 14px;}
    table {width: 100%; border-collapse: collapse; margin-top: 20px; background: #fff;
           border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);}
    th, td {border: 1px solid #ddd; padding: 10px; text-align: center; font-size: 14px;}
    th {background-color: #003366; color: #fff;}
    tr:nth-child(even) {background-color: #f2f2f2;}
    .btn {padding: 5px 10px; border: none; border-radius: 4px; cursor: pointer; color: white; font-size: 13px; text-decoration: none;}
    .btn-paid {background-color: green;}
    .btn-unpaid {background-color: red;}
    .paid {color: green; font-weight: bold;}
    .unpaid {color: red; font-weight: bold;}
    .status {margin-top: 10px; font-weight: bold;}
  </style>
</head>
<body>

<header>
  <h2>📊 SCI 2025 - Admin Dashboard</h2>
</header>

<div class="container">

  <form method="GET">
    <label>Category:</label>
    <select name="category">
      <option value="">All</option>
      <option value="Author">Author</option>
      <option value="Industry">Industry</option>
      <option value="Government">Government</option>
      <option value="Academia">Academia</option>
      <option value="Next Gen HPC Experience">Next Gen HPC Experience</option>
    </select>

    <label>Country:</label>
    <select name="country">
      <option value="">All</option>
      <option value="India">India</option>
      <option value="Non-India">International</option>
    </select>

    <label>Payment:</label>
    <select name="pay_status">
      <option value="">All</option>
      <option value="Paid">Paid</option>
      <option value="Not Paid">Not Paid</option>
    </select>

    <button type="submit">Apply Filters</button>
  </form>

  <p class="status"><?= $message ?></p>

  <table>
    <tr>
      <th>ID</th>
      <th>Full Name</th>
      <th>Email</th>
      <th>Organization</th>
      <th>Category</th>
      <th>Country</th>
      <th>Payment Status</th>
      <th>Action</th>
    </tr>
    <?php
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $statusClass = strtolower($row['pay_status']) === 'paid' ? 'paid' : 'unpaid';
            $toggleStatus = strtolower($row['pay_status']) === 'paid' ? 'Not Paid' : 'Paid';
            $buttonClass = $toggleStatus === 'Paid' ? 'btn-paid' : 'btn-unpaid';

            echo "<tr>
                      <td>{$row['srno']}</td>
                      <td>{$row['fname1']} {$row['lname1']}</td>
                      <td>{$row['email1']}</td>
                      <td>{$row['org']}</td>
                      <td>{$row['cata']}</td>
                      <td>{$row['country']}</td>
                      <td class='{$statusClass}'>{$row['pay_status']}</td>
                      <td><a href='Admin.php?id={$row['srno']}&update={$toggleStatus}' class='btn {$buttonClass}'>{$toggleStatus}</a></td>
                    </tr>";
        }
    } else {
        echo "<tr><td colspan='8'>No records found</td></tr>";
    }
    ?>
  </table>

</div>
</body>
</html>

<?php
$conn->close(); // ✅ Close connection at end
?>