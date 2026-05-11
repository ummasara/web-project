<?php
$pageTitle = 'Cars';
include 'header.php';

$conn = new mysqli('localhost','root','','used_car_system');
if ($conn->connect_error) die("DB Error");

$editing = false;

if($role == 'admin'){
    if(isset($_POST['add'])){
        $stmt = $conn->prepare("INSERT INTO Car (Make, Model, Year, Price, Status) VALUES (?,?,?,?,'Available')");
        $stmt->bind_param("ssid", $_POST['make'], $_POST['model'], $_POST['year'], $_POST['price']);
        $stmt->execute();
        header("Location: cars.php"); exit;
    }
    if(isset($_POST['save'])){
        $stmt = $conn->prepare("UPDATE Car SET Make=?, Model=?, Year=?, Price=?, Status=? WHERE Car_ID=?");
        $stmt->bind_param("ssidsi", $_POST['make'], $_POST['model'], $_POST['year'], $_POST['price'], $_POST['status'], $_POST['id']);
        $stmt->execute();
        header("Location: cars.php"); exit;
    }
    if(isset($_GET['edit'])){
        $editing = true;
        $id = intval($_GET['edit']);
        $row = $conn->query("SELECT * FROM Car WHERE Car_ID=$id")->fetch_assoc();
    }
    if(isset($_GET['delete'])){
        $id = intval($_GET['delete']);
        $conn->query("DELETE FROM Car WHERE Car_ID=$id");
        header("Location: cars.php"); exit;
    }
}

if($role == 'customer' && isset($_POST['request_buy'])){
    $car_id = intval($_POST['car_id']);
    $customer_id = $_SESSION['customer_id'];

    $check = $conn->prepare("SELECT * FROM purchase_requests WHERE Car_ID=? AND Customer_ID=? AND Status='Pending'");
    $check->bind_param("ii", $car_id, $customer_id);
    $check->execute();
    $check->store_result();

    if($check->num_rows > 0){
        $msg_error = "You already have a pending request for this car.";
    } else {
        $stmt = $conn->prepare("INSERT INTO purchase_requests (Car_ID, Customer_ID) VALUES (?,?)");
        $stmt->bind_param("ii", $car_id, $customer_id);
        $stmt->execute();
        $msg_success = "Request submitted to admin successfully!";
    }
}

if($role == 'admin'){
    $cars = $conn->query("SELECT * FROM Car ORDER BY Car_ID DESC");
} else {
    $cars = $conn->query("SELECT * FROM Car WHERE Status='Available' ORDER BY Car_ID DESC");
}
?>

<h2><?= $role == 'admin' ? 'Manage Cars' : 'Available Cars' ?></h2>

<?php if(isset($msg_success)): ?>
<p style="color:green; font-weight:bold; font-size:16px; padding:10px; background:#d4edda; border-radius:5px;">
    ✅ <?= htmlspecialchars($msg_success) ?>
</p>
<?php endif; ?>
<?php if(isset($msg_error)): ?>
<p style="color:red; font-weight:bold; font-size:16px; padding:10px; background:#f8d7da; border-radius:5px;">
    ❌ <?= htmlspecialchars($msg_error) ?>
</p>
<?php endif; ?>

<?php if($role == 'admin'): ?>
<div style="background:white; padding:20px; border-radius:8px; margin-bottom:20px; box-shadow:0 2px 5px rgba(0,0,0,0.1);">
    <h3 style="margin-top:0;"><?= $editing ? '✏️ Edit Car' : '➕ Add New Car' ?></h3>
    <form method="post">
        <?php if($editing): ?>
            <input type="hidden" name="id" value="<?= $row['Car_ID'] ?>">
        <?php endif; ?>
        <input type="text" name="make" placeholder="Make (e.g. Toyota)" required
               value="<?= $editing ? htmlspecialchars($row['Make']) : '' ?>">
        <input type="text" name="model" placeholder="Model (e.g. Camry)" required
               value="<?= $editing ? htmlspecialchars($row['Model']) : '' ?>">
        <input type="number" name="year" placeholder="Year (e.g. 2022)" min="1900" max="2099" required
               value="<?= $editing ? $row['Year'] : '' ?>">
        <input type="number" step="0.01" name="price" placeholder="Price in $ (e.g. 15000)" required
               value="<?= $editing ? $row['Price'] : '' ?>">
        <?php if($editing): ?>
        <label style="font-weight:bold; display:block; margin-top:8px;">Status:</label>
        <select name="status">
            <option value="Available" <?= $row['Status']=='Available' ? 'selected' : '' ?>>✅ Available</option>
            <option value="Sold"      <?= $row['Status']=='Sold'      ? 'selected' : '' ?>>❌ Sold</option>
        </select>
        <?php endif; ?>
        <button type="submit" name="<?= $editing ? 'save' : 'add' ?>"
                style="background:#28a745; color:white; border:none; padding:10px;
                       border-radius:5px; cursor:pointer; font-size:16px; margin-top:5px;">
            <?= $editing ? '💾 Save Changes' : '➕ Add Car' ?>
        </button>
        <?php if($editing): ?>
        <a href="cars.php"
           style="display:block; text-align:center; margin-top:10px; color:red; text-decoration:none;">
            ✖ Cancel
        </a>
        <?php endif; ?>
    </form>
</div>
<?php endif; ?>

<table>
    <tr>
        <th>ID</th>
        <th>Make</th>
        <th>Model</th>
        <th>Year</th>
        <th>Price</th>
        <th>Status</th>
        <th><?= $role == 'admin' ? 'Actions' : 'Action' ?></th>
    </tr>
    <?php
    $car_count = 0;
    while($c = $cars->fetch_assoc()):
        $car_count++;
    ?>
    <tr>
        <td><?= htmlspecialchars($c['Car_ID']) ?></td>
        <td><?= htmlspecialchars($c['Make']) ?></td>
        <td><?= htmlspecialchars($c['Model']) ?></td>
        <td><?= htmlspecialchars($c['Year']) ?></td>
        <td>$<?= number_format($c['Price'], 2) ?></td>
        <td>
            <?php if($c['Status'] == 'Available'): ?>
                <span style="color:green; font-weight:bold;">✅ Available</span>
            <?php else: ?>
                <span style="color:red; font-weight:bold;">❌ Sold</span>
            <?php endif; ?>
        </td>
        <td>
            <?php if($role == 'admin'): ?>
                <a href="?edit=<?= $c['Car_ID'] ?>" class="edit-btn">✏️ Edit</a>
                <a href="?delete=<?= $c['Car_ID'] ?>" class="delete-btn"
                   onclick="return confirm('Delete this car?')">🗑️ Delete</a>
            <?php else: ?>
                <form method="post" style="margin:0;">
                    <input type="hidden" name="car_id" value="<?= $c['Car_ID'] ?>">
                    <button type="submit" name="request_buy"
                            style="background:#007bff; color:white; border:none; padding:6px 14px;
                                   border-radius:4px; cursor:pointer; font-weight:bold;">
                        🛒 Request to Buy
                    </button>
                </form>
            <?php endif; ?>
        </td>
    </tr>
    <?php endwhile; ?>
    <?php if($car_count == 0): ?>
    <tr>
        <td colspan="7" style="text-align:center; padding:30px; color:#888; font-size:16px;">
            <?= $role == 'admin' ? '📭 No cars added yet. Add your first car above.' : '📭 No available cars at the moment. Please check back later.' ?>
        </td>
    </tr>
    <?php endif; ?>
</table>

<?php include 'footer.php'; ?>