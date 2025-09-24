<?php include "db.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>View Books</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Library Books</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Author</th>
            <th>Genre</th>
            <th>Year</th>
            <th>Publisher</th>
            <th>Copies</th>
        </tr>
        <?php
        $sql = "SELECT * FROM book";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>".$row['id']."</td>
                        <td>".$row['title']."</td>
                        <td>".$row['author']."</td>
                        <td>".$row['genre']."</td>
                        <td>".$row['publication_year']."</td>
                        <td>".$row['publisher']."</td>
                        <td>".$row['copies']."</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No books found</td></tr>";
        }
        ?>
    </table>
</body>
</html>
