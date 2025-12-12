<?php
// connect.php must create $conn = new mysqli(...)
include('connect.php');
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION['user_email'])) {
    header("Location: login.php");
    exit();
}

$user_email = $_SESSION['user_email'];

// Get user ID and username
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
$user_id = $user['id'];
$username = $user['username'];
$stmt->close();

// Handle reservation submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['reserve'])) {
    $pc_id = intval($_POST['pc_id']);
    $timeslot = $_POST['timeslot'];

    // Validate timeslot (optional: check valid times)
    $allowed_times = ['9:00','10:00','11:00','12:00','13:00','14:00','15:00','16:00','17:00'];
    if (!in_array($timeslot, $allowed_times)) {
        $error = "Invalid timeslot selected.";
    } else {
        // Insert reservation if slot not taken
        $stmt = $conn->prepare("INSERT INTO reservations (user_id, pc_id, timeslot) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $user_id, $pc_id, $timeslot);

        if ($stmt->execute()) {
            $success = "PC reserved successfully for $timeslot.";
        } else {
            $error = "This PC is already reserved at $timeslot.";
        }
        $stmt->close();
    }
}

// Handle cancellation
if (isset($_GET['cancel'])) {
    $reservation_id = intval($_GET['cancel']);
    $stmt = $conn->prepare("DELETE FROM reservations WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $reservation_id, $user_id);
    if ($stmt->execute()) {
        $success = "Reservation cancelled successfully.";
    } else {
        $error = "Error cancelling reservation.";
    }
    $stmt->close();
}

// Fetch PCs
$pcs_result = $conn->query("SELECT * FROM pcs ORDER BY name ASC");

// Fetch user's reservations with PC name
$reservations_result = $conn->prepare("
    SELECT r.id, r.timeslot, r.booking_date, p.name AS pc_name
    FROM reservations r
    JOIN pcs p ON r.pc_id = p.id
    WHERE r.user_id = ?
    ORDER BY r.booking_date DESC
");

if (!$reservations_result) {
    die("Prepare failed: " . $conn->error);
}
$reservations_result->bind_param("i", $user_id);
$reservations_result->execute();
$reservations = $reservations_result->get_result();

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>PC Reservations</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f1f1f1;
        padding: 40px;
    }
    .container {
        max-width: 700px;
        margin: auto;
        background: white;
        padding: 20px;
        border-radius: 6px;
        box-shadow: 0 0 12px rgba(0,0,0,0.1);
    }
    h2 {
        text-align: center;
    }
    form select, form button {
        width: 100%;
        padding: 12px;
        margin-top: 10px;
        border-radius: 5px;
        border: 1px solid #ccc;
        font-size: 16px;
    }
    form button {
        background-color: #3b82f6;
        color: white;
        border: none;
        cursor: pointer;
    }
    form button:hover {
        background-color: #2563eb;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 25px;
    }
    th, td {
        padding: 12px;
        border: 1px solid #ddd;
        text-align: left;
    }
    th {
        background: #f9fafb;
    }
    .cancel-link {
        color: red;
        text-decoration: none;
        font-weight: bold;
    }
    .messages {
        text-align: center;
        margin-bottom: 20px;
    }
    .success {
        color: green;
    }
    .error {
        color: red;
    }
    .logout {
        text-align: right;
        margin-bottom: 10px;
    }
    .logout a {
        text-decoration: none;
        color: #2563eb;
        font-weight: bold;
    }
     .container .back{
        width: 1%;
        position: relative;
        left: 0;
    }
</style>
</head>
<body>

<div class="container">
    <div class="logout">
        <div class="back">
            <a href="home.php">BACK</a>
        </div> 
        Logged in as <strong><?php echo htmlspecialchars($username); ?></strong> | <a href="logout.php">Logout</a>
    </div>

    <h2>Reserve a PC</h2>

    <div class="messages">
        <?php if (isset($success)): ?>
            <p class="success"><?php echo $success; ?></p>
        <?php endif; ?>
        <?php if (isset($error)): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>
    </div>

    <form method="POST" action="">
        
        <select name="pc_id" required>
            <option value="">Select PC</option>
            <?php while ($pc = $pcs_result->fetch_assoc()): ?>
                <option value="<?php echo $pc['id']; ?>"><?php echo htmlspecialchars($pc['name']); ?></option>
            <?php endwhile; ?>
        </select>

        <select name="timeslot" required>
            <option value="">Select Timeslot</option>
            <?php
            $timeslots = ['9:00','10:00','11:00','12:00','13:00','14:00','15:00','16:00','17:00'];
            foreach ($timeslots as $time) {
                echo "<option value=\"$time\">$time</option>";
            }
            ?>
        </select>

        <button type="submit" name="reserve">Reserve</button>
    </form>

    <h2>Your Reservations</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>PC</th>
            <th>Timeslot</th>
            <th>Booking Date</th>
            <th>Action</th>
        </tr>
        <?php while ($res = $reservations->fetch_assoc()): ?>
            <tr>
                <td><?php echo $res['id']; ?></td>
                <td><?php echo htmlspecialchars($res['pc_name']); ?></td>
                <td><?php echo htmlspecialchars($res['timeslot']); ?></td>
                <td><?php echo $res['booking_date']; ?></td>
                <td><a href="?cancel=<?php echo $res['id']; ?>" class="cancel-link" onclick="return confirm('Cancel this reservation?')">Cancel</a></td>
            </tr>
        <?php endwhile; ?>
        <?php if ($reservations->num_rows === 0): ?>
            <tr><td colspan="5" style="text-align:center;">No reservations found.</td></tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>