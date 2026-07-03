<?php
$conn = new mysqli("localhost", "root", "", "e_commerce");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle Add Item
if (isset($_POST['add'])) {
    $itemtypeid = intval($_POST['itemtypeid']);
    $itemname = $conn->real_escape_string($_POST['itemname']);
    $description = $conn->real_escape_string($_POST['description']);
    $unitprice = floatval($_POST['unitprice']);
    $quantity = intval($_POST['quantity']);
    $isactive = intval($_POST['isactive']);
    $imagePath = '';

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $targetDir = "uploads/";
        $imageName = time().'_'.basename($_FILES["image"]["name"]);
        $targetPath = $targetDir . $imageName;
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetPath)) {
            $imagePath = $conn->real_escape_string($targetPath);
        }
    }

    $sql = "INSERT INTO item_master 
        (itemtypeid, itemname, description, unitprice, quantity, isactive, image) 
        VALUES ($itemtypeid, '$itemname', '$description', $unitprice, $quantity, $isactive, '$imagePath')";
    $conn->query($sql);
    header("Location: item_master.php?msg=Item added successfully");
    exit;
}

// Handle Edit Item
if (isset($_POST['edit'])) {
    $id = intval($_POST['edit_item_id']);
    $itemtypeid = intval($_POST['edit_item_type']);
    $itemname = $conn->real_escape_string($_POST['edit_item_name']);
    $description = $conn->real_escape_string($_POST['edit_description']);
    $unitprice = floatval($_POST['edit_unitprice']);
    $quantity = intval($_POST['edit_quantity']);
    $isactive = intval($_POST['edit_isactive']);
    $imageSql = '';

    if (isset($_FILES['edit_image']) && $_FILES['edit_image']['error'] === UPLOAD_ERR_OK) {
        $targetDir = "uploads/";
        $imageName = time().'_'.basename($_FILES["edit_image"]["name"]);
        $targetPath = $targetDir . $imageName;
        if (move_uploaded_file($_FILES["edit_image"]["tmp_name"], $targetPath)) {
            $escaped = $conn->real_escape_string($targetPath);
            $imageSql = ", image = '$escaped'";
        }
    }

    $sql = "UPDATE item_master SET
        itemtypeid = $itemtypeid,
        itemname = '$itemname',
        description = '$description',
        unitprice = $unitprice,
        quantity = $quantity,
        isactive = $isactive
        $imageSql
        WHERE id = $id";
    $conn->query($sql);
    header("Location: item_master.php?msg=Item updated successfully");
    exit;
}

// Handle Delete
if (isset($_POST['delete'])) {
    $id = intval($_POST['delete_item_id']);
    $conn->query("UPDATE item_master SET isactive = 0 WHERE id = $id");

    header("Location: item_master.php?msg=Item deleted successfully");
    exit;
}

// Fetch items & types
$items = $conn->query("SELECT * FROM item_master WHERE isactive = 1");

$types = $conn->query("SELECT id, name FROM item_type WHERE isactive=1");
?>
<head>
    <meta charset="UTF-8">
    <title>Item Master</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
    <!-- Sidebar (same as before) -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="#" class="brand-link">
            <img src="dist/img/2.jpg" alt="Logo" class="brand-image img-circle elevation-3">
            <span class="brand-text font-weight-light"> e_commerce</span>
        </a>
        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <img src="dist/img/avatar04.png" class="img-circle elevation-2" alt="User Image">
                </div>
                <div class="info">
                    <a href="#" class="d-block"> jaynil </a>
                </div>
            </div>
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column">
                    <li class="nav-item">
                        <a href="dashboard.php" class="nav-link">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="order_master.php" class="nav-link">
                            <i class="nav-icon fas fa-shopping-cart"></i>
                            <p>Order Master</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="item_master.php" class="nav-link active">
                            <i class="nav-icon fas fa-box"></i>
                            <p>Item Master</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="admin_view_messages.php" class="nav-link">
                        <i class="nav-icon fas fa-envelope"></i>
                        <p>view messages </p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="item_type.php" class="nav-link">
                            <i class="nav-icon fas fa-tags"></i>
                            <p>Item Type</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="logout.php" class="nav-link">
                            <i class="nav-icon fas fa-sign-out-alt"></i>
                            <p>Logout</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>

    </aside>
    <div class="content-wrapper p-3">
        <section class="content-header">
            <h1>Item Master</h1>
            <a href="#" class="btn btn-primary mb-2" data-toggle="modal" data-target="#addItemModal">➕ Add New Item</a>
        </section>

        <section class="content">
  <table class="table table-bordered table-hover">
                <thead class="thead-dark">
                <tr>
                    <th>ID</th>
                    <th>Item Type ID</th>
                    <th>Item Name</th>
                    <th>Description</th>
                    <th>Unit Price</th>
                    <th>Quantity</th>
                    <th>Is Active</th>
                    <th>Image</th>
                    <th>Actions</th>
                    
                </tr>
                </thead>
                <tbody></tbody>
    <?php while ($row = $items->fetch_assoc()): ?>
      <tr>
        <td><?=$row['id']?></td>
        <td><?=$row['itemtypeid']?></td>
        <td><?=htmlspecialchars($row['itemname'])?></td>
        <td><?=htmlspecialchars($row['description'])?></td>
        <td><?=$row['unitprice']?></td>
        <td><?=$row['quantity']?></td>
        <td><?=$row['isactive'] ? 'Yes':'No'?></td>
        <td>
          <?php if ($row['image']): ?>
            <img src="<?=htmlspecialchars($row['image'])?>" width="60" height="60" alt="Item">
          <?php else: ?>
            —
          <?php endif; ?>
        </td>
        <td>
          <button class="btn btn-sm btn-warning open-edit" data-item='<?=htmlspecialchars(json_encode($row), ENT_QUOTES)?>'>✏️ Edit</button>
          <button class="btn btn-sm btn-danger open-delete" data-id="<?=$row['id']?>">🗑️ Delete</button>
        </td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
</div>

<!-- Add Item Modal -->
<div class="modal fade" id="addItemModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" enctype="multipart/form-data" class="modal-content">
      <div class="modal-header"><h5>Add New Item</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
      <div class="modal-body">
        <div class="form-group"><label>Item Type</label>
          <select name="itemtypeid" class="form-control" required>
            <option value="">--Select--</option>
            <?php foreach ($types as $t): ?>
              <option value="<?=$t['id']?>"><?=htmlspecialchars($t['name'])?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group"><label>Name</label><input name="itemname" class="form-control" required></div>
        <div class="form-group"><label>Description</label><textarea name="description" class="form-control" required></textarea></div>
        <div class="form-row">
          <div class="form-group col"><label>Unit Price</label><input type="number" step="0.01" name="unitprice" class="form-control" required></div>
          <div class="form-group col"><label>Quantity</label><input type="number" name="quantity" class="form-control" required></div>
        </div>
        <div class="form-group"><label>Is Active</label>
          <select name="isactive" class="form-control"><option value="1">Yes</option><option value="0">No</option></select>
        </div>
        <div class="form-group"><label>Image</label><input type="file" name="image" class="form-control-file" accept="image/*"></div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-success" name="add">Save</button>
        <button class="btn btn-secondary" data-dismiss="modal">Cancel</button>
      </div>
    </form>
  </div>
</div>

    <!-- Add Item Modal (unchanged) -->
    <div class="modal fade" id="addItemModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
        <form action="add_item.php" method="POST" enctype="multipart/form-data">

                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add New Item</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Item Type</label>
                            <select name="itemtypeid" class="form-control" required>
                                <option value="">-- Select Item Type --</option>
                                <?php
                                $conn2 = new mysqli("localhost", "root", "", "e_commerce");
                                $typeResult = $conn2->query("SELECT id, name FROM item_type WHERE isactive = 1");
                                while ($typeRow = $typeResult->fetch_assoc()) {
                                    echo "<option value='{$typeRow['id']}'>{$typeRow['name']}</option>";
                                }
                                $conn2->close();
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Item Name</label>
                            <input type="text" name="itemname" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control" required></textarea>
                        </div>
                        <div class="form-group">
                            <label>Unit Price</label>
                            <input type="number" step="0.01" name="unitprice" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Quantity</label>
                            <input type="number" name="quantity" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Is Active</label>
                            <select name="isactive" class="form-control">
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Item Image</label>
                            <input type="file" name="image" class="form-control-file" accept="image/*">
                            </div>
                        </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Save Item</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
<!-- Edit Item Modal -->
<div class="modal fade" id="editItemModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" enctype="multipart/form-data" class="modal-content">
      <input type="hidden" name="edit_item_id" id="edit_item_id">
      <div class="modal-header"><h5>Edit Item</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
      <div class="modal-body">
        <div class="form-group"><label>Item Type</label>
          <select name="edit_item_type" id="edit_item_type" class="form-control" required>
            <option value="">--Select--</option>
            <?php foreach ($types as $t): ?>
              <option value="<?=$t['id']?>"><?=htmlspecialchars($t['name'])?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group"><label>Name</label><input type="text" name="edit_item_name" id="edit_item_name" class="form-control" required></div>
        <div class="form-group"><label>Description</label><textarea name="edit_description" id="edit_description" class="form-control" required></textarea></div>
        <div class="form-row">
          <div class="form-group col"><label>Unit Price</label><input type="number" step="0.01" name="edit_unitprice" id="edit_unitprice" class="form-control" required></div>
          <div class="form-group col"><label>Quantity</label><input type="number" name="edit_quantity" id="edit_quantity" class="form-control" required></div>
        </div>
        <div class="form-group"><label>Is Active</label>
          <select name="edit_isactive" id="edit_isactive" class="form-control">
            <option value="1">Yes</option><option value="0">No</option>
          </select>
        </div>
        <div class="form-group"><label>Image</label><input type="file" name="edit_image" class="form-control-file" accept="image/*"></div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary" name="edit">Update</button>
        <button class="btn btn-secondary" data-dismiss="modal">Cancel</button>
      </div>
    </form>
  </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteItemModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" class="modal-content">
      <input type="hidden" name="delete_item_id" id="delete_item_id">
      <div class="modal-header"><h5>Confirm Delete</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
      <div class="modal-body">Are you sure you want to delete this item?</div>
      <div class="modal-footer">
        <button class="btn btn-danger" name="delete">Delete</button>
        <button class="btn btn-secondary" data-dismiss="modal">Cancel</button>
      </div>
    </form>
  </div>
</div>

<script>
$(function(){
  $('.open-edit').click(function(){
    let item = $(this).data('item');
    $('#edit_item_id').val(item.id);
    $('#edit_item_type').val(item.itemtypeid);
    $('#edit_item_name').val(item.itemname);
    $('#edit_description').val(item.description);
    $('#edit_unitprice').val(item.unitprice);
    $('#edit_quantity').val(item.quantity);
    $('#edit_isactive').val(item.isactive);
    $('#editItemModal').modal('show');
  });

  $('.open-delete').click(function(){
    $('#delete_item_id').val($(this).data('id'));
    $('#deleteItemModal').modal('show');
  });
});
</script>

</body>
</html>
