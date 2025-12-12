<?php
include('connect.php');
session_start();

/* ============================
   ADMIN LOGIN PROTECTION
================================*/
if (!isset($_SESSION['admin_email'])) {
    header("Location: login.php");
    exit();
}

/* ============================
   ADD BOOK WITH FILE UPLOAD
================================*/
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_book'])) {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $genre = $_POST['genre'];
    $year = $_POST['published_year'];

    // File upload
    $file = $_FILES['book_file'];
    $fileName = time() . "_" . basename($file["name"]);
    $target = "uploads/" . $fileName;

    if (!is_dir("uploads")) {
        mkdir("uploads", 0777, true);
    }

    move_uploaded_file($file["tmp_name"], $target);

    $stmt = $conn->prepare("INSERT INTO booklist (Title, Author, Genre, PublishYear, file_path) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssis", $title, $author, $genre, $year, $fileName);
    $stmt->execute();
    $stmt->close();

    header("Location: admin.php?success=1");
    exit();
}

/* ============================
   DELETE BOOK
================================*/
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM booklist WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: admin.php");
    exit();
}

$books = $conn->query("SELECT * FROM booklist ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin - Manage Books</title>

<style>
:root {
    --primary: #3b82f6;
    --primary-hover: #2563eb;
    --danger: #ef4444;
    --danger-hover: #b91c1c;
    --dark: #1e293b;
    --light: #f8fafc;
    --card-bg: #ffffff;
    --shadow: rgba(0, 0, 0, 0.08);
}

body {
    font-family: Arial, Helvetica, sans-serif;
    background-color: #f1f5f9;
    padding: 40px 20px;
    color: var(--dark);
}

.container {
    max-width: 900px;
    margin: auto;
}

h1, h2 {
    text-align: center;
    color: var(--primary);
    margin-bottom: 25px;
}

.form-box, .table-box {
    background: var(--card-bg);
    padding: 25px 30px;
    border-radius: 12px;
    box-shadow: 0 8px 20px var(--shadow);
    margin-bottom: 30px;
}

form input, form button {
    width: 100%;
    padding: 14px;
    margin-bottom: 16px;
    border-radius: 8px;
    font-size: 15px;
}

form input {
    border: 1.8px solid #ddd;
}

form input:focus {
    border-color: var(--primary);
    outline: none;
    box-shadow: 0 0 5px var(--primary);
}

form button {
    background: var(--primary);
    color: #fff;
    border: none;
    font-weight: 600;
    cursor: pointer;
    border-radius: 10px;
}

form button:hover {
    background: var(--primary-hover);
}

table {
    width: 100%;
    border-collapse: collapse;
}

table th, table td {
    padding: 14px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

table th {
    background: #dce4ff;
    font-weight: bold;
}

table tr:hover {
    background: #f0f4ff;
}

.delete-btn {
    color: var(--danger);
    text-decoration: none;
    font-weight: 600;
}

.delete-btn:hover {
    color: var(--danger-hover);
    text-decoration: underline;
}

.success {
    text-align: center;
    background: #22c55e;
    color: white;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.back-button {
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
</style>

</head>
<body>

<div class="container">

<a href="login.php" class="back-button">← Back</a>

<?php if (isset($_GET['success'])): ?>
    <div class="success">Book added successfully!</div>
<?php endif; ?>

<div class="form-box">
    <h1>Add New Book</h1>

    <form method="POST" enctype="multipart/form-data">
        <input type="text" id="title" name="title" placeholder="Book Title" required>
        <input type="text" id="author" name="author" placeholder="Author" required>
        <input type="text" id="genre" name="genre" placeholder="Genre">
        <input type="number" id="year" name="published_year" placeholder="Published Year">

        <!-- FILE UPLOAD -->
        <input type="file" id="book_file" name="book_file" accept=".pdf,.docx,.epub" required>

        <button type="submit" name="add_book">Add Book</button>
    </form>
</div>

<div class="table-box">
    <h2>Uploaded Books</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Author</th>
            <th>Genre</th>
            <th>Year</th>
            <th>File</th>
            <th>Action</th>
        </tr>

        <?php while ($b = $books->fetch_assoc()): ?>
        <tr>
            <td><?= $b['id'] ?></td>
            <td><?= $b['Title'] ?></td>
            <td><?= $b['Author'] ?></td>
            <td><?= $b['Genre'] ?></td>
            <td><?= $b['PublishYear'] ?></td>

            <td>
                <?php if (!empty($b['file_path'])): ?>
                    <a href="uploads/<?= $b['file_path'] ?>" target="_blank">Download</a>
                <?php else: ?>
                    No File
                <?php endif; ?>
            </td>

            <td><a href="admin.php?delete=<?= $b['id'] ?>" class="delete-btn">Delete</a></td>
        </tr>
        <?php endwhile; ?>

    </table>
</div>

</div>

<!-- ============================
     AUTO-FILL FEATURE
=============================== -->
<script>
document.getElementById("book_file").addEventListener("change", function() {

    let file = this.files[0];
    if (!file) return;

    let filename = file.name.replace(/\.[^/.]+$/, "");
    let cleanName = filename.replace(/[_-]/g, " ");
    cleanName = cleanName.replace(/\s+/g, " ").trim();

    document.getElementById("title").value = cleanName;

    let parts = filename.split("-");
    if (parts.length >= 2) {
        document.getElementById("title").value = parts[0].replace(/_/g," ").trim();
        document.getElementById("author").value = parts[1].replace(/_/g," ").trim();
    }

    let lower = filename.toLowerCase();
    if (lower.includes("fairy") || lower.includes("fable") || lower.includes("story"))
        document.getElementById("genre").value = "Children's Literature";

    if (lower.includes("fantasy"))
        document.getElementById("genre").value = "Fantasy";

    if (lower.includes("horror"))
        document.getElementById("genre").value = "Horror";

    let yearMatch = filename.match(/(18|19|20)\d{2}/);
    if (yearMatch) {
        document.getElementById("year").value = yearMatch[0];
    }
});
</script>

</body>
</html>
