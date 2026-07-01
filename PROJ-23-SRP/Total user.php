<?php 
session_start(); 
if(!isset($_SESSION['login'])) { 

header ("location:signin.php");
}
?>
<?php   
    if(isset($_GET['interview'])){ 
		$id = $_GET['interview']; 
		$link = mysqli_connect("localhost","root","","srp");
		
		$query = "UPDATE `application` SET `interview`='Done' WHERE id='$id'";
		$query_run = mysqli_query($link,$query);
		if($query_run){ 
			echo "<script>alert('Interview Done Successfully')</script>";   
			header('refresh:0; url=Total user.php');
		}
	} 
	if(isset($_GET['select'])){ 
		$id = $_GET['select']; 
		$link = mysqli_connect("localhost","root","","srp");
		
		$query = "UPDATE `application` SET `selection`='Selected' WHERE id='$id'";
		$query_run = mysqli_query($link,$query);
		if($query_run){ 
			echo "<script>alert('Congratulations..,You are selected...')</script>";   
			header('refresh:0; url=Total user.php');
		}
	}   
	if(isset($_GET['nselect'])){ 
		$id = $_GET['nselect']; 
		$link = mysqli_connect("localhost","root","","srp");
		
		$query = "UPDATE `application` SET `selection`='Not Selected' WHERE id='$id'";
		$query_run = mysqli_query($link,$query);
		if($query_run){ 
			echo "<script>alert('status Updated...')</script>";   
			header('refresh:0; url=Total user.php');
		}
	}
?>


