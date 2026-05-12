<?php

session_start();

$conn = mysqli_connect("localhost", "root", "", "user_system");

if (!$conn) {
    die("Connection Failed");
}

/* REGISTER */

if(isset($_POST['register'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);

    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $profile = "";

    if(isset($_FILES['profile_pic']) && $_FILES['profile_pic']['name'] != "") {

        $profile = time() . "_" . $_FILES['profile_pic']['name'];

        move_uploaded_file(
            $_FILES['profile_pic']['tmp_name'],
            "uploads/" . $profile
        );
    }

    $sql = "INSERT INTO users(name, email, password, profile_pic)
            VALUES('$name', '$email', '$password', '$profile')";

    if(mysqli_query($conn, $sql)) {

        echo "<script>alert('Registration Successful');</script>";

    } else {

        echo "<script>alert('Registration Failed');</script>";
    }
}

/* LOGIN */

if(isset($_POST['login'])) {

    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";

    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0) {

        $user = mysqli_fetch_assoc($result);

        if(password_verify($password, $user['password'])) {

            $_SESSION['user'] = $user['name'];

        } else {

            echo "<script>alert('Wrong Password');</script>";
        }

    } else {

        echo "<script>alert('User Not Found');</script>";
    }
}

/* DELETE */

if(isset($_GET['delete'])) {

    $id = $_GET['delete'];

    mysqli_query($conn,
    "DELETE FROM users WHERE id='$id'");

    header("Location: index.php");
}

/* UPDATE */

if(isset($_POST['update'])) {

    $id = $_POST['id'];

    $name = mysqli_real_escape_string($conn, $_POST['name']);

    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $update_sql = "UPDATE users
                   SET name='$name',
                       email='$email'
                   WHERE id='$id'";

    if(mysqli_query($conn, $update_sql)) {

        echo "<script>
                alert('User Updated Successfully');
                window.location='index.php';
              </script>";

    } else {

        echo "<script>alert('Update Failed');</script>";
    }
}

/* LOGOUT */

if(isset($_POST['logout'])) {

    session_destroy();

    header("Location: index.php");
}

?>

<!DOCTYPE html>
<html>

<head>

<title>User Management System</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:Arial;
    background:#f1f5f9;
    padding:40px;
}

.container{
    max-width:1100px;
    margin:auto;
}

.title{
    text-align:center;
    margin-bottom:30px;
    color:#1e293b;
}

.card{
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    margin-bottom:30px;
}

h2{
    margin-bottom:20px;
    color:#334155;
}

form{
    display:flex;
    flex-direction:column;
    gap:15px;
}

input{
    padding:12px;
    border:1px solid #cbd5e1;
    border-radius:8px;
    font-size:15px;
}

button{
    padding:12px;
    border:none;
    border-radius:8px;
    background:#4f46e5;
    color:white;
    font-size:15px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#3730a3;
}

.logout-btn{
    background:#dc2626;
}

.logout-btn:hover{
    background:#991b1b;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

th{
    background:#4f46e5;
    color:white;
}

th, td{
    padding:14px;
    border:1px solid #ddd;
    text-align:center;
}

tr:nth-child(even){
    background:#f8fafc;
}

img{
    width:70px;
    height:70px;
    border-radius:50%;
    object-fit:cover;
}

.action-btn{
    padding:8px 12px;
    text-decoration:none;
    color:white;
    border-radius:6px;
    display:inline-block;
}

.delete{
    background:#dc2626;
}

.delete:hover{
    background:#991b1b;
}

.edit-btn{
    background:#16a34a;
    margin-top:10px;
}

.edit-form{
    margin-top:15px;
}

.welcome{
    margin-bottom:20px;
}

</style>

</head>

<body>

<div class="container">

<h1 class="title">User Management System</h1>

<?php if(isset($_SESSION['user'])) { ?>

<div class="card">

<h2 class="welcome">
Welcome <?php echo $_SESSION['user']; ?> 🎉
</h2>

<form method="POST">

<button class="logout-btn"
type="submit"
name="logout">

Logout

</button>

</form>

</div>

<div class="card">

<h2>Registered Users</h2>

<table>

<tr>

<th>ID</th>
<th>Profile</th>
<th>Name</th>
<th>Email</th>
<th>Actions</th>

</tr>

<?php

$result = mysqli_query($conn,
"SELECT * FROM users");

while($row = mysqli_fetch_assoc($result)) {

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>

<img src="uploads/<?php echo $row['profile_pic']; ?>"
onerror="this.src='https://via.placeholder.com/70';">

</td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['email']; ?></td>

<td>

<a class="action-btn delete"
href="?delete=<?php echo $row['id']; ?>"
onclick="return confirm('Delete this user?')">

Delete

</a>

<br><br>

<button class="edit-btn"
onclick="showEdit(<?php echo $row['id']; ?>)">
Edit
</button>

<div id="edit<?php echo $row['id']; ?>"
style="display:none;">

<form class="edit-form" method="POST">

<input type="hidden"
name="id"
value="<?php echo $row['id']; ?>">

<input type="text"
name="name"
value="<?php echo $row['name']; ?>"
required>

<input type="email"
name="email"
value="<?php echo $row['email']; ?>"
required>

<button type="submit"
name="update">

Update User

</button>

</form>

</div>

</td>

</tr>

<?php } ?>

</table>

</div>

<?php } else { ?>

<div class="card">

<h2>Register</h2>

<form method="POST"
enctype="multipart/form-data">

<input type="text"
name="name"
placeholder="Enter Name"
required>

<input type="email"
name="email"
placeholder="Enter Email"
required>

<input type="password"
name="password"
placeholder="Enter Password"
required>

<input type="file"
name="profile_pic"
required>

<button type="submit"
name="register">

Register

</button>

</form>

</div>

<div class="card">

<h2>Login</h2>

<form method="POST">

<input type="email"
name="email"
placeholder="Enter Email"
required>

<input type="password"
name="password"
placeholder="Enter Password"
required>

<button type="submit"
name="login">

Login

</button>

</form>

</div>

<?php } ?>

</div>

<script>

function showEdit(id){

    var form = document.getElementById("edit" + id);

    if(form.style.display === "none"){

        form.style.display = "block";

    } else {

        form.style.display = "none";
    }
}

</script>

</body>
</html>