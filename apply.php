<!-- apply.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pilot Application - Red Life Tours</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="nav">
        <a href="home.php">Home</a> |
        <a href="apply.php">Pilot Application</a>
    </div>

    <h1>Mars Pilot Application</h1>
    <p>Please fill out the form below. All required fields (*) must be completed.</p>

    <form action="review.php" method="post" onsubmit="return validateForm();">

        <label for="fullName">Full Name *</label>
        <input type="text" id="fullName" name="fullName">

        <label for="email">Email Address *</label>
        <input type="text" id="email" name="email">

        <label for="age">Age (must be 21 or older) *</label>
        <input type="number" id="age" name="age">

        <label for="flightHours">Total Flight Hours in Any Aircraft *</label>
        <input type="number" id="flightHours" name="flightHours">

        <label for="experience">Main Type of Experience *</label>
        <select id="experience" name="experience">
            <option value="">-- Please choose one --</option>
            <option value="simulator">Flight simulator only</option>
            <option value="small_planes">Small planes</option>
            <option value="commercial">Commercial jets</option>
            <option value="military">Military aircraft</option>
        </select>

        <label for="reason">Why do you want to be a Mars tour pilot? *</label>
        <textarea id="reason" name="reason" rows="4"></textarea>

        <br>
        <input type="submit" value="Submit Application">

    </form>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Red Life Tours</p>
    </footer>

    <script src="validation.js"></script>

</body>
</html>