<!DOCTYPE html>
<html lang="en">
	<head>
		<!-- Required meta tags -->
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<title>Admin</title>

		<!-- Bootstrap CSS -->
		<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css" integrity="sha384-B0vP5xmATw1+K9KRQjQERJvTumQW0nPEzvF6L/Z6nronJ3oUOFUFpCjEUQouq2+l" crossorigin="anonymous">
	</head>
	<body>	
				<nav class="navbar navbar-expand-lg navbar-light bg-light">
				  <a class="navbar-brand" href="#">𝐒𝐭𝐚𝐟𝐟 𝐑𝐞𝐜𝐫𝐮𝐢𝐭𝐦𝐞𝐧𝐭 𝐏𝐨𝐫𝐭𝐚𝐥 |</a>
				<!-- <h6 style="color: black;">WELCOME </h6>-->
				  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
				    <span class="navbar-toggler-icon"></span>
				  </button>
						<a href="homepg.php" style="text-decoration: none;" class="text-dark">𝐇𝐎𝐌𝐄</a>
				  <div class="collapse navbar-collapse justify-content-end" id="navbarSupportedContent">
				    <ul class="navbar-nav ms-auto">
				      <li class="nav-item">
						<a href="signin.php" style="text-decoration: none;" class="text-dark">𝐥𝐨𝐠𝐨𝐮𝐭</a>
				      </li>
				    </ul>
				  </div>
				</nav>
				<div class="container-fluid bg-dark">
					<div class="row p-1" style="height: 100vh;">
						<div class="col-sm-2 ml-0 bg-dark border-right p-0" style="height: 100vh;">
							<div class="row bg-white ml-4 mt-3" style="border-radius: 00px; height: 40px; width: 100%; ">
								<p class="text-dark ml-3"><a href="#" style="text-decoration: none; color:Red;">🎯𝐃𝐚𝐬𝐡𝐛𝐨𝐚𝐫𝐝🎯</a></p>
							</div>
							<!-- <div class="row bg-dark ml-4 mt-3" style="border-radius: 20px; height: 40px; width: 100%;">
								<p class="text-white ml-3">𝐔𝐬𝐞𝐫</p>
							</div> -->
                           <div class=" row bg-white ml-4 mt-3" style="border-radius: 00px; height: 40px; width: 100%;">
			             	<!--  <a class="dropdown-toggle text-dark ml-3" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="text-decoration: none;">
							    𝐔𝐬𝐞𝐫
							  </a>

							  <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">

							    <a class="dropdown-item" href="delete.php">𝐑𝐞𝐦𝐨𝐯𝐞 𝐔𝐬𝐞𝐫</a>
							    <a class="dropdown-item" href="total user.php">𝐓𝐨𝐭𝐚𝐥 𝐔𝐬𝐞𝐫</a>
							  </div>-->
							  <p class="text-dark ml-3"><a href="total user.php" style="text-decoration: none; color: black;">𝐀𝐩𝐩𝐥𝐢𝐞𝐝 𝐔𝐬𝐞𝐫</a></p>
							  
							</div>
                            <div class="row bg-white ml-4 mt-3" style="border-radius: 00px; height: 40px; width: 100%;">
								<p class="text-dark ml-3"><a href="totlvac.php" style="text-decoration: none; color: black;">𝐓𝐨𝐭𝐚𝐥 𝐕𝐚𝐜𝐜𝐚𝐧𝐜𝐲</a></p>
							</div>
							<div class="row bg-white ml-4 mt-3" style="border-radius: 00px; height: 40px; width: 100%;">
								<p class="text-dark ml-3"><a href="add vaccancy.php" style="text-decoration: none; color: black;">𝐀𝐝𝐝 𝐕𝐚𝐜𝐜𝐚𝐧𝐜𝐲</a></p>
							</div>
                            
							<div class="row bg-white ml-4 mt-3" style="border-radius: 00px; height: 40px; width: 100%;">
								<p class="text-dark ml-3"><a href="notice.php" style="text-decoration: none; color: black;">𝐀𝐝𝐝 𝐍𝐨𝐭𝐢𝐜𝐞 𝐚𝐧𝐝 𝐋𝐢𝐧𝐤𝐬</a></p>  
							</div> 
							<div class="row bg-white ml-4 mt-3" style="border-radius: 00px; height: 40px; width: 100%;">
								<p class="text-dark ml-3"><a href="aresult.php" style="text-decoration: none; color: black;">𝐑𝐞𝐬𝐮𝐥𝐭</a></p>  
							</div>
						
					
                            
						</div>
						<div class="col-sm-10 mr-0 bg-white border-left p-0" style="height: 100vh; width: 100%;">  
            <center><h2><b>𝐀𝐏𝐏𝐋𝐈𝐄𝐃 𝐔𝐒𝐄𝐑</h2></center>
            <hr>
            <main>
            <table class="table">
        <thead>
            <tr>
            <th scope="col">ID</th>
			<th scope="col">Job Profile</th>
            <th scope="col">First Name</th>
            <th scope="col">Last Name</th>
            <th scope="col">email</th>
            <th scope="col">gender</th>
            <th scope="col">contact</th>
			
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
			$pathnotselect="Total user.php?nselect=".$row['id'] ;
			?>
        <tbody>
            <tr>
            <th scope="row"><?php echo $row['id'] ?></th>
            <td><?php echo $row['job_profile'] ?></td>
			<td><?php echo $row['fname'] ?></td>
            <td><?php echo $row['lname'] ?></td>
            <td><?php echo $row['email'] ?></td>
            <td><?php echo $row['gender'] ?></td>
            <td><?php echo $row['contact'] ?></td>
			<td><a href="<?php echo $pathinterview; ?>" class="btn btn-success">Interview<a></td>
			<td><a href="<?php echo $pathselect; ?>" class="btn btn-success">Select<a></td>
            <td><a href="<?php echo $pathnotselect; ?>" class="btn btn-success">Not Selected<a></td>
            </tr>
            <?php
                }
            
            ?>
        </tbody>
        </table>
        
              </main>
							
						</div>
					</div>
				</div>
<!-- Optional JavaScript -->
		<!-- jQuery first, then Popper.js, then Bootstrap JS -->
		<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
		<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous"></script>
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.min.js" integrity="sha384-+YQ4JLhjyBLPDQt//I+STsc9iw4uQqACwlvpslubQzn4u2UU2UFM80nGisd026JF" crossorigin="anonymous"></script></body>
</html>
 
 
 
 
 
 
 
 
 