<?php include('connexion.php'); ?>
<?php
$message = "";

if (isset($_POST['add_patient'])) {
    $name      = mysqli_real_escape_string($conn, $_POST['name']);
    $firstname = mysqli_real_escape_string($conn, $_POST['firstname']);
    $birthdate = $_POST['birthdate'];
    $phone     = mysqli_real_escape_string($conn, $_POST['phone']);
    $address   = mysqli_real_escape_string($conn, $_POST['address']);
    $notes     = mysqli_real_escape_string($conn, $_POST['notes']);
    mysqli_query($conn, "INSERT INTO patient (name, firstname, birthdate, phone, address, notes) VALUES ('$name','$firstname','$birthdate','$phone','$address','$notes')");
    $message = "Patient added successfully.";
}

if (isset($_POST['edit_patient'])) {
    $id        = (int)$_POST['id'];
    $name      = mysqli_real_escape_string($conn, $_POST['name']);
    $firstname = mysqli_real_escape_string($conn, $_POST['firstname']);
    $birthdate = $_POST['birthdate'];
    $phone     = mysqli_real_escape_string($conn, $_POST['phone']);
    $address   = mysqli_real_escape_string($conn, $_POST['address']);
    $notes     = mysqli_real_escape_string($conn, $_POST['notes']);
    mysqli_query($conn, "UPDATE patient SET name='$name', firstname='$firstname', birthdate='$birthdate', phone='$phone', address='$address', notes='$notes' WHERE id=$id");
    $message = "Patient updated successfully.";
}

if (isset($_GET['delete_patient'])) {
    $id = (int)$_GET['delete_patient'];
    mysqli_query($conn, "DELETE FROM patient WHERE id=$id");
    $message = "Patient deleted.";
}

$edit_data = null;
if (isset($_GET['edit_patient'])) {
    $id = (int)$_GET['edit_patient'];
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM patient WHERE id=$id"));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PharmaCare - Patients</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar no-print">
    <div class="nav-brand">
        <span class="brand-icon">⚕</span>
        <span class="brand-name">PharmaCare</span>
    </div>
    <div class="nav-links">
        <a href="index.php" class="nav-link">Home</a>
        <a href="visitor.php" class="nav-link">Visitor</a>
        <a href="vendor.php" class="nav-link">Vendor</a>
        <a href="patient.php" class="nav-link active">Patient</a>
    </div>
</nav>

<div class="container">

    <h1>Patient Records</h1>
    <p>Add, edit, search, and print the patient list.</p>

    <?php if ($message != "") { ?>
        <div class="message no-print"><?php echo $message; ?></div>
    <?php } ?>

    
    <h2 class="no-print"><?php echo $edit_data ? "Edit Patient" : "Add a Patient"; ?></h2>
    <form method="POST" action="patient.php" class="no-print">
        <?php if ($edit_data) { ?>
            <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
        <?php } ?>
        <div class="form-row">
            <div>
                <label>Last Name</label>
                <input type="text" name="name" value="<?php echo $edit_data ? $edit_data['name'] : ''; ?>" required>
            </div>
            <div>
                <label>First Name</label>
                <input type="text" name="firstname" value="<?php echo $edit_data ? $edit_data['firstname'] : ''; ?>" required>
            </div>
            <div>
                <label>Date of Birth</label>
                <input type="date" name="birthdate" value="<?php echo $edit_data ? $edit_data['birthdate'] : ''; ?>">
            </div>
            <div>
                <label>Phone</label>
                <input type="text" name="phone" value="<?php echo $edit_data ? $edit_data['phone'] : ''; ?>">
            </div>
        </div>
        <label>Address</label>
        <input type="text" name="address" value="<?php echo $edit_data ? $edit_data['address'] : ''; ?>">
        <label>Notes / Medical History</label>
        <textarea name="notes" rows="2"><?php echo $edit_data ? $edit_data['notes'] : ''; ?></textarea>

        <?php if ($edit_data) { ?>
            <input type="submit" name="edit_patient" value="Save Changes">
        <?php } else { ?>
            <input type="submit" name="add_patient" value="Add Patient">
        <?php } ?>
    </form>

    <br class="no-print">

    
    <form method="GET" action="patient.php" class="no-print">
        <div class="search-row">
            <input type="text" name="search" placeholder="Search by name..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
            <input type="submit" value="Search">
            <button type="button" class="btn btn-outline" onclick="window.print()">Print List</button>
        </div>
    </form>

    
    <h2>Patient List</h2>
    <?php
    if (!empty($_GET['search'])) {
        $s = mysqli_real_escape_string($conn, $_GET['search']);
        $result = mysqli_query($conn, "SELECT * FROM patient WHERE name LIKE '%$s%' OR firstname LIKE '%$s%'");
    } else {
        $result = mysqli_query($conn, "SELECT * FROM patient");
    }
    ?>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Last Name</th>
                <th>First Name</th>
                <th>Date of Birth</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Notes</th>
                <th class="no-print">Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['firstname']; ?></td>
                <td><?php echo $row['birthdate']; ?></td>
                <td><?php echo $row['phone']; ?></td>
                <td><?php echo $row['address']; ?></td>
                <td><?php echo $row['notes']; ?></td>
                <td class="no-print">
                    <a class="link-edit" href="patient.php?edit_patient=<?php echo $row['id']; ?>">Edit</a>
                    &nbsp;|&nbsp;
                    <a class="link-delete" href="patient.php?delete_patient=<?php echo $row['id']; ?>" onclick="return confirm('Delete this patient?')">Delete</a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

</div>

<footer class="no-print">
    PharmaCare &mdash; DAW Project &mdash; L2 INF G04 &mdash; UHBC FSEI
</footer>

</body>
</html>
