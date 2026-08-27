<?php
require_once 'configFile.php';
$conn = getConnection();

$id = $_GET['id'];

$products = $conn->query("SELECT * FROM products WHERE productID = $id");
$row = $products -> fetch_assoc();

if($_SERVER["REQUEST_METHOD"]==="POST"){
    $name = $_POST['productName'];
    $size = $_POST['productSize'];
    $price = $_POST['productPrice'];
    $description = $_POST['productDescription'];
    $ingredients = $_POST['productIngredients'];

    if(!empty($_FILES['productImage']['name'])){
        // File upload
        $imageName = $_FILES['productImage']['name'];
        $imageTmp = $_FILES['productImage']['tmp_name'];

        // Move image to your folder
        move_uploaded_file($imageTmp, "Assets/img/" . $imageName);
    } else {
        $imageName = $row['productImage'];
    }

    $updateProductSQL = "UPDATE products SET productName = ?, productSize = ?, productPrice = ?, productDescription = ?, productIngredients = ?, productImage = ? WHERE productID=$id";

    $stmt = $conn -> prepare($updateProductSQL);
    $stmt -> bind_param("ssdsss", $name, $size, $price, $description, $ingredients, $imageName);

    if($stmt->execute()){
        echo "<p class='text-success'> Product modified successfully. </p>";
        } else {echo "<p class='text-danger'> Error: " . $stmt->error . "</p>";
    }
    
    // Redirect to prevent form resubmission
    header("Location: admin.php");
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

    <title>Admin | Modify product </title>

    <link rel="icon" href="Assets/img/logotype.png" type="image/png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Elms+Sans:ital,wght@0,100..900;1,100..900&family=Monsieur+La+Doulaise&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <link rel="stylesheet" href="Assets/css/paradestyle.css">
</head>
<body>
    <form method="POST" action="modify.php?id=<?= $row['productID'] ?>" class="modify-form container my-5" enctype="multipart/form-data">
        <fieldset class="border p-4 rounded">
            <legend>Modify <?= $row['productName'] ?></legend>

            <label>Name: </label><br/>
            <input type="text" class="form-control" name="productName" value="<?= $row['productName'] ?>" required>
            <hr class="hr" />

            <label>Size:</label><br/>
            <input type="text" class="form-control" name="productSize" value="<?= $row['productSize'] ?>" required>
            <hr class="hr" />

            <label>Price:</label><br/>
            <div class="input-group">
                <input type="number" class="form-control" name="productPrice"  step="0.01" value="<?= $row['productPrice'] ?>"  required><span class="input-group-text border-0">€</span>
            </div>
            <hr class="hr" />

            <label>Description:</label><br/>
            <textarea class="form-control" name="productDescription" rows="3" cols="40"><?= $row['productDescription'] ?></textarea>
            <hr class="hr" />

            <label>Ingredients:</label><br/>
            <textarea class="form-control" name="productIngredients" rows="3" cols="40" required><?= $row['productIngredients'] ?></textarea>
            <hr class="hr" />

            <label>Image:</label><br/>
            <input class="form-control" type="file" name="productImage">

            <div style="float: right">
                <input type="button" class="submit btn btn-secondary mx-2" value="Back" onclick="if(confirm('Are you sure you want to go back? You will loose your project')) window.location='admin.php';">
                <input type="submit" class="submit btn btn-dark" name="submit" style="float: right" onclick="return confirm('Edit this item?');">
            </div>
        </fieldset>
    </form>

<script src="Assets/script/paradescript.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>