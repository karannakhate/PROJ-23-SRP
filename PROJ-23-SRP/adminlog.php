<?php 

if(isset($_POST['submit'])){
  
  include 'dbconnection.php';
  $username=$_POST["username"];
  $password=$_POST["password"];
	$sql="Select * from adminlogin where username='$username'AND password='$password' ";
	$result = mysqli_query($conn,$sql);
	$num= mysqli_num_rows($result);
	if($num>=1){ 
		$login=true; 
		session_start();
		$_SESSION['login']= true;

  
		echo "<script>alert('Login Sucessfully')</script>";
		header('refresh:0; url=admin.php');
}  
else {
	echo "<script>alert('Invalid Username or password ')</script>";
		header('refresh:0; url=adminlog.php');
}  
} 

 ?>

<html><head>
	
	
	
<title>Staff Recruitment Portal</title>

	<link rel="shortcut icon" href="/static/img/clrLogo.png">
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
	<link rel="stylesheet" href="/static/style.css">

	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/semantic-ui/1.11.8/semantic.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/semantic-ui/1.11.8/semantic.min.js"></script>
    
	<div class="d-flex" id="navbarSupportedContent">
      <ul><br>
      <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="homepg.php"><b>Return to 𝐇𝐎𝐌𝐄</a>
        </li>
</ul>
<center>
<div class="row main_header" style="background-color:silver">
        <center>
           <br>
            <h1 style="display: inline;">Staff Recruitment Portal</h1>
           </center>
        <br>   
        <br>    
</div>
<br>

		<div class="col-sm-4">
			<div class="row" style="margin-top:3%;">
				<div class="col-sm-12">	
				</div>
			</div>
			
			<div class="well well-lg">
			<form method="POST" action="#">
	
					<div class="form-group">
				
						<label >Username</label>
						<input  class="form-control" name="username" required>
					</div>
					<div class="form-group">
						<label>Password</label>
						<input class="form-control" name="password" type="password" required>
					</div>

				<center>	<input type="submit" href="admin.php"  name="submit" class="btn btn-success btn-md" value="login"><center>
		   </form>
				<br>
				<br>
							
</div>
	    </div>
    </div>
</div>	
</body>
</div>
<center>
</head>
	</html>

	