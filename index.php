        <?php
            session_start();
            // Initialize products in session if not already set
            if(!isset($_SESSION['products'])){
                $_SESSION["products"] = [
                    ['id' => 1, 'name' => 'Laptop', 'description' => '14 inch gaming laptop', 'price' => 1299.99, 'category' => 'Electronics', 'image' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=200'],
                    ['id' => 2, 'name' => 'Coffee Mug', 'description' => 'Ceramic mug 350ml', 'price' => 12.50, 'category' => 'Kitchen', 'image' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=200'],
                    ['id' => 3, 'name' => 'Smartphone', 'description' => 'Latest model with 128GB storage', 'price' => 899.99, 'category' => 'Electronics', 'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=200'],
                    ['id' => 4, 'name' => 'Novel Book', 'description' => 'Mystery thriller novel', 'price' => 19.99, 'category' => 'Books', 'image' => 'https://images.unsplash.com/photo-1528209392029-885c2e5fd9db?w=200'],
                    ['id' => 5, 'name' => 'T-Shirt', 'description' => 'Cotton T-shirt, size M', 'price' => 15.00, 'category' => 'Clothing', 'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=200'],
                    ['id' => 6, 'name' => 'Headphones', 'description' => 'Noise-cancelling over-ear headphones', 'price' => 199.99, 'category' => 'Electronics', 'image' => 'https://images.unsplash.com/photo-1517841905240-472988babdf9?w=200'],
                    ['id' => 7, 'name' => 'Blender', 'description' => 'Kitchen blender 500W', 'price' => 49.99, 'category' => 'Kitchen', 'image' => 'https://images.unsplash.com/photo-1589308078059-be1415eab4c3?w=200'],
                    ['id' => 8, 'name' => 'Jeans', 'description' => 'Denim jeans size 32', 'price' => 39.99, 'category' => 'Clothing', 'image' => 'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=200'],
                    ['id' => 9, 'name' => 'Notebook', 'description' => '200-page ruled notebook', 'price' => 4.50, 'category' => 'Books', 'image' => 'https://images.unsplash.com/photo-1519681393784-d120267933ba?w=200'],
                    ['id' => 10, 'name' => 'Smartwatch', 'description' => 'Waterproof fitness smartwatch', 'price' => 249.99, 'category' => 'Electronics', 'image' => 'https://images.unsplash.com/photo-1516574187841-cb9cc2ca948b?w=200']
                ];}
            // Create a reference for easy access to products
            $products = &$_SESSION['products'];
            $categories = ['Electronics', 'Kitchen', 'Books', 'Clothing',"Other"];

            // Retrieve success messages, errors, and previously submitted data (if any)
            $success = $_SESSION['success'] ?? null;
            $errors = $_SESSION['errors'] ?? null;
            $submittedData = $_SESSION['old'] ?? ['name' => '', 'description' => '', 'price' => '', 'category' => '', 'image' => ''];

            // Clear old session messages and old form data
            unset($_SESSION['success'],$_SESSION['errors'],$_SESSION["old"]);

            // Add Product
            addProduct($products,$submittedData,$errors,$categories);
            // Deletion requests
            deleteProduct($products);
            // Update requests
            updateProduct($products,$submittedData,$errors,$categories);

        // This method used validation product
        function validation($submittedData,$categories){
            $errors = [];
            if ($submittedData['name'] === '') {
                $errors['name'] = 'Name Required.';
            } elseif (mb_strlen($submittedData['name']) > 255) {
                $errors['name'] = 'The name is too long (maximum length 255 characters).';
            }

            if ($submittedData['description'] === '') {
                $errors['description'] = 'description Required.';
            }

            if ($submittedData['price'] === '' || !is_numeric($submittedData['price']) || floatval($submittedData['price']) <= 0) {
                $errors['price'] = 'Enter a valid price greater than zero.';
            }

            if ($submittedData['category'] === '' || !in_array($submittedData['category'], $categories)) {
                $errors['category'] = 'Select a valid classification.';
            }
            if ($submittedData['image'] === '' || !filter_var($submittedData['image'], FILTER_VALIDATE_URL)) {
                $errors['image'] = 'Enter a valid image URL.';
            }
            return $errors;
        }

        //This Method used create product
        function addProduct(&$products,&$submittedData,&$errors,&$categories){
            if($_SERVER["REQUEST_METHOD"] === 'POST'){
                // Collect form data
                $submittedData['name'] = trim($_POST['name'] ?? '');
                $submittedData['description'] = trim($_POST['description'] ?? '');
                $submittedData['price'] = trim($_POST['price'] ?? '');
                $submittedData['category'] = trim($_POST['category'] ?? '');
                $submittedData['image'] = trim($_POST['image'] ?? '');
                if(isset($_POST["submit_add"])){
                    $errors = validation($submittedData,$categories);
                    // If no errors, add the product
                    if(empty($errors)){
                        $new_id = !empty($products) ? (max(array_column($products, "id")) + 1) : 1;
                        $products[] = [
                            'id' => $new_id,
                            'name' => $submittedData['name'],
                            'description' => $submittedData['description'],
                            'price' => floatval($submittedData['price']),
                            'category' => $submittedData['category'],
                            'image' => $submittedData['image']
                        ];
                        $_SESSION['products'] = $products;
                        $_SESSION['success'] = "Done Add Product => [$new_id]";
                    } else {
                        $_SESSION['errors'] = $errors;
                        $_SESSION['old'] = $submittedData;
                    }
                    header("Location: ".$_SERVER["PHP_SELF"]);
                    exit;
                }
            }
            return $errors;
    }
        //This Method used delete product
        function deleteProduct(&$products){
            if($_SERVER["REQUEST_METHOD"] === 'POST' && isset($_POST["delete_id"])){
                $delId = intval($_POST["delete_id"]);
                foreach($products as $idx => $p){
                    if($p['id'] === $delId){
                        unset($products[$idx]);
                        $products = array_values($products); 
                        $_SESSION['products'] = $products;
                        $_SESSION['success'] = "Done Delete Product => $delId";
                        header("Location: ".$_SERVER["PHP_SELF"]);
                        exit;
                    }
                }
            }
        }

        //This Method used update product
        function updateProduct(&$products,&$submittedData,&$errors,&$categories){
            if ($_SERVER["REQUEST_METHOD"] === 'POST' && isset($_POST['update_id'])) {
                $fillDataUpdateId = intval($_POST['update_id']);
                foreach ($products as $p) {
                    if ($p['id'] === $fillDataUpdateId) {
                        $submittedData = $p;
                    }
                }   
            }
            if ($_SERVER["REQUEST_METHOD"] === 'POST' && isset($_POST['submit_update'])) {
                $updateId = intval($_POST['update_id']);
                $submittedData['name'] = trim($_POST['name'] ?? '');
                $submittedData['description'] = trim($_POST['description'] ?? '');
                $submittedData['price'] = trim($_POST['price'] ?? '');
                $submittedData['category'] = trim($_POST['category'] ?? '');
                $submittedData['image'] = trim($_POST['image'] ?? '');
                $errors = validation($submittedData,$categories);
                if(empty($errors)){
                    foreach ($products as $idx => $p) {
                        if ($p['id'] === $updateId) {
                            $products[$idx] = $submittedData;
                            $products[$idx]['id'] = $updateId;

                            $_SESSION['products'] = $products;
                            $_SESSION['success'] = "Product ID $updateId updated successfully!";
                            header("Location: ".$_SERVER["PHP_SELF"]);
                            exit;
                        }
                    }
                }else{
                    $_SESSION['errors'] = $errors;
                    $_SESSION['old'] = $submittedData;
                }
            }
        }
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
            <title>Document</title>
        </head>
        <body>
            <div class = "container py-4">

            <!-- title -->    
            <h1 class="mb-4">List Products</h1>

            <!-- showing error message -->
            <?php if(!empty($errors)) :?>
                <div class="alert alert-danger">
                    Please fill in all fields correctly before submitting.
                </div>
            <?php endif; ?>

            <!-- showing success message -->
            <?php if(!empty($success)) :?>
                <div class="alert alert-success alert-dismissible fade show" id = "success"> 
                    <?= htmlspecialchars($success)?>
                </div>
            <?php endif; ?>

            <div class = "col-lg-12">
                <table class = "table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Price</th>
                            <th>Category</th>
                            <th>Image</th>
                            <th>Udpate</th>
                            <th>Deleted</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($products as $p): ?>
                            <tr>
                                <td><?= $p['id'] ?></td>
                                <td><?= htmlspecialchars($p['name']) ?></td>
                                <td><?= htmlspecialchars($p['description']) ?></td>
                                <td><?= number_format($p['price'], 2) ?></td>
                                <td><?= htmlspecialchars($p['category']) ?></td>
                                <td>
                            <img src="<?= htmlspecialchars($p['image']) ?>" alt="Product Image" width="60">
                        </td>
                                <td>
                                    <form method="post" style="display:inline">
                                        <input type="hidden" name="update_id" value="<?= $p['id'] ?>">
                                        <button class="btn btn-sm btn-warning" name="action" value = "update">Update</button>
                                    </form>
                                </td>
                                <td>
                                    <button 
                                        class="btn btn-sm btn-danger"
                                        name="action"
                                        value = "delete"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteModal<?= $p['id'] ?>">Delete</button>
                                    <div class="modal fade" id="deleteModal<?= $p['id'] ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                        <h5 class="modal-title">Confirm Delete</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                        Are you sure you want to delete product ID <?= $p['id'] ?> ?
                                        </div>
                                        <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <form method="post" style="display:inline">
                                            <input type="hidden" name="delete_id" value="<?= $p['id'] ?>">
                                            <button type="submit" class="btn btn-danger">Yes, Delete</button>
                                        </form>
                                        </div>
                                    </div>
                                    </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class = "col-lg-12">
                <h3>Add Products</h3>
                <form action ="" method = "post" id = "productForm"  novalidate>
                    <?php if(isset($submittedData['id'])): ?>
                        <input type="hidden" name="update_id" value="<?= $submittedData['id'] ?>">
                    <?php endif; ?>
                    <div class = "mb-3">
                        <label class = "form-lable">Name </label>
                        <input
                            type = "text" 
                            name = "name" 
                            class = "form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                            value = "<?= htmlspecialchars($submittedData['name'])?>">
                            <div class = "invalid-feedback">
                                <?= $errors['name'] ?? ''?>
                            </div>                    
                    </div>
                    <div class = "mb-3">
                        <label class = "form-lable">description</label>
                        <textarea
                            name = "description" 
                            class = "form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>"
                            rows= "3"
                            ><?= htmlspecialchars($submittedData['description'])?></textarea>
                            <div class = "invalid-feedback">
                                <?= $errors['description'] ?? ''?>
                            </div>                    
                    </div>
                    <div class = "mb-3">
                        <label class = "form-lable">Price</label>
                        <input
                            type = "number" 
                            name = "price"
                            step = "0.01" 
                            class = "form-control <?= isset($errors['price']) ? 'is-invalid' : '' ?>"
                            value = "<?= htmlspecialchars($submittedData['price'])?>">
                            <div class = "invalid-feedback">
                                <?= $errors['price'] ?? ''?>
                            </div>                    
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select <?= isset($errors['category']) ? 'is-invalid' : '' ?>" >
                            <option value="">Choose Category</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= htmlspecialchars($cat) ?>" <?= ($submittedData['category'] === $cat) ? 'selected' : '' ?>><?= htmlspecialchars($cat) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback">
                            <?= $errors['category'] ?? '' ?>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Image URL</label>
                        <input type="text" name="image" class="form-control <?= isset($errors['image']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($submittedData['image'])?>">
                        <div class="invalid-feedback"><?= $errors['image'] ?? '' ?></div>
                    </div>
                    <button type="submit" 
                            name="<?= isset($submittedData['id']) ? 'submit_update' : 'submit_add' ?>" 
                            class="btn btn-primary">
                    <?= isset($submittedData['id']) ? 'Update Product' : 'Add Product' ?>
                    </button>
                    <?php if(isset($submittedData['id'])) : ?>
                        <button type="reset" 
                                name="cancel" 
                                class="btn btn-secondry">
                        <a href="<?= $_SERVER['PHP_SELF'] ?>" class="btn btn-secondary ms-2">Cancel</a>
                        </button>
                    <?php endif; ?>
                    
                </form>
            </div>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
            <script>
            setTimeout(function() {
            let alert = document.getElementById('success');
            if (alert) {
                let bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
                }
            }, 5000);
            document.addEventListener("DOMContentLoaded", function() {
                <?php if(isset($submittedData['id'])): ?>
                    document.getElementById("productForm").scrollIntoView({ 
                        behavior: 'smooth', 
                        block: 'start' 
                    });
                <?php endif; ?>
            });
            </script>
        </body>
        </html>