<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

  </head> 





  <body> 
     <nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
 
    <a class="navbar-brand" href="#">𝐒𝐭𝐚𝐟𝐟 𝐑𝐞𝐜𝐫𝐮𝐢𝐭𝐦𝐞𝐧𝐭 𝐏𝐨𝐫𝐭𝐚𝐥 |</a>
    <button class="navbar-toggler"  style="background-color:pink"  type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="d-flex" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-4 mb-lg-0">
          <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="homepg.php">𝐇𝐎𝐌𝐄</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="about.php">𝐀𝐛𝐨𝐮𝐭</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="contact.php">𝐂𝐨𝐧𝐭𝐚𝐜𝐭</a>
        </li>
         
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="logout.php">𝐋𝐨𝐠𝐨𝐮𝐭</a>
          </li>
</ul>
      
    </div>
  </div>
</nav>  


<main>
<table class="table">
<thead>
<tr>
<th scope="col">ID</th>
<th scope="col">Job Profile</th>
<th scope="col">First Name</th>
<th scope="col">Last Name</th>
<th scope="col">email</th>
<th scope="col">interview</th>
<th scope="col">Result</th>

<!--delete user
<th scope="col">Action</th>-->


</tr>
</thead>
<?php

include 'dbconnection.php';

$query = "select * from application";
// $query = "select * from seeker where usename='$user'";
$result=mysqli_query($conn,$query);

while($row=mysqli_fetch_assoc($result))
{

?><?php  
$pathinterview="Total user.php?interview=".$row['id'];
$pathselect="Total user.php?select=".$row['id'] ;
?>
<tbody>
<tr>
<th scope="row"><?php echo $row['id'] ?></th>
<td><?php echo $row['job_profile'] ?></td>
<td><?php echo $row['fname'] ?></td>
<td><?php echo $row['lname'] ?></td>
<td><?php echo $row['email'] ?></td>
<td><?php echo $row['interview'] ?></td>
<td><?php echo $row['selection'] ?></td>
</tr>
<?php
    }

?>
</tbody>
</table>

  </main>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

  </body>
</html>

