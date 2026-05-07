<?php include('connexion.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="keywords" content="pharmacy management, medicines, sales, patients, pharmacare">
    <meta name="description" content="PharmaCare - Simple pharmacy management system">
    <title>PharmaCare</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <div class="nav-brand">
        <span class="brand-icon">⚕</span>
        <span class="brand-name">PharmaCare</span>
    </div>
    <div class="nav-links">
        <a href="index.php" class="nav-link active">Home</a>
        <a href="visitor.php" class="nav-link">Visitor</a>
        <a href="vendor.php" class="nav-link">Vendor</a>
        <a href="patient.php" class="nav-link">Patient</a>
    </div>
</nav>

<div class="container">

    <div class="hero">
        <div class="hero-badge">Pharmacy Management</div>
        <h1>Welcome to <em>PharmaCare</em></h1>
        <p>A simple system to manage medicines, sales, vendors, and patients.</p>
        <div class="hero-btns">
            <a href="vendor.php" class="btn">Vendor Area</a>
            <a href="visitor.php" class="btn btn-outline">Browse Medicines</a>
        </div>
    </div>

    <?php
    $nb_vendors  = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM vendor"));
    $nb_meds     = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM medicine"));
    $nb_patients = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM patient"));
    $nb_sales    = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM sale"));
    ?>

    <div class="stats-row">
        <div class="stat-box">
            <div class="stat-number"><?php echo $nb_vendors; ?></div>
            <div class="stat-label">Vendors</div>
        </div>
        <div class="stat-box">
            <div class="stat-number"><?php echo $nb_meds; ?></div>
            <div class="stat-label">Medicines</div>
        </div>
        <div class="stat-box">
            <div class="stat-number"><?php echo $nb_patients; ?></div>
            <div class="stat-label">Patients</div>
        </div>
        <div class="stat-box">
            <div class="stat-number"><?php echo $nb_sales; ?></div>
            <div class="stat-label">Sales</div>
        </div>
    </div>

    <h2>Quick Access</h2>
    <table>
        <thead>
            <tr>
                <th>Page</th>
                <th>Description</th>
                <th>Link</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Visitor</td>
                <td>Browse available medicines (no login needed)</td>
                <td><a class="link-edit" href="visitor.php">Open</a></td>
            </tr>
            <tr>
                <td>Vendor</td>
                <td>Manage vendors, medicines, and sales</td>
                <td><a class="link-edit" href="vendor.php">Open</a></td>
            </tr>
            <tr>
                <td>Patient</td>
                <td>Manage patient records and print the list</td>
                <td><a class="link-edit" href="patient.php">Open</a></td>
            </tr>
        </tbody>
    </table>

</div>

<footer>
    PharmaCare &mdash; DAW Project &mdash; L2 INF G04 &mdash; UHBC FSEI
</footer>

</body>
</html>
