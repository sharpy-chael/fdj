<?php
// Include database connection file
include('connect.php');
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_email'])) {
    header("Location: login.php");
    exit();
}

$user_email = $_SESSION['user_email'];

// Fetch user ID (or username used as ID)
$stmt = $conn->prepare("SELECT id FROM info WHERE email = ?");
$stmt->bind_param("s", $user_email);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) {
    session_destroy();
    header("Location: login.php");
    exit();
}
$user = $res->fetch_assoc();
$user_id = (int)$user['id'];
$stmt->close();

// Booking or cancellation
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['book'])) {
    $book_id = intval($_POST['book_id']);
    $stmt = $conn->prepare("INSERT INTO bookings (user_id, book_id, booking_date) VALUES (?, ?, NOW())");
    $stmt->bind_param("ii", $user_id, $book_id);
    $stmt->execute();
    $stmt->close();
}

if (isset($_GET['cancel'])) {
    $booking_id = intval($_GET['cancel']);
    $stmt = $conn->prepare("DELETE FROM bookings WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $booking_id, $user_id);
    $stmt->execute();
    $stmt->close();
}

// Fetch available books
$books = $conn->query("SELECT * FROM booklist ORDER BY Title ASC");

// Fetch user bookings
$bookings = $conn->query("
    SELECT b.id AS booking_id,
           b.booking_date,
           bk.Title AS title,
           bk.Author AS author,
           bk.Genre AS genre,
           bk.PublishYear AS publish_year
    FROM bookings b
    JOIN booklist bk ON b.book_id = bk.id
    WHERE b.user_id = $user_id
    ORDER BY b.booking_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>My Bookings</title>
  <style>
    body { font-family: Arial; background: #f1f1f1; margin: 20px; }
    .container { background: white; padding: 20px; border-radius: 6px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
    th, td { padding: 8px 12px; border: 1px solid #ccc; text-align: left; }
    th { background: #e2e8f0; }
    .cancel { color: red; text-decoration: none; }
    .btn{
            margin-bottom: 12px;
        }
        .back-button{
            text-decoration: none;
            font-weight: bolder;
            color: #2563eb;
        }
        .space{
            background-color: blue;
            padding: 5px;
            border-radius: 5px;
        }
        .box{
            display: flex;
            justify-content: space-between;
        }
        .space .box h2{
            color: white;
            padding-left: 3%;
        }
        .center{
            position: relative;
            top: 30%;
            display: flex; 
            gap: 15px;
            justify-content: center;
            align-items: center;
            text-align: center;
        }
        .btns{
            padding-right: 30px ;
        }
  </style>
</head>
<body>
    <div class="btn">
       <a href="home.php" class="back-button">← Back to Home</a> 
    </div>
  <div class="container">
    <div class="space">
        <div class="box">
            <h2>Book a Book</h2>
            <form method="POST">
                <div class="center">
                    <div>
                        <select name="book_id" required>
                        <option value="">Select a book</option>
                        <?php while ($book = $books->fetch_assoc()): ?>
                        <option value="<?= $book['id'] ?>">
                            <?= htmlspecialchars($book['Title']) ?> by <?= htmlspecialchars($book["Author"]) ?>
                        </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="btns">
                        <button type="submit" name="book">Book Now</button>
                    </div>
                </div>
            </form>   
        </div>    
    </div>

    <h2>My Bookings</h2>
    <table>
      <tr>
        <th>ID</th><th>Title</th><th>Author</th><th>Genre</th><th>Published Year</th><th>Booked On</th><th>Action</th>
      </tr>
      <?php while ($bk = $bookings->fetch_assoc()): ?>
        <tr>
          <td><?= $bk['booking_id'] ?></td>
          <td><?= htmlspecialchars($bk['title']) ?></td>
          <td><?= htmlspecialchars($bk['author']) ?></td>
          <td><?= htmlspecialchars($bk['genre']) ?></td>
          <td><?= htmlspecialchars($bk['publish_year']) ?></td>
          <td><?= $bk['booking_date'] ?></td>
          <td><a class="cancel" href="?cancel=<?= $bk['booking_id'] ?>" onclick="return confirm('Cancel booking?')">Cancel</a></td>
        </tr>
      <?php endwhile; ?>
    </table>
  </div>
</body>
</html>