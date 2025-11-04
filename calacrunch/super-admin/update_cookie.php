<?php
require '../db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stocks = $_POST['stocks']; // ✅ New field

    // Check if new image uploaded
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = __DIR__ . '/uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $fileName = time() . '_' . basename($_FILES["image"]["name"]);
        $uploadFile = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $uploadFile)) {
            $imagePath = 'super-admin/uploads/' . $fileName;

            // ✅ Update with image and stocks
            $stmt = $pdo->prepare("UPDATE products SET name=?, description=?, price=?, stocks=?, image=? WHERE id=?");
            $stmt->execute([$name, $description, $price, $stocks, $imagePath, $id]);
        }
    } else {
        // ✅ Update without new image
        $stmt = $pdo->prepare("UPDATE products SET name=?, description=?, price=?, stocks=? WHERE id=?");
        $stmt->execute([$name, $description, $price, $stocks, $id]);
    }

    header("Location: cookies.php");
    exit();
}
?>
