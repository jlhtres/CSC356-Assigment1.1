<!-- review.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Application Review - Red Life Tours</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="nav">
        <a href="home.php">Home</a> |
        <a href="apply.php">Pilot Application</a>
    </div>

    <h1>Your Application Has Been Received</h1>
    <p>Thank you for applying to be a pilot with Red Life Tours. Below is the information you provided:</p>

    <?php
        $fullName     = htmlspecialchars($_POST['fullName'] ?? '');
        $email        = htmlspecialchars($_POST['email'] ?? '');
        $age          = htmlspecialchars($_POST['age'] ?? '');
        $flightHours  = htmlspecialchars($_POST['flightHours'] ?? '');
        $experience   = htmlspecialchars($_POST['experience'] ?? '');
        $reason       = htmlspecialchars($_POST['reason'] ?? '');
    ?>

    <ul>
        <li><strong>Name:</strong> <?php echo $fullName; ?></li>
        <li><strong>Email:</strong> <?php echo $email; ?></li>
        <li><strong>Age:</strong> <?php echo $age; ?></li>
        <li><strong>Total Flight Hours:</strong> <?php echo $flightHours; ?></li>
        <li><strong>Main Experience:</strong> <?php echo $experience; ?></li>
    </ul>

    <h3>Your Reason for Applying</h3>
    <p><?php echo nl2br($reason); ?></p>

    <p><a href="apply.php">Go back to the application form</a></p>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Red Life Tours</p>
    </footer>

</body>
</html>
