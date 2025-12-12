<?php
// Include database connection file
include('connect.php');
session_start();

// Check if the user is logged in (optional)
if (!isset($_SESSION['user_email'])) {
    header("Location: login.php");
    exit();
}

// Handle form submission for adding a new book
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_book'])) {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $genre = $_POST['genre'];
    $published_year = $_POST['published_year'];

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO booklist (Title, Author, Genre, PublishYear) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $title, $author, $genre, $published_year);

    if ($stmt->execute()) {
        echo "";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

// Handle book deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $book_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM booklist WHERE id = ?");
    $stmt->bind_param("i", $book_id);

    if ($stmt->execute()) {
        echo "";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

// Fetch all books
$result = $conn->query("SELECT * FROM booklist ORDER BY Author DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Resources</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        :root {
            --primary: #3b82f6;
            --primary-hover: #2563eb;
            --danger: #ef4444;
            --danger-hover: #b91c1c;
            --dark: #1e293b;
            --light: #f8fafc;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f1f5f9;
            padding: 40px 20px;
            color: var(--dark);
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        .form-container, .book-list {
            background-color: white;
            padding: 25px 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }

        h2 {
            text-align: center;
            color: var(--primary);
        }

        form input, form button {
            width: 100%;
            padding: 14px;
            margin-bottom: 16px;
            font-size: 16px;
        }

        form input {
            border: 1.8px solid #ddd;
            border-radius: 8px;
        }

        form input:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 6px var(--primary);
        }

        form button {
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
        }

        form button:hover {
            background-color: var(--primary-hover);
        }

        .book-list table {
            width: 100%;
            border-collapse: collapse;
        }

        .book-list th, .book-list td {
            padding: 14px 15px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        .book-list th {
            background-color: #e0e7ff;
            font-weight: bold;
        }

        .book-list tr:hover {
            background-color: #f0f4ff;
        }

        .delete-button {
            color: var(--danger);
            font-weight: 600;
            text-decoration: none;
        }

        .delete-button:hover {
            color: var(--danger-hover);
            text-decoration: underline;
        }

        .back-button {
            width: 12%;
            display: inline-block;
            margin-bottom: 20px;
            padding: 12px 20px;
            background-color: var(--primary);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
        }

        .back-button:hover {
            background-color: var(--primary-hover);
        }

        @media (max-width: 600px) {
            body {
                padding: 20px 10px;
            }

            .form-container, .book-list {
                padding: 20px 15px;
            }

            form button {
                font-size: 16px;
                padding: 12px;
            }

            .book-list th, .book-list td {
                padding: 10px 8px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
<a href="home.php" class="back-button">← Back to Home</a>

<div class="form-container">
    <h2>Add New Book</h2>
    <form method="POST" action="">
        <input type="text" name="title" placeholder="Book Title" required>
        <input type="text" name="author" placeholder="Author" required>
        <input type="text" name="genre" placeholder="Genre">
        <input type="number" name="published_year" placeholder="Published Year" min="1000" max="9999">
        <button type="submit" name="add_book">Add Book</button>
    </form>
</div>

<div class="book-list">
    <h2>Book List</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Author</th>
            <th>Genre</th>
            <th>Published Year</th>
            <th>Actions</th>
        </tr>
        <?php while ($book = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($book['id']); ?></td>
            <td><?php echo htmlspecialchars($book['Title']); ?></td>
            <td><?php echo htmlspecialchars($book['Author']); ?></td>
            <td><?php echo htmlspecialchars($book['Genre']); ?></td>
            <td><?php echo htmlspecialchars($book['PublishYear']); ?></td>
            <td>
                <a href="?delete=<?php echo htmlspecialchars($book['id']); ?>"
                   class="delete-button"
                   onclick="return confirm('Are you sure you want to delete this book?');">
                   Delete
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>