<?php
$pageTitle = 'Cars';
include 'header.php';

$conn = new mysqli('localhost','root','','used_car_system');
if ($conn->connect_error) die("DB Error");

if($role=='admin'){
    $cars = $conn->query("SELECT * FROM Car");
}else{
    $cars = $conn->query("SELECT * FROM Car WHERE Status='Available'");
}

$editing=false;
if($role=='admin'){
    if(isset($_POST['add'])){
        $stmt=$conn->prepare("INSERT INTO Car (Make, Model, Year, Status) VALUES (?,?,?,?)");
        $stmt->bind_param("ssis", $_POST['make'], $_POST['model'], $_POST['year'], $_POST['status']);
        $stmt->execute();
    }
    if(isset($_POST['save'])){
        $stmt=$conn->prepare("UPDATE Car SET Make=?, Model=?, Year=?, Status=? WHERE Car_ID=?");
        $stmt->bind_param("ssisi", $_POST['make'], $_POST['model'], $_POST['year'], $_POST['status'], $_POST['id']);
        $stmt->execute();
    }
    if(isset($_GET['edit'])){
        $editing=true;
        $id=intval($_GET['edit']);
        $row=$conn->query("SELECT * FROM Car WHERE Car_ID=$id")->fetch_assoc();
    }
    if(isset($_GET['delete'])){
        $id=intval($_GET['delete']);
        $conn->query("DELETE FROM Car WHERE Car_ID=$id");
    }
}
?>

<h2>Cars</h2>
<?php if($role=='admin'): ?>
<h3><?= $editing?'Edit Car':'Add New Car' ?></h3>
<form method="post">
<?php if($editing): ?><input type="hidden" name="id" value="<?= $row['Car_ID'] ?>"><?php endif; ?>
<input type="text" name="make" placeholder="Make" required value="<?= $editing?$row['Make']:'' ?>">
<input type="text" name="model" placeholder="Model" required value="<?= $editing?$row['Model']:'' ?>">
<input type="number" name="year" placeholder="Year" required value="<?= $editing?$row['Year']:'' ?>">
<select name="status">
    <option value="Available" <?= $editing && $row['Status']=='Available'?'selected':'' ?>>Available</option>
    <option value="Sold" <?= $editing && $row['Status']=='Sold'?'selected':'' ?>>Sold</option>
</select>
<button type="submit" name="<?= $editing?'save':'add' ?>"><?= $editing?'Save':'Add Car' ?></button>
</form>
<?php endif; ?>

<table>
<tr><th>ID</th><th>Make</th><th>Model</th><th>Year</th><th>Status</th><?php if($role=='admin'): ?><th>Actions</th><?php endif; ?></tr>
<?php while($c=$cars->fetch_assoc()): ?>
<tr>
<td><?= $c['Car_ID'] ?></td>
<td><?= htmlspecialchars($c['Make']) ?></td>
<td><?= htmlspecialchars($c['Model']) ?></td>
<td><?= $c['Year'] ?></td>
<td><?= $c['Status'] ?></td>
<?php if($role=='admin'): ?>
<td>
<a href="?edit=<?= $c['Car_ID'] ?>" class="edit-btn">Edit</a>
<a href="?delete=<?= $c['Car_ID'] ?>" class="delete-btn" onclick="return confirm('Delete?')">Delete</a>
</td>
<?php endif; ?>
</tr>
<?php endwhile; ?>
</table>

<?php include 'footer.php'; ?>