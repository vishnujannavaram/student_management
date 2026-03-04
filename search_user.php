<?php
include "config.php";

$search = $_POST['search'];

$query = mysqli_query($conn,"SELECT * FROM users 
    WHERE name LIKE '%$search%' OR email LIKE '%$search%'");

echo "<table border='1'>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Action</th>
</tr>";

while($row = mysqli_fetch_assoc($query)){
echo "<tr>
<td>".$row['id']."</td>
<td>".$row['name']."</td>
<td>".$row['email']."</td>
<td><a href='delete_user.php?id=".$row['id']."'>Delete</a></td>
</tr>";
}

echo "</table>";
?>