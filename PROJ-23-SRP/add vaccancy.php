<?php 
session_start(); 
if(!isset($_SESSION['login'])) { 

header ("location:signin.php");
}
?>
<?php 
if(isset($_POST['submit'])){
  
include 'dbconnection.php';

$job=$_POST["job"];
$location=$_POST["location"];
$description=$_POST["description"];
$year=$_POST["year"];
  $sql= "INSERT INTO `job` (`id`, `job`, `location`, `description`, `year`) 
VALUES (NULL, '$job', '$location', '$description','$year')";
  $result =mysqli_query($conn,$sql);
  if($result){ 
      echo "<script>alert('Job Added Sucessfully')</script>";
      header('refresh:0; url=admin.php');
  }   
} 
?>

<html>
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
							
                           <div class=" row bg-white ml-4 mt-3" style="border-radius: 00px; height: 40px; width: 100%;">
			             	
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
						
					
                            
						</div>
						<div class="col-sm-10 mr-0 bg-white border-left p-0" style="height: 100vh; width: 100%;">
						<center>
							<h1>𝐀𝐝𝐝 𝐕𝐚𝐜𝐜𝐚𝐧𝐜𝐲</h1><hr>
</center>
<div class="container"  
<div class="dropdown">
<center> 
<form method="POST">
  <label for="location" style="color:black;"><center><b>Job Vaccancy Year:</label></center>
  <input type="text" id="location" size="20" name="year"><br><br>
</center>
  
  <div style="text-align:center"> 
 
  <label for="forjob" style="color:black; "><b>Vaccancy Name:</label><br>
  <select  id="forjob" name="job" >
    <option value="English Teacher">English Teacher</option>
    <option value="Math Teacher">Math Teacher</option>
    <option value="science Teacher">science Teacher</option>
    <option value="Chemistry Teacher">Chemistry Teacher</option>
    <option value="Computer Science Teacher">Computer Science Teacher</option>
  </select>

</div>
 
</div><br>
<center>
  <label for="location" style="color:black;"><center><b>Job Location:</label></center>
  <input type="text" id="location" size="30" name="location"><br><br>
</center>
<center>
  <label for="w3review" style="color:black;"><center><b>Job Description:</label></center>
  <textarea rows="4" cols="50" name="description"> </textarea>
  <br>
</center>
<div><br> 
 <center> <button type="submit"  name="submit"  class="btn btn-success"><b>ADD</button></center>
</div>
</form> 
						</div>
					</div>
				</div>
<!-- Optional JavaScript -->
		<!-- jQuery first, then Popper.js, then Bootstrap JS -->
		<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
		<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous"></script>
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.min.js" integrity="sha384-+YQ4JLhjyBLPDQt//I+STsc9iw4uQqACwlvpslubQzn4u2UU2UFM80nGisd026JF" crossorigin="anonymous"></script></body>
    </Body>
    </html>