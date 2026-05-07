<?php include('connexion.php'); ?>
<?php
$message = "";

if (isset($_POST['add_vendor'])) {
    $name      = mysqli_real_escape_string($conn, $_POST['name']);
    $firstname = mysqli_real_escape_string($conn, $_POST['firstname']);
    $email     = mysqli_real_escape_string($conn, $_POST['email']);
    $phone     = mysqli_real_escape_string($conn, $_POST['phone']);
    mysqli_query($conn, "INSERT INTO vendor (name, firstname, email, phone) VALUES ('$name','$firstname','$email','$phone')");
    $message = "Vendor added successfully.";
}

if (isset($_POST['edit_vendor'])) {
    $id        = (int)$_POST['id'];
    $name      = mysqli_real_escape_string($conn, $_POST['name']);
    $firstname = mysqli_real_escape_string($conn, $_POST['firstname']);
    $email     = mysqli_real_escape_string($conn, $_POST['email']);
    $phone     = mysqli_real_escape_string($conn, $_POST['phone']);
    mysqli_query($conn, "UPDATE vendor SET name='$name', firstname='$firstname', email='$email', phone='$phone' WHERE id=$id");
    $message = "Vendor updated successfully.";
}

if (isset($_GET['delete_vendor'])) {
    $id = (int)$_GET['delete_vendor'];
    mysqli_query($conn, "DELETE FROM vendor WHERE id=$id");
    $message = "Vendor deleted.";
}

if (isset($_POST['add_medicine'])) {
    $name     = mysqli_real_escape_string($conn, $_POST['med_name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $price    = (float)$_POST['price'];
    $stock    = (int)$_POST['stock'];
    $desc     = mysqli_real_escape_string($conn, $_POST['description']);
    mysqli_query($conn, "INSERT INTO medicine (name, category, price, stock, description) VALUES ('$name','$category','$price','$stock','$desc')");
    $message = "Medicine added successfully.";
}

if (isset($_POST['edit_medicine'])) {
    $id       = (int)$_POST['id'];
    $name     = mysqli_real_escape_string($conn, $_POST['med_name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $price    = (float)$_POST['price'];
    $stock    = (int)$_POST['stock'];
    $desc     = mysqli_real_escape_string($conn, $_POST['description']);
    mysqli_query($conn, "UPDATE medicine SET name='$name', category='$category', price='$price', stock='$stock', description='$desc' WHERE id=$id");
    $message = "Medicine updated successfully.";
}

if (isset($_GET['delete_medicine'])) {
    $id = (int)$_GET['delete_medicine'];
    mysqli_query($conn, "DELETE FROM medicine WHERE id=$id");
    $message = "Medicine deleted.";
}

if (isset($_POST['add_sale'])) {
    $med_id    = (int)$_POST['medicine_id'];
    $pat_id    = (int)$_POST['patient_id'];
    $ven_id    = (int)$_POST['vendor_id'];
    $qty       = (int)$_POST['quantity'];
    $med_price = mysqli_fetch_assoc(mysqli_query($conn, "SELECT price FROM medicine WHERE id=$med_id"))['price'];
    $total     = $med_price * $qty;
    $date      = date('Y-m-d');
    mysqli_query($conn, "INSERT INTO sale (medicine_id, patient_id, vendor_id, quantity, total, sale_date) VALUES ('$med_id','$pat_id','$ven_id','$qty','$total','$date')");
    mysqli_query($conn, "UPDATE medicine SET stock = stock - $qty WHERE id=$med_id");
    $message = "Sale recorded. Total: $total DA";
}

$edit_vendor   = null;
$edit_medicine = null;

if (isset($_GET['edit_vendor'])) {
    $id = (int)$_GET['edit_vendor'];
    $edit_vendor = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM vendor WHERE id=$id"));
}

if (isset($_GET['edit_medicine'])) {
    $id = (int)$_GET['edit_medicine'];
    $edit_medicine = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM medicine WHERE id=$id"));
}


$section = isset($_GET['section']) ? $_GET['section'] : 'vendors';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PharmaCare - Vendor Area</title>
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
        <a href="visitor.php" class="nav-link">Visitor</a>
        <a href="vendor.php" class="nav-link active">Vendor</a>
        <a href="patient.php" class="nav-link">Patient</a>
    </div>
</nav>

<div class="container">

    <h1>Vendor Area</h1>
    <p>Manage vendors, medicines, and sales from this page.</p>

    <?php if ($message != "") { ?>
        <div class="message"><?php echo $message; ?></div>
    <?php } ?>

    <h2>Vendors</h2>

    <form method="POST" action="vendor.php">
        <?php if ($edit_vendor) { ?>
            <input type="hidden" name="id" value="<?php echo $edit_vendor['id']; ?>">
        <?php } ?>
        <div class="form-row">
            <div>
                <label>Last Name</label>
                <input type="text" name="name" value="<?php echo $edit_vendor ? $edit_vendor['name'] : ''; ?>" required>
            </div>
            <div>
                <label>First Name</label>
                <input type="text" name="firstname" value="<?php echo $edit_vendor ? $edit_vendor['firstname'] : ''; ?>" required>
            </div>
            <div>
                <label>Email</label>
                <input type="email" name="email" value="<?php echo $edit_vendor ? $edit_vendor['email'] : ''; ?>">
            </div>
            <div>
                <label>Phone</label>
                <input type="text" name="phone" value="<?php echo $edit_vendor ? $edit_vendor['phone'] : ''; ?>">
            </div>
        </div>
        <?php if ($edit_vendor) { ?>
            <input type="submit" name="edit_vendor" value="Save Changes">
        <?php } else { ?>
            <input type="submit" name="add_vendor" value="Add Vendor">
        <?php } ?>
    </form>

    <br>

    <form method="GET" action="vendor.php">
        <div class="search-row">
            <input type="text" name="sv" placeholder="Search vendors..." value="<?php echo isset($_GET['sv']) ? htmlspecialchars($_GET['sv']) : ''; ?>">
            <input type="submit" value="Search">
        </div>
    </form>

    <table>
        <thead>
            <tr><th>#</th><th>Last Name</th><th>First Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php
        $sv = !empty($_GET['sv']) ? "%" . mysqli_real_escape_string($conn, $_GET['sv']) . "%" : "%";
        $res = mysqli_query($conn, "SELECT * FROM vendor WHERE name LIKE '$sv' OR firstname LIKE '$sv'");
        while ($row = mysqli_fetch_assoc($res)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['firstname']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['phone']; ?></td>
                <td>
                    <a class="link-edit" href="vendor.php?edit_vendor=<?php echo $row['id']; ?>">Edit</a>
                    &nbsp;|&nbsp;
                    <a class="link-delete" href="vendor.php?delete_vendor=<?php echo $row['id']; ?>" onclick="return confirm('Delete this vendor?')">Delete</a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <hr class="section-divider">


    <h2>Medicines</h2>

    <form method="POST" action="vendor.php">
        <?php if ($edit_medicine) { ?>
            <input type="hidden" name="id" value="<?php echo $edit_medicine['id']; ?>">
        <?php } ?>
        <div class="form-row">
            <div>
                <label>Medicine Name</label>
                <input type="text" name="med_name" value="<?php echo $edit_medicine ? $edit_medicine['name'] : ''; ?>" required>
            </div>
            <div>
                <label>Category</label>
                <select name="category">
                    <?php
                    $cats = ["Painkiller","Antibiotic","Vitamins","Antidiabetic","Cardiovascular","Other"];
                    foreach ($cats as $c) {
                        $sel = ($edit_medicine && $edit_medicine['category'] == $c) ? "selected" : "";
                        echo "<option value='$c' $sel>$c</option>";
                    }
                    ?>
                </select>
            </div>
            <div>
                <label>Price (DA)</label>
                <input type="number" name="price" step="0.01" value="<?php echo $edit_medicine ? $edit_medicine['price'] : ''; ?>">
            </div>
            <div>
                <label>Stock</label>
                <input type="number" name="stock" value="<?php echo $edit_medicine ? $edit_medicine['stock'] : ''; ?>">
            </div>
        </div>
        <label>Description</label>
        <textarea name="description" rows="2"><?php echo $edit_medicine ? $edit_medicine['description'] : ''; ?></textarea>
        <?php if ($edit_medicine) { ?>
            <input type="submit" name="edit_medicine" value="Save Changes">
        <?php } else { ?>
            <input type="submit" name="add_medicine" value="Add Medicine">
        <?php } ?>
    </form>

    <br>

    <form method="GET" action="vendor.php">
        <div class="search-row">
            <input type="text" name="sm" placeholder="Search medicines..." value="<?php echo isset($_GET['sm']) ? htmlspecialchars($_GET['sm']) : ''; ?>">
            <input type="submit" value="Search">
        </div>
    </form>

    <table>
        <thead>
            <tr><th>#</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Description</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php
        $sm = !empty($_GET['sm']) ? "%" . mysqli_real_escape_string($conn, $_GET['sm']) . "%" : "%";
        $res = mysqli_query($conn, "SELECT * FROM medicine WHERE name LIKE '$sm' OR category LIKE '$sm'");
        while ($row = mysqli_fetch_assoc($res)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['category']; ?></td>
                <td><?php echo $row['price']; ?> DA</td>
                <td><?php echo $row['stock']; ?></td>
                <td><?php echo $row['description']; ?></td>
                <td>
                    <a class="link-edit" href="vendor.php?edit_medicine=<?php echo $row['id']; ?>">Edit</a>
                    &nbsp;|&nbsp;
                    <a class="link-delete" href="vendor.php?delete_medicine=<?php echo $row['id']; ?>" onclick="return confirm('Delete this medicine?')">Delete</a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <hr class="section-divider">


    <h2>Record a Sale</h2>

    <form method="POST" action="vendor.php">
        <div class="form-row">
            <div>
                <label>Medicine</label>
                <select name="medicine_id" required>
                    <option value="">-- Select --</option>
                    <?php
                    $meds = mysqli_query($conn, "SELECT * FROM medicine");
                    while ($m = mysqli_fetch_assoc($meds)) {
                        echo "<option value='{$m['id']}'>{$m['name']} ({$m['price']} DA)</option>";
                    }
                    ?>
                </select>
            </div>
            <div>
                <label>Patient</label>
                <select name="patient_id" required>
                    <option value="">-- Select --</option>
                    <?php
                    $pats = mysqli_query($conn, "SELECT * FROM patient");
                    while ($p = mysqli_fetch_assoc($pats)) {
                        echo "<option value='{$p['id']}'>{$p['name']} {$p['firstname']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div>
                <label>Vendor</label>
                <select name="vendor_id" required>
                    <option value="">-- Select --</option>
                    <?php
                    $vens = mysqli_query($conn, "SELECT * FROM vendor");
                    while ($v = mysqli_fetch_assoc($vens)) {
                        echo "<option value='{$v['id']}'>{$v['name']} {$v['firstname']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div>
                <label>Quantity</label>
                <input type="number" name="quantity" min="1" required>
            </div>
        </div>
        <input type="submit" name="add_sale" value="Record Sale">
    </form>

    <br>

    <h2>Sales History</h2>
    <table>
        <thead>
            <tr><th>#</th><th>Medicine</th><th>Patient</th><th>Vendor</th><th>Qty</th><th>Total</th><th>Date</th></tr>
        </thead>
        <tbody>
        <?php
        $res = mysqli_query($conn, "
            SELECT s.id, m.name AS medicine, CONCAT(p.name,' ',p.firstname) AS patient,
                   CONCAT(v.name,' ',v.firstname) AS vendor, s.quantity, s.total, s.sale_date
            FROM sale s
            JOIN medicine m ON s.medicine_id = m.id
            JOIN patient p ON s.patient_id = p.id
            JOIN vendor v ON s.vendor_id = v.id
            ORDER BY s.id DESC
        ");
        while ($row = mysqli_fetch_assoc($res)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['medicine']; ?></td>
                <td><?php echo $row['patient']; ?></td>
                <td><?php echo $row['vendor']; ?></td>
                <td><?php echo $row['quantity']; ?></td>
                <td><?php echo $row['total']; ?> DA</td>
                <td><?php echo $row['sale_date']; ?></td>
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
