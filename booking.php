<?php
// Include database connection file
include('connect.php');
session_start();

if (!isset($_SESSION['user_email'])) {
    header("Location: login.php");
    exit();
}

$user_email = $_SESSION['user_email'];

// Get the user ID from the email
$stmt = $conn->prepare("SELECT id, username FROM info WHERE email = ?");
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    session_destroy();
    header("Location: login.php");
    exit();
}
$user = $result->fetch_assoc();
$user_id = (int)$user['id'];
$stmt->close();

// Handle form submission for booking a book
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['book'])) {
    $book_id = intval($_POST['book_id']);

    $stmt = $conn->prepare("INSERT INTO bookings (user_id, book_id) VALUES (?, ?)");
    $stmt->bind_param("si", $user_id, $book_id);
    $stmt->execute();
    $stmt->close();
}

// Handle booking cancellation
if (isset($_GET['cancel'])) {
    $booking_id = intval($_GET['cancel']);
    $stmt = $conn->prepare("DELETE FROM bookings WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $booking_id, $user_id);
    $stmt->execute();
    $stmt->close();
}

// Fetch all available books
$books_result = $conn->query("SELECT * FROM booklist ORDER BY Title ASC");

// Fetch user's bookings (with FilePath added)
$bookings_result = $conn->query("
    SELECT b.id, b.booking_date, 
           bk.Title AS title, 
           bk.PublishYear,
           bk.file_path
            FROM bookings b
            JOIN booklist bk ON b.book_id = bk.id
            WHERE b.user_id = '$user_id'
            ORDER BY b.booking_date DESC
        ");
        ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Book Reservations</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f1f1f1;
            padding: 50px;
        }
        .form-container, .booking-list {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        .form-container h2, .booking-list h2 {
            text-align: center;
        }
        .btn{
            margin-bottom: 12px;
        }
        .back-button{
            text-decoration: none;
            font-weight: bolder;
            color: #2563eb;
            
        }
        .form-container select, .form-container button {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .form-container button {
            background-color: #3b82f6;
            color: white;
            border: none;
            cursor: pointer;
        }
        .form-container button:hover {
            background-color: #2563eb;
        }
        .booking-list table {
            width: 100%;
            border-collapse: collapse;
        }
        .booking-list th, .booking-list td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: left;
        }
        .booking-list th {
            background-color: #f2f2f2;
        }
        .cancel-button {
            color: red;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="btn">
       <a href="home.php" class="back-button">← Back to Home</a> 
    </div>
<div class="form-container">
    <h2>Book a Book</h2>
    <form method="POST" action="">
        <select name="book_id" required>
            <option value="">Select a book</option>
            <?php while ($book = $books_result->fetch_assoc()): ?>
                <option value="<?php echo $book['id']; ?>"><?php echo htmlspecialchars($book['Title']); ?></option>
            <?php endwhile; ?>
        </select>
        <button type="submit" name="book">Borrow Now</button>
    </form>
</div>

<div class="booking-list">
    <h2>Your Bookings</h2>
    <table>
        <tr>
            <th>Booking ID</th>
            <th>Book Title</th>
            <th>Publish Year</th>
            <th>Booking Date</th>
            <th>File</th>
            <th>Actions</th>
        </tr>
        <?php while ($booking = $bookings_result->fetch_assoc()): ?>
<tr>
    <td><?php echo $booking['id']; ?></td>
    <td><?php echo htmlspecialchars($booking['title']); ?></td>
    <td><?php echo isset($booking['PublishYear']) ? htmlspecialchars($booking['PublishYear']) : 'N/A'; ?></td>
    <td><?php echo $booking['booking_date']; ?></td>

    <td>
        <?php if (!empty($booking['file_path'])): ?>
            <a href="uploads/<?php echo htmlspecialchars($booking['file_path']); ?>" target="_blank" title="View File">
                <i class="fa-solid fa-eye"></i> View
            </a>
            &nbsp;|&nbsp;
            <a href="uploads/<?php echo htmlspecialchars($booking['file_path']); ?>" download title="Download File">
                <i class="fa-solid fa-download"></i> Download
            </a>
        <?php else: ?>
            No File
        <?php endif; ?>
    </td>
    <td>
        <a href="?cancel=<?php echo $booking['id']; ?>" class="cancel-button">Cancel</a>
    </td>
</tr>
<?php endwhile; ?>

    </table>
</div>

</body>
</html>
