<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
</head>
<body>

<h2>Add Student</h2>

<form method="post" action="add_student_handler.php">

    <input type="text" name="firstname" placeholder="First Name" required><br><br>
    <input type="text" name="lastname" placeholder="Last Name" required><br><br>
    <input type="date" name="dob" required><br><br>
    <input type="text" name="address" placeholder="Address" required><br><br>
    <input type="text" name="phone" placeholder="Phone" required><br><br>

    Gender:
    <input type="radio" name="gender" value="Male" required> Male
    <input type="radio" name="gender" value="Female"> Female<br><br>

    Section:
    <select name="section" required>
        <option value="">Select Section</option>
        <option value="A">A</option>
        <option value="B">B</option>
    </select><br><br>

    Hobby: <input type="text" name="hobby"><br><br>

    <button type="submit">Save Student</button>
</form>

<br>
<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>
