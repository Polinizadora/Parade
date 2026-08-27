<?php
require_once 'configFile.php';
$conn = getConnection();


$products = $conn->query("SELECT * FROM products");
$accounts = $conn->query("SELECT * FROM accounts");

// Adding the product to the database
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $name = $_POST['productName'];
    $size = $_POST['productSize'];
    $price = $_POST['productPrice'];
    $description = $_POST['productDescription'];
    $ingredients = $_POST['productIngredients'];

    // File upload
    $imageName = $_FILES['productImage']['name'];
    $imageTmp = $_FILES['productImage']['tmp_name'];

    // Move image to your folder
    move_uploaded_file($imageTmp, "Assets/img/" . $imageName);

    if (!empty($name) && !empty($size) && !empty($price) && !empty($description) && !empty($ingredients) && !empty($imageName)) {
        $insertProductSQL = "INSERT INTO products(productName, productSize, productPrice, productDescription, productIngredients, productImage)
        VALUES(?,?,?,?,?,?)";

        $stmt = $conn -> prepare($insertProductSQL);
        $stmt -> bind_param("ssdsss", $name, $size, $price, $description, $ingredients, $imageName);

        if ($stmt->execute()) {
            echo "<p class='text-success'> Added successfully. </p>";
        } else {
            echo "<p class='text-danger'> Error: " . $stmt->error . "</p>";
        }        

        // Redirect to prevent form resubmission
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }
}

// Deleting products from the database
    if (isset($_GET['delete'])){
        $id = intval($_GET['delete']);
        $deleteProductSQL = "DELETE FROM products WHERE productID = ?";

        $stmt = $conn->prepare($deleteProductSQL);
        $stmt -> bind_param("i", $id);
        
        if ($stmt->execute()) {
            echo "Record deleted successfully";
        } else {
            echo "Error deleting record: " . $conn->error;
        }

        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 

    <meta name="description" content="Luxury perfume store offering premium fragrances.">
    <meta name="keywords" content="perfume, fragrance, luxury, store">
    <meta name="author" content="Your Name">

    <title>Admin</title>

    <link rel="icon" href="Assets/img/logotype.png" type="image/png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Elms+Sans:ital,wght@0,100..900;1,100..900&family=Monsieur+La+Doulaise&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <link rel="stylesheet" href="Assets/css/paradestyle.css">
</head>
<body>

    <form method="POST" action="admin.php" class="container mt-5" enctype="multipart/form-data">
        <fieldset class="border p-4 rounded">
            <legend class="float-none w-auto px-2 rounded">Add product</legend>
            <div class="row mb-3">
                <div class="col">
                    <label>Name:</label>
                    <input type="text" class="form-control" name="productName" required>
                </div>
                <div class=" col">
                    <label>Size:</label>
                    <input type="text" class="form-control" name="productSize" required>
                </div>
                <div class="col">
                    <label>Price:</label>
                    <div class="input-group">
                        <input type="number" class="form-control" name="productPrice"  step="0.01" required><span class="input-group-text border-0">€</span>
                    </div>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col">
                    <label>Description:</label>
                    <textarea class="form-control" name="productDescription" rows="3" cols="40"></textarea>
                </div>
                <div class="col">
                    <label>Ingredients:</label>
                    <textarea class="form-control" name="productIngredients" rows="3" cols="40" required></textarea><br>
                </div>
            </div>
                <div class="mb-3">
                    <label>Image:</label>
                    <input class="form-control" type="file" name="productImage"><br>
                </div>

                <div style="float: right">
                    <input type="button" class="btn btn-secondary" value="cancel">
                    <input type="submit" class="btn btn-dark" name="submit" name="submit">
                </div>
        </fieldset>
    </form>

    <h2 class="container mt-5">All products</h2>
    <table class="container mt-4 mb-5">
        <tr>
            <th></th> <th>Name</th> <th>Size</th> <th>Price</th> <th>Description</th> <th>Ingredients</th> <th>Image</th> <th></th>
        </tr>
        <?php while($row = $products -> fetch_assoc()){ ?>
        <tr>
            <td> <a href="modify.php?id=<?= $row['productID'] ?>"  class="btn btn-outline-secondary">Edit</a> </td> 
            <td><?=  $row['productName'] ?></td> 
            <td><?=  $row['productSize'] ?></td> 
            <td><?=  $row['productPrice'] ?></td> 
            <td><?=  $row['productDescription'] ?></td> 
            <td><?=  $row['productIngredients'] ?></td> 
            <td><?=  $row['productImage'] ?></td> 
            <td> <a href="admin.php?delete=<?= $row['productID'] ?>" class="btn btn-danger" onclick="return confirm('Delete this item?');">Delete</a> </td>
        </tr>
        <?php } ?>

    </table>

<script src="Assets/script/paradescript.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>