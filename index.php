<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
include "db.php";

$user_id = $_SESSION['user_id'];

# CREATE
if(isset($_POST['add'])){
    $desc = $_POST['description'];
    $amount = $_POST['amount'];

    $stmt = $conn->prepare("INSERT INTO transactions(user_id, description, amount) VALUES(?, ?, ?)");
    $stmt->bind_param("isi", $user_id, $desc, $amount);
    $stmt->execute();

    header("Location: index.php");
    exit();
}

# UPDATE
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $desc = $_POST['description'];
    $amount = $_POST['amount'];

    $stmt = $conn->prepare("UPDATE transactions SET description=?, amount=? WHERE id=? AND user_id=?");
    $stmt->bind_param("siii", $desc, $amount, $id, $user_id);
    $stmt->execute();

    header("Location: index.php");
    exit();
}

# DATA EDIT
$edit = false;
$row = null;

if(isset($_GET['edit'])){
    $id = $_GET['edit'];

    $stmt = $conn->prepare("SELECT * FROM transactions WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if($row){
        $edit = true;
    } else {
        header("Location: index.php");
        exit();
    }
}

# DELETE
if(isset($_GET['delete'])){
    $id = $_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM transactions WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $id, $user_id);
    $stmt->execute();

    header("Location: index.php");
    exit();
}

?>

<h2>Welcome, <?= htmlspecialchars($_SESSION['username']) ?> | <a href="logout.php">Logout</a></h2>
<h2>CRUD Transactions</h2>

<form method="POST">
    <input type="hidden" name="id" value="<?= $row['id'] ?? '' ?>">

    Description:
    <input type="text" name="description" value="<?= $row['description'] ?? '' ?>" required>

    Amount:
    <input type="number" name="amount" value="<?= $row['amount'] ?? '' ?>" required>

    <?php if($edit): ?>
        <button name="update">Update</button>
        <a href="index.php">Cancel</a>
    <?php else: ?>
        <button name="add">Add</button>
    <?php endif; ?>
</form>

<hr>

<h3>Your Transactions</h3>

<table border="1">
<tr>
    <th>ID</th>
    <th>Description</th>
    <th>Amount</th>
    <th>Action</th>
</tr>

<?php
$stmt = $conn->prepare("SELECT * FROM transactions WHERE user_id=? ORDER BY id DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

while($data = $result->fetch_assoc()):
?>
<tr>
    <td><?= $data['id'] ?></td>
    <td><?= htmlspecialchars($data['description']) ?></td>
    <td><?= $data['amount'] ?></td>
    <td>
        <a href="index.php?edit=<?= $data['id'] ?>">Edit</a> |
        <a href="index.php?delete=<?= $data['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
    </td>
</tr>
<?php endwhile; ?>
</table>