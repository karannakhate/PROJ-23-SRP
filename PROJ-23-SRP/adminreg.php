<?php 
session_start(); 
if(!isset($_SESSION['login'])) { 

header ("location:signin.php");
}
?>
<?php  
if(isset($_POST['submit'])){
  
include 'dbconnection.php';

$firstName=$_POST["firstName"];
$middleName=$_POST["middleName"];
$lastName=$_POST["lastName"];
$email=$_POST["email"];
$contact=$_POST["contact"];
$password1=$_POST["password1"];
$password2=$_POST["password2"];  
$gender=$_POST["gender"];

if($password==$cpassword){
  $sql="INSERT INTO `user` (`id`, `firstname`, `middlename`, `lastname`, `email`, `phoneno`, `password`, `gender`)
   VALUES (NULL, '$firstName', '$lastName', '$lastName', '$email', '$contact', '$password1', '$gender')";
  $result =mysqli_query($conn,$sql);
  if($result){ 
      $err=true; 
      echo "<script>alert('Registration Sucessfully')</script>";
      header('refresh:0; url=signin.php');
  }   
} 
}
?>

<html>
    <head>	
<title>adminregustration</title>

	<link rel="shortcut icon" href="/static/img/clrLogo.png">
	
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
	<link rel="stylesheet" href="/static/style.css">

	<body>
    <div class="row main_header" style="background-color: silver;">
        <center>
           <br>
            <h1 style="display: inline;">Staff Recruitment Portal</h1>
           </center>
        <br>   
        <br>    
</div>
<div class="container">
	

		<div class="col-sm-6 col-sm-offset-3" style="margin-top: 60px;">
			<div class="well well-lg">
				<form method="POST" action="signup.php" >
			
					<div class="form-group">
						<label for="firstName">First Name</label>
						<input for="firstName" class="form-control" name="firstName" required="" fdprocessedid="3g73ul">
					</div>
					
					<div class="form-group">
						<label for="lastName">Last Name</label>
						<input for="lastName" class="form-control" name="lastName" required="" fdprocessedid="wm2yc9">
					</div>
					
					<div class="form-group">
						<label for="email">Email-ID</label>
						<input for="email" class="form-control" name="email" type="email" id="email" required="" fdprocessedid="71sn2w">
						<span id="msg" style="color: red; font-weight: bold;"></span>
					</div>
					
					<div class="form-group">
						<label for="contact">Phone Number</label>
						<input for="contact" class="form-control" name="contact" required="" maxlength="20" fdprocessedid="b317po">
					</div>
					<div class="form-group">
						<label for="password1">Password</label>
						<input for="password1" class="form-control" name="password1" type="password" required="" fdprocessedid="5tj728">
					</div>
					<div class="form-group">
						<label for="password2">Confirm Password</label>
						<input for="password2" class="form-control" name="password2" type="password" required="" fdprocessedid="fvlls9">
					</div>
					
                   
                
					<center><a><input type="submit" id="submit" name="submit" class="btn btn-success btn-md" fdprocessedid="1hr9s"></input></a></center>
				</form>
				<br>
			</div>
		</div>
	</div>