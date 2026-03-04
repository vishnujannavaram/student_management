<?php
include "config.php";

if($_SESSION['role'] != "admin"){
    header("Location: login.php");
}

$result = mysqli_query($conn,"SELECT * FROM users");
$total_users = mysqli_num_rows($result);
?>

<h2>Admin Dashboard</h2>
<p>Total Users: <?php echo $total_users; ?></p>

<input type="text" id="search" placeholder="Search User">
<div id="result">
<table border="1">
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Action</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)){
?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><a href="delete_user.php?id=<?php echo $row['id']; ?>">Delete</a></td>
</tr>
<?php } ?>
</table>
</div>

<br>
<a href="logout.php">Logout</a>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$("#search").keyup(function(){
    var value = $(this).val();
    $.ajax({
        url:"search_user.php",
        method:"POST",
        data:{search:value},
        success:function(data){
            $("#result").html(data);
        }
    });
});
</script>