<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Activity - Product Purchase</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php
 if ($_SERVER["REQUEST_METHOD"] == "POST"){
        $Customer_Name = $_POST ['Name'];
        $Quantity = $_POST ['Quantity'];
        $Price = $_POST ['Price'];
    }
    ?>
<div class="container mt-5">
    <div class="card shadow-lg p-4">
        <h2 class="mb-4 text-center">🛒 Product Purchase</h2>
        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label">Customer Name</label>
                <input type="text" class="form-control" name="Name" required
                 value="<?= isset($_POST['Name']) ? htmlspecialchars($_POST['Name']) : ''?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Quantity</label>
                <input type="number" class="form-control" name="Quantity" required min="1"
                value="<?= isset($_POST['Quantity']) ? htmlspecialchars($_POST['Quantity']) : ''?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Price per Item</label>
                <input type="number" class="form-control" name="Price" required min="1"
                value="<?= isset($_POST['Price']) ? htmlspecialchars($_POST['Price']) : ''?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Optional Add-ons</label><br>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="addons[]" value="50"
                        <?=(isset($_POST["addons"]) && in_array ("50",$_POST ["addons"])) ? 'checked' : ''?>>
                    <label class="form-check-label">Gift Wrap (+₱50)</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="addons[]" value="100"
                        <?=(isset($_POST["addons"]) && in_array ("100",$_POST ["addons"])) ? 'checked' : ''?>>
                    <label class="form-check-label">Express Shipping (+₱100)</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="addons[]" value="200"
                        <?=(isset($_POST["addons"]) && in_array ("200",$_POST ["addons"])) ? 'checked' : ''?>>
                    <label class="form-check-label">Warranty (+₱200)</label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100">Compute Total</button>
        </form>
        <?php
              if ($_SERVER["REQUEST_METHOD"] == "POST"){
                $Customer_Name = $_POST ['Name'];
                $Quantity = $_POST ['Quantity'];
                $Price = $_POST ['Price'];
                $Sub_Total = $Quantity * $Price;

                $Add_ons = 0;
                if (!empty($_POST['addons'])){
                    foreach($_POST['addons'] as $ad_price){
                        $Add_ons += (int)$ad_price;
                    }
                }
                $ftot = $Sub_Total + $Add_ons;
        ?>
            <div class="alert alert-success mt-4">
            <h4>💡 Purchase Summary</h4>
            <p><strong>Name:</strong> <?= htmlspecialchars($Customer_Name)?> </p>
            <p><strong>Quantity:</strong> <?= ($Quantity)?></p>
            <p><strong>Price per Item:</strong> <?= number_format($Price, 2)?></p>
            <p><strong>Subtotal:</strong> <?= number_format($Sub_Total, 2)?> </p>
            <p><strong>Add-ons:</strong> <?= number_format($Add_ons, 2)?></p>
            <h5><strong>Final Total:</strong> <?= number_format($ftot, 2)?></h5>
      </div>
      <?php }
      ?>
</body>
</html>