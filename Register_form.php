<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
        }

        .container {
            width: 400px;
            margin: 50px auto;
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #333;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }

        input, textarea, select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        textarea {
            resize: none;
            height: 60px;
        }

        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px;
            margin-top: 15px;
            cursor: pointer;
            font-size: 16px;
        }

        input[type="submit"]:hover {
            background-color: #45a049;
        }

        p {
            text-align: center;
            margin-top: 15px;
        }

        a {
            text-decoration: none;
            color: #007BFF;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">

<h2>Student Registration</h2>

<form method="post" action="register_handler.php">

<label>First Name</label>
<input type="text" name="firstname" required>

<label>Last Name</label>
<input type="text" name="lastname" required>

<label>DOB</label>
<input type="date" name="dob" required>

<label>Address</label>
<textarea name="address" required></textarea>

<label>Phone</label>
<input type="text" name="phone" required>

<label>Section</label>
<select name="section">
    <option>A</option>
    <option>B</option>
</select>

<label>Gender</label>
<select name="gender">
    <option>Male</option>
    <option>Female</option>
</select>

<label>Hobby</label>
<input type="text" name="hobby">

<input type="submit" value="Register">

</form>

<p>
    <a href="login_form.php">Already registered? Login</a>
</p>

</div>

</body>
</html>
