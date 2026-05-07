<?php include('connexion.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PharmaCare - Medicines</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <div class="nav-brand">
        <span class="brand-icon">⚕</span>
        <span class="brand-name">PharmaCare</span>
    </div>
    <div class="nav-links">
        <a href="index.php" class="nav-link">Home</a>
        <a href="visitor.php" class="nav-link active">Visitor</a>
        <a href="vendor.php" class="nav-link">Vendor</a>
        <a href="patient.php" class="nav-link">Patient</a>
    </div>
</nav>

<div class="container">

    <h1>Medicine Catalogue</h1>
    <p>Browse available medicines. For purchases, please contact a vendor.</p>

    <form method="GET" action="visitor.php">
        <div class="search-row">
            <input type="text" name="search" placeholder="Search by name or category..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
            <input type="submit" value="Search">
        </div>
    </form>

    <?php
    if (!empty($_GET['search'])) {
        $s = mysqli_real_escape_string($conn, $_GET['search']);
        $result = mysqli_query($conn, "SELECT * FROM medicine WHERE name LIKE '%$s%' OR category LIKE '%$s%'");
    } else {
        $result = mysqli_query($conn, "SELECT * FROM medicine");
    }
    ?>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Description</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['category']; ?></td>
                <td><?php echo $row['price']; ?> DA</td>
                <td><?php echo $row['stock']; ?></td>
                <td><?php echo $row['description']; ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

</div>

<footer>
    PharmaCare &mdash; DAW Project &mdash; L2 INF G04 &mdash; UHBC FSEI
</footer>

</body>
</html>
