<?php

// include "pdo.php";

// $search = trim($_GET["search"] ?? "");

// $sql = "select * from tbl_students";
// $stmt = $pdo->query($sql);
// $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// echo "<pre>";
// print_r($rows);
// echo "</pre>";
// ======================================================

// For search query "like"

include "pdo.php";

$search = trim($_GET["search"]);

$sql = "select * from tbl_students where std_name like :search";
$stmt = $pdo->prepare($sql);
$stmt->execute(array(":search" => "%" . $search . "%"));
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>students</title>
</head>

<body>
    <h1>Students</h1>
    <form action="index.php" method="get">
        <input type="text" name="search" placeholder="Search by name"
            value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit">Search</button>
    </form>
    <?php if ($search != "") { ?>
    <p>You searched for:
        <strong><?php echo htmlspecialchars($search); ?></strong>
    </p>
    <?php } ?>
    <?php if (count($rows) == 0) { ?>
    <p>No student found!</p>
    <?php } else {?>
    <table border="1" cellpadding="6">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Course</th>
            <th>Address</th>
        </tr>
        <?php foreach ($rows as $row) { ?>
        <tr>
            <td><?php echo htmlspecialchars($row["std_id"]); ?>
            </td>
            <td><?php echo htmlspecialchars($row["std_name"]); ?>
            </td>
            <td><?php echo htmlspecialchars($row["std_course"]); ?>
            </td>
            <td><?php echo htmlspecialchars($row["std_address"]); ?>
            </td>
        </tr>
        <?php }
        }?>
    </table>
</body>

</html>