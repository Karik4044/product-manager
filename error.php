<!DOCTYPE html>
<html>
<head>
    <title>My Guitar Shop - Error</title>
    <link rel="stylesheet" type="text/css" href="main.css">
</head>
<body>
    <header><h1>Product Manager</h1></header>
    <main>
        <h2>Error</h2>
        <p><?php echo htmlspecialchars($error); ?></p>
        <a href="add_product_form.php">Return to Add Product</a>
    </main>
    <footer>
        <p>&copy; <?php echo date("Y"); ?> My Guitar Shop, Inc.</p>
    </footer>
</body>
</html>