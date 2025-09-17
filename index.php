<?php
//    start session to store data 
session_start();

//part 1 section 2 and 3 :Initialize it with at least two sample products,Each product must have these keys: id, name, description, price, category.
if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = [
        [
            'id' => 1,
            'name' => 'HP Laptop',
            'description' => 'Intel Core i3, 8GB RAM, 256GB SSD, Intel UHD Graphics',
            'price' => 300.50,
            'category' => 'Electronics',
            'image' => 'data:image/jpeg;base64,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',
        ],
        [
            'id' => 2,
            'name' => 'T-Shirt',
            'description' => '100% cotton, blue, size M',
            'price' => 19.99,
            'category' => 'Men Clothes',
            'image' => 'https://www.google.com/url?sa=i&url=https%3A%2F%2Fwww.freepik.com%2Fvectors%2Fblue-t-shirt&psig=AOvVaw3WlAnXLOqAGu_5q5ECZC0F&ust=1758053597726000&source=images&cd=vfe&opi=89978449&ved=0CBIQjRxqFwoTCIjeoMjK248DFQAAAAAdAAAAABAJ'

        ],
    ];
}

// define product array  to store products
$products = $_SESSION['products'];

// to store data which comming from form 
$submittedData = [
    'name' => '',
    'description' => '',
    'price' => '',
    'category' => '',
    'image' => ''

];

// to store error
$errors = [];

// define sucess massage  varible 
$successMessage = '';
 // this varible to know this  edit or add
 $edit = false;
 $editId = null;
//challenge: delete product
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_id'])) {
        $id = $_POST['delete_id'];
        foreach ($products as $k => $p) {
            if ($p['id'] == $id) {
                unset($products[$k]);
            }
        }
        $_SESSION['products'] = $products;
        $successMessage = "Product Deleted Successfully :) ";
        
    } else {
        $submittedData['name'] = trim($_POST['name'] ?? '');
        $submittedData['description'] = trim($_POST['description'] ?? '');
        $submittedData['price'] = $_POST['price'] ?? '';
        $submittedData['category'] = trim($_POST['category'] ?? '');
        $submittedData['image'] = trim($_POST['image'] ?? '');

 
    // name validation
    if ($submittedData['name'] === '') {
        $errors['name'] = 'Name is Required ';
    } elseif (mb_strlen($submittedData['name']) < 2) {
        $errors['name'] = "Name Must Have At least Two Character ";
    } elseif (mb_strlen($submittedData['name']) > 100) {
        $errors['name'] = "Name Is Too Long , It Must Have At Most 100 Character";
    }

    // description validation
 
    if ($submittedData['description'] === '') {
        $errors['description'] = ' Description is Required';
       }elseif((strlen($submittedData['description']) > 1000)) {
        $errors['description'] = "Description Is Too Long";
    }

    //  price validation
    if ($submittedData['price'] === '' ){
        $errors['price'] ='price is Required';

}elseif(!is_numeric(str_replace(',', '.', $submittedData['price']))) {
    $errors['price'] = 'Price must be a number';
}

    }

    //  category validation
    if ($submittedData['category'] === '') {
        $errors['category'] = 'choose category';
    }
       if ($submittedData['image'] === '') {
        $errors['image'] = "Image URL is required";
    }
    
    //  part 2 section 5 : 
    // Process Valid Data: If the $errors array is empty(there is no errors)
         if (empty($errors)) {
            // challenge :for update exisiting product
            if (!empty($_POST['edit_id'])) {
                $editId = $_POST['edit_id'];
                foreach ($products as $k => $p) {
                    if ($p['id'] == $editId) {
                        $products[$k] = [
                            'id' => $editId,
                            'name' => $submittedData['name'],
                            'description' => $submittedData['description'],
                            'price' => $submittedData['price'],
                            'category' => $submittedData['category'],
                            'image' => $submittedData['image']

                        ];
                     }
                }                    
            $_SESSION['products'] = $products;
            $successMessage = "Product Updated Successfully :)";

    
            } else {
                // Add New Product  ==>add unique 
                $newId = count($products) + 1;
                $products[] = [
                    'id' => $newId,
                    'name' => $submittedData['name'],
                    'description' => $submittedData['description'],
                    'price' => $submittedData['price'],
                    'category' => $submittedData['category'],
                    'image' => $submittedData['image']

                ];
                $_SESSION['products'] = $products;
                $successMessage = "Product Added Successfully :) ";
            }

        $submittedData = ['name'=>'','description'=>'','price'=>'','category'=>'','image'=>''];
        $edit = false;
    }
}
if (isset($_GET['edit_id'])) {
    $id = $_GET['edit_id'];
    foreach ($products as $p) {
        if ($p['id'] == $id) {
            $submittedData = $p;
            $edit = true;
            $editId = $id; // this  to make update
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title> Products Managment </title>
    <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</head>
<body class="p-4">

<div class="container">
    <h1 class="mb-4"> Products List </h1>

    <?php if ($successMessage): ?>
        <div class="alert alert-success"><?= $successMessage ?></div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">Please, correct the errors  </div>
    <?php endif; ?>
    <!-- show products in table -->
    <div class="table-responsive mb-5">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Category</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
                </tr>
            </thead>
<tbody>
    <?php if (!empty($products)): ?>
        <?php foreach ($products as $p): ?>
            <tr>
                <td><?= htmlspecialchars($p['id']) ?></td>
                <td><?= htmlspecialchars($p['name']) ?></td>
                <td><?= nl2br(htmlspecialchars($p['description'])) ?></td>
                <td><?= number_format((float)$p['price'], 2) ?> $</td>
                <td><?= htmlspecialchars($p['category']) ?></td>
                <td>
                    <?php if (!empty($p['image'])): ?>
                        <img src="<?= htmlspecialchars($p['image']) ?>" width="80">
                    <?php else: ?>
                        No Image
                    <?php endif; ?>
                </td>
                <td>
                    <a href="?edit_id=<?= $p['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                    <form method="post" style="display:inline;">
                        <input type="hidden" name="delete_id" value="<?= $p['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="7" class="text-center">There are no products</td></tr>
    <?php endif; ?>
</tbody>

        </table>
    </div>

 <!-- add / edit form -->
    <h2 class="mb-3"><?= $edit ? 'Edit Product' : 'Add New Product' ?></h2>
    <form method="post" novalidate>
        <?php if ($edit): ?>
            <input type="hidden" name="edit_id" value="<?= htmlspecialchars($editId) ?>">
        <?php endif; ?>

         <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" name="name" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($submittedData['name']) ?>">
            <?php if (isset($errors['name'])): ?><div class="invalid-feedback"><?= $errors['name'] ?></div><?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>"><?= htmlspecialchars($submittedData['description']) ?></textarea>
            <?php if (isset($errors['description'])): ?><div class="invalid-feedback"><?= $errors['description'] ?></div><?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="text" name="price" class="form-control <?= isset($errors['price']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($submittedData['price']) ?>">
            <?php if (isset($errors['price'])): ?><div class="invalid-feedback"><?= $errors['price'] ?></div><?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category" class="form-select <?= isset($errors['category']) ? 'is-invalid' : '' ?>">
                <option value="">Choose Category</option>
                <option value="Electronics" <?= $submittedData['category']==='Electronics' ? 'selected' : '' ?>>Electronics</option>
                <option value="Men Clothes" <?= $submittedData['category']==='Men Clothes' ? 'selected' : '' ?>>Men Clothes</option>
                <option value="Women Clothes" <?= $submittedData['category']==='Women Clothes' ? 'selected' : '' ?>>Women Clothes</option>
                <option value="Others" <?= $submittedData['category']==='Others' ? 'selected' : '' ?>>Others</option>
            </select>
            <?php if (isset($errors['category'])): ?><div class="invalid-feedback"><?= $errors['category'] ?></div><?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Image URL</label>
            <input type="text" name="image" class="form-control <?= isset($errors['image']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($submittedData['image']) ?>">
            <?php if (isset($errors['image'])): ?><div class="invalid-feedback"><?= $errors['image'] ?></div><?php endif; ?>
        </div>

        <button type="submit" class="btn btn-primary"><?= $edit ? 'Update' : 'Add Product' ?></button>

            <?php if ($edit): ?>
        <!-- to go back at add form -->
        <a href="index.php" style="margin-left:10px; color:red;"> Return to Add </a>
    <?php endif; ?>
    </form>
</div>
</body>
</html>












