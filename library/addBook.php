<?php include "db.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Add a New Book</h2>
    <form method="POST">
        <input type="text" name="title" placeholder="Book Title" required>
        <input type="text" name="author" placeholder="Author" required>
        
        <select name="genre" required>
            <option value="">-- Select Genre --</option>
            <option value="history">History</option>
            <option value="science">Science</option>
            <option value="fiction">Fiction</option>
        </select>
        
        <input type="number" name="publication_year" placeholder="Publication Year" required>
        <input type="text" name="publisher" placeholder="Publisher (Optional)">
        <input type="number" name="copies" value="1" min="1" placeholder="Copies">
        
        <button type="submit" name="save">Add Book</button>
    </form>

<?php
if (isset($_POST['save'])) {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $genre = $_POST['genre'];
    $year = $_POST['publication_year'];
    $publisher = $_POST['publisher'];
    $copies = $_POST['copies'];

    $sql = "INSERT INTO book (title, author, genre, publication_year, publisher, copies) 
            VALUES ('$title', '$author', '$genre', '$year', '$publisher', '$copies')";

    if ($conn->query($sql) === TRUE) {
        echo "<p style='text-align:center; color:green;'>Book added successfully!</p>";
    } else {
        echo "<p style='text-align:center; color:red;'>Error: " . $conn->error . "</p>";
    }
}
?>
</body>
</html>
