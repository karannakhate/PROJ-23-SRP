<?php  
if(isset($_POST['submit']))
{
  
include 'dbconnection.php';

$firstName=$_POST["firstName"];
$middleName=$_POST["middleName"];
$lastName=$_POST["lastName"];
$email=$_POST["email"];
$contact=$_POST["contact"];
$password1=$_POST["password1"];
$password2=$_POST["password2"];  
$gender=$_POST["gender"];
if($password1==$password2)
{
		$query = mysqli_query($conn,"SELECT * FROM user WHERE email ='$email'");
	  if(mysqli_num_rows($query)>0)
	  {
		echo "<script>alert('Email ID is already Registered')</script>";
	  }
	  else
	  {
		$sql="INSERT INTO `user` (`id`, `firstname`, `middlename`, `lastname`, `email`, `phoneno`, `password`, `gender`)
		VALUES (NULL, '$firstName', '$lastName', '$lastName', '$email', '$contact', '$password1', '$gender')";
	   $result =mysqli_query($conn,$sql);
      	$err=true; 
      	echo "<script>alert('Registration Sucessfully')</script>";
      	header('refresh:0; url=signin.php');
	  }
} 
else
{
	echo "<script>alert('PassWord Not Match')</script>";
    header('refresh:0; url=signup.php');
}  
}
 
?>

<html>
    <head>	
<title>Staff Recruitment Portal</title>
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
						<label for="lastName">Middle Name </label>
						<input for="lastName" class="form-control" name="middleName" required="" fdprocessedid="wm2yc9">
					</div>
					<div class="form-group">
						<label for="lastName">Last Name (Surname)</label>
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
					
                    <hr>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="dept">Gender</label>
                                <br><label class="radio-inline"><input type="radio" value="Male" name="gender" checked="">Male</label>
                                <label class="radio-inline"><input type="radio" value="Female" name="gender">Female</label>
                            </div>
                        </div>
                    </div>
                    <hr>
                
					<center><input type="submit" id="submit" name="submit" class="btn btn-success btn-md" fdprocessedid="1hr9s"></input></center>
				</form>
				<br>
			</div>
		</div>
	</div>



<div style="background-color:#8E4C4A; color: white; padding: 8px;">
	<center>Copyright<br>
  Designed and Developed by </center>
</div>
<style type="text/css">
	.copyright {
	  background-color:dark;
	  color: white;
	}
</style>
</body>
</head>
</html>