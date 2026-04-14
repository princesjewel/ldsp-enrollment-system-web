<?php include 'dbconn.php';?>

<!DOCTYPE html>
<html>
<head>
    <title>Student CRUD</title>
    <style>
        body {
    font-family: Arial;
    background-color: #f4f6f9;
    margin: 20px;
}

h2 {
    color: #333;
}

form {
    background: white;
    padding: 15px;
    width: 350px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

input {
    width: 95%;
    padding: 12px;
    margin: 5px 0;
    border-radius: 100px;
    border: 1px solid #ccc;
}

button {
    background-color: #4caf9b;
    color: white;
    padding: 8px 12px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

button:hover {
    background-color: #4597a0;
}

table {
    margin-top: 20px;
    border-collapse: collapse;
    width: 100%;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

th {
    background-color: #4cacaf;
    color: white;
    padding: 10px;
}

td {
    padding: 10px;
    text-align: center;
}

tr:nth-child(even) {
    background-color: #f2f2f2;
}

a {
    text-decoration: none;
    padding: 5px 10px;
    border-radius: 5px;
}

a[href*="edit"] {
    background-color: #2196F3;
    color: white;
}

a[href*="delete"] {
    background-color: #f44336;
    color: white;
}

a:hover {
    opacity: 0.8;
}
</style>
</head>
<body>

<h2>Add Student</h2>
<form method="POST" action="add.php">
    Student ID: <input type="text" name="student_id" required><br>
    Name: <input type="text" name="name" required><br>
    Email: <input type=email" name="email" required><br>
    Course: <input type="text" name="course" required><br>
    <button type="submit">Add</button>
</form>

<h2>Student List</h2>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Student ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Course</th>
        <th>Action</th>
    </tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM students");

while ($row = mysqli_fetch_assoc($result)) {
?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['student_id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['course']; ?></td>
    <td>
        <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
        <a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>
