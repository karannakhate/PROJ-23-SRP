<?php 
session_start(); 
if(!isset($_SESSION['username'])) { 

header ("location:signin.php");
}
?>
<?php  
if(isset($_POST['submit']))
{
  session_start(); 
    $user=$_SESSION['username'];
include 'dbconnection.php';

$firstName=$_POST["firstName"];
$middleName=$_POST["middleName"];
$lastName=$_POST["lastName"];
$email=$_POST["email"];
$gender=$_POST["gender"];
$contact=$_POST["contact"];
$ssc=$_POST["ssc"];
$hsc=$_POST["hsc"];
$ugp=$_POST["ugp"];
$ug=$_POST["ug"];
$ugun=$_POST["ugun"];
$pgp=$_POST["pgp"];
$pg=$_POST["pg"];
$pgun=$_POST["pgun"];
$phd=$_POST["phd"];
$file1=$_POST["file1"];  


$sql="INSERT INTO `seeker`(`id`, `firstname`, `middlename`, `lastname`, `email`, `contact`, `file1`, `gender`, `ssc`, `hsc`, `ugp`, `ug`, `pgp`, `pg`, `phd`, `ugun`, `pgun`)
  VALUES (NULL, '$firstName', '$middleName', '$lastName', '$user', '$contact','$file1' ,'$gender','$ssc','$hsc','$ugp','$ug','$ugun','$pgp','$pg','$pgun','$phd')";
  $result =mysqli_query($conn,$sql);
  if($result)
  { 
    //   $err=true; 
      echo "<script>alert('Registration Sucessfully')</script>";
      header('refresh:0; url=homepg.php');  
   } 
}
?>

<html>
    <head>
    <style>
        body {
    background-image: url('image/.jpg');
    background-repeat: no-repeat;
	background-size: cover;
}
</style>
        <body>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Staff Recruitment Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
  
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" crossorigin="anonymous"></script>
  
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
</div><br><br>
<title>Staff Recruitment Portal</title>
	<link rel="shortcut icon" href="">
	
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
	<link rel="stylesheet" href="/static/style.css">

	<body>
    <div class="row main_header" style="background-color: #8E4C4A;">
        <center>
          
            <h1 style=" color:white ;">𝐒𝐭𝐚𝐟𝐟 𝐑𝐞𝐜𝐫𝐮𝐢𝐭𝐦𝐞𝐧𝐭 𝐏𝐨𝐫𝐭𝐚𝐥</h1>
           </center>
          
           
</div>

<div class="container">
	
<form method="POST" >
    <fieldset>
    <legend>Personal Details</legend>
		
					<div class="form-group">
						<label for="firstName">First Name</label>
						<input for="firstName" class="form-control" name="firstName"  type="fname"required="" fdprocessedid="3g73ul">
					</div>
					<div class="form-group">
						<label for="lastName">Middle Name </label>
						<input for="lastName" class="form-control" name="middleName"  type="mname"required="" fdprocessedid="wm2yc9">
					</div>
					<div class="form-group">
						<label for="lastName">Last Name (Surname)</label>
						<input for="lastName" class="form-control" name="lastName"  type="lname"required="" fdprocessedid="wm2yc9">
					</div>
					
					<div class="form-group">
						<label for="email">Email-ID</label>
						<input for="email" class="form-control" name="email" type="email" id="email" required="" fdprocessedid="71sn2w">
						
             </div>
             <div class="form-group">
                                <label for="dept">Gender</label>
                                <br><label class="radio-inline"><input type="radio" value="Male" name="gender" checked="">Male</label>
                                <label class="radio-inline"><input type="radio" value="Female" required="" name="gender">Female</label>
                            </div>
					<div class="form-group">
						<label for="contact">Phone Number</label>
						<input for="contact" class="form-control" name="contact" type="contact" required="" maxlength="20" fdprocessedid="b317po">
					</div>
					<div class="form-group">
						<label for="Qualification">SSC percentage</label>
						<input for="ssc" class="form-control" name="ssc" type="text" required="" fdprocessedid="wm2yc9">
					</div>
          <div class="form-group">
						<label for="Qualification">HSC percentage</label>
						<input for="hsc" class="form-control" name="hsc" type="text" required="" fdprocessedid="wm2yc9">
					</div>
          <div class="form-group">
						<label for="Qualification">UG percentage</label>
						<input for="ugp" class="form-control" name="ugp" type="text" required="" fdprocessedid="wm2yc9">
					</div>
          <div class="form-group">
						<label for="Qualification">UG Field</label>
						<input for="ug" class="form-control" name="ug" type="text" required="" fdprocessedid="wm2yc9">
					</div>
          <div class="form-group">
						<label for="Qualification">UG University</label>
						<input for="ugun" class="form-control" name="ugun" type="text" required="" fdprocessedid="wm2yc9">
					</div>
          <div class="form-group">
						<label for="Qualification">PG percentage</label>
						<input for="pgp" class="form-control" name="pgp" type="text" required="" fdprocessedid="wm2yc9">
					</div>
          <div class="form-group">
						<label for="Qualification">PG Field</label>
						<input for="pg" class="form-control" name="pg" type="text" required="" fdprocessedid="wm2yc9">
					</div>
          <div class="form-group">
						<label for="Qualification">PG University</label>
						<input for="pgun" class="form-control" name="pgun" type="text" required="" fdprocessedid="wm2yc9">
					</div>
          <div class="form-group">
                                <label for="dept">Phd</label>
                                <br><label class="radio-inline"><input type="radio" value="yes" name="phd" checked="">Yes</label>
                                <label class="radio-inline"><input type="radio" value="no" required="" name="phd">No</label>
                                <label class="radio-inline"><input type="radio" value="Appeared" required="" name="phd">Appeared</label>
                            </div>
					<div class="form-group">
					
					<div class="input-group mb-3">
					<b><label class="input-group-text" for="inputGroupFile02"><b>Upload Resume</label>
                          <input type="file" name="file1" class="form-control"required=""  id="inputGroupFile02" accept=".pdf,.doc,.dox">
                          
                    </div>
                        </div>
                    </div>
					<center>
        
					<input type="submit" class="btn btn-success" value="Submit" name="submit">
					<center>
</legend>
</fieldset>
</form>
						
			</div>
		</div>
	</div>





<style type="text/css">
	.copyright {
	  background-color: #003A6A;
	  color: white;
	}
</style>
</body>
</head>
</html>