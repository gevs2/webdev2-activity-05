<?php
require_once "../classes/library.php";
$libraryObj = new Library();

// Validate ID
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id) {
    if ($libraryObj->deleteBook($id)) {
        header("Location: viewBook.php?success=deleted");
        exit;
    } else {
        header("Location: viewBook.php?error=delete");
        exit;
    }
} else {
    header("Location: viewBook.php?error=invalid");
    exit;
}
