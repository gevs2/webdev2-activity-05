<?php
require_once "../classes/library.php";
$libraryObj = new Library();

$book = ["title" => "", "author" => "", "genre" => "", "publication_year" => ""];
$errors = ["title" => "", "author" => "", "genre" => "", "publication_year" => ""];

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $book = $libraryObj->getBook($id); // ✅ fixed method name

    if (!$book) {
        die("Book not found!");
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];
    $book["title"] = trim(htmlspecialchars($_POST["title"]));
    $book["author"] = trim(htmlspecialchars($_POST["author"]));
    $book["genre"] = trim(htmlspecialchars($_POST["genre"]));
    $book["publication_year"] = trim(htmlspecialchars($_POST["publication_year"]));

    // Validation
    if (empty($book["title"])) $errors["title"] = "Book title is required";
    if (empty($book["author"])) $errors["author"] = "Please add author";
    if (empty($book["genre"])) $errors["genre"] = "Please select genre";
    if (empty($book["publication_year"])) {
        $errors["publication_year"] = "Published when?";
    } elseif (!is_numeric($book["publication_year"])) {
        $errors["publication_year"] = "Year must be numeric";
    } elseif ($book["publication_year"] > date("Y")) {
        $errors["publication_year"] = "Invalid Book Year";
    }

    // Update if no errors
    if (empty(array_filter($errors))) {
        $libraryObj->id = $id;
        $libraryObj->title = $book["title"];
        $libraryObj->author = $book["author"];
        $libraryObj->genre = $book["genre"];
        $libraryObj->publication_year = $book["publication_year"];

        if ($libraryObj->updateBook()) { // ✅ fixed call
            header("Location: viewBook.php?success=updated");
            exit;
        } else {
            echo "Failed to update book!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book</title>
    <style>
        label { display: block; }
        span, .error { color: red; }
    </style>
</head>
<body>
    <h1>Edit Book</h1>
    <form method="post">
        <input type="hidden" name="id" value="<?= $id ?>">

        <label>Book Title <span>*</span></label>
        <input type="text" name="title" value="<?= $book["title"] ?>">
        <p class="error"><?= $errors["title"] ?></p>

        <label>Author <span>*</span></label>
        <input type="text" name="author" value="<?= $book["author"] ?>">
        <p class="error"><?= $errors["author"] ?></p>

        <label>Genre <span>*</span></label>
        <select name="genre">
            <option value="">--- Select Genre</option>
            <option value="History" <?= ($book["genre"] == "History") ? "selected" : "" ?>>History</option>
            <option value="Science" <?= ($book["genre"] == "Science") ? "selected" : "" ?>>Science</option>
            <option value="Fiction" <?= ($book["genre"] == "Fiction") ? "selected" : "" ?>>Fiction</option>
            <option value="Romance" <?= ($book["genre"] == "Romance") ? "selected" : "" ?>>Romance</option>
            <option value="Comedy" <?= ($book["genre"] == "Comedy") ? "selected" : "" ?>>Comedy</option>
            <option value="Horror" <?= ($book["genre"] == "Horror") ? "selected" : "" ?>>Horror</option>
        </select>
        <p class="error"><?= $errors["genre"] ?></p>

        <label>Publication Year <span>*</span></label>
        <input type="number" name="publication_year" value="<?= $book["publication_year"] ?>" min="1000" max="<?= date('Y') ?>">
        <p class="error"><?= $errors["publication_year"] ?></p>
        <br>

        <input type="submit" value="Update Book">
    </form>
    <br>
    <button><a href="viewBook.php">Back to Books</a></button>
</body>
</html>
