
<?php

session_start();

if(!isset($_SESSION["id"]))
{
    header("Location: login.php");
    exit();
}

include("db.php");

$message="";

if(isset($_POST["change"]))
{
    $old_id=$_POST["old_id"];
    $new_id=$_POST["new_id"];

    $check="SELECT * FROM student WHERE ID='$old_id'";
    $result=mysqli_query($conn,$check);

    if(mysqli_num_rows($result)>0)
    {
        $check_new="SELECT * FROM student WHERE ID='$new_id'";
        $result_new=mysqli_query($conn,$check_new);

        if(mysqli_num_rows($result_new)>0)
        {
            $message="New ID Already Exists";
        }
        else
        {
            $sql="UPDATE student SET ID='$new_id' WHERE ID='$old_id'";

            if(mysqli_query($conn,$sql))
            {
                $_SESSION["id"]=$new_id;

                $message="ID and Password Changed Successfully";
            }
            else
            {
                $message="Change Failed";
            }
        }
    }
    else
    {
        $message="Old ID Not Found";
    }
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Change Password</title>

</head>

<body>

<h1 align="center">
Change Password
</h1>

<hr>

<form method="post">

Old ID

<br>

<input type="number" name="old_id" required>

<br><br>

New ID / Password

<br>

<input type="number" name="new_id" required>

<br><br>

<input type="submit" name="change" value="Change Password">

<br><br>

<a href="dashboard.php">
<input type="button" value="Back">
</a>

<br><br>

<span style="color:red;">
<?php echo $message; ?>
</span>

</form>

<hr>

<h2 align="center">Student Information</h2>

<table border="1" cellpadding="10" align="center">

<tr>

<th>ID</th>
<th>Username</th>
<th>Age</th>
<th>Department</th>

</tr>

<?php

$sql="SELECT * FROM student";

$result=mysqli_query($conn,$sql);

while($row=mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row["ID"]; ?></td>

<td><?php echo $row["Username"]; ?></td>

<td><?php echo $row["Age"]; ?></td>

<td><?php echo $row["Dept"]; ?></td>

</tr>

<?php

}

?>

</table>

<hr>

<p align="center">

Copyright &copy; <?php echo date("Y"); ?>

</p>

</body>

</html>
