<?php 

if(isset($_POST['submit'])){
  
  include 'dbconnection.php';
  $username=$_POST["username"];
  $password=$_POST["password"];
	$sql="Select * from user where email='$username'AND password='$password' ";
	$result = mysqli_query($conn,$sql);
	$num= mysqli_num_rows($result);
	if($num>=1){ 
		$login=true; 
		session_start();
		$_SESSION['loggedin']= true;
		$_SESSION['username']= $username;    
		$_SESSION['password']= $password; 
  
		echo "<script>alert('Login Sucessfully')</script>";
		header('refresh:0; url=homepg.php');
}  
else {
	echo "<script>alert('Invalid Username or password ')</script>";
		header('refresh:0; url=signin.php');
}  
} 


 ?>

<html><head>
	
	
	
<title>staff Recruitment Portal</title>
	<link rel="shortcut icon" href="/static/img/clrLogo.png">
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
	<link rel="stylesheet" href="/static/style.css">

	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/semantic-ui/1.11.8/semantic.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/semantic-ui/1.11.8/semantic.min.js"></script>
    

<!--<script>
$(document).ready(function(){
   var $affectedElements = $("div, p, span.someClass"); 
   $affectedElements.each( function(){
    var $this = $(this);
    $this.data("orig-size", $this.css("font-size") );
   });

   $("#btn-increase").click(function(){
     changeFontSize(1);
   })

   $("#btn-decrease").click(function(){
     changeFontSize(-1);
   })

   $("#btn-orig").click(function(){
      $affectedElements.each( function(){
        var $this = $(this);
        $this.css( "font-size" , $this.data("orig-size") );
      });
   })

   function changeFontSize(direction){
     $affectedElements.each( function(){
        var $this = $(this);
        $this.css( "font-size" , parseInt($this.css("font-size"))+direction );
     });
   }

   $("#btn-col1").click(function(){
   	 document.body.style.background = "#4CAF50";
   })
   $("#btn-col2").click(function(){
   	 document.body.style.background = "#f44336";
   })
   $("#btn-col3").click(function(){
   	 document.body.style.background = "#e7e7e7";
   })
   $("#btn-col4").click(function(){
   	 document.body.style.background = "#555555";
   })
});
</script>-->

	<style type="text/css">
		body {
    background-image: url("image/img4.jpg");
	background-repeat: no-repeat;
	background-size: cover;

}

	</style>
</head>

<body>
    

	<!--<div style="background-color: silver; height: 42px;">
		<div style="float: right; padding: 3px;"> 
			<button class="ui tiny blue button" id="btn-decrease">A-</button>
			<button class="ui tiny blue button" id="btn-orig">A</button>
			<button class="ui tiny blue button" id="btn-increase">A+</button>
			<button class="button col cl1" id="btn-col1">G</button>
			<button class="button col cl2" id="btn-col2">R</button>
			<button class="button col cl3" id="btn-col3">U</button>
			<button class="button col cl4" id="btn-col4">B</button>

		</div>
	</div>-->
<br>
    <center style="clear:both;">
    	<a href=" "> <img src="image/images.jpg" align="center" height="100px" width="40%" alt="" title=""></a>
    </center>
	<br>
    
<div class="row main_header" style="background-color:silver">
        <center>
           <br>
            <h1 style="display: inline;"><b>𝐒𝐭𝐚𝐟𝐟 𝐑𝐞𝐜𝐫𝐮𝐢𝐭𝐦𝐞𝐧𝐭 𝐏𝐨𝐫𝐭𝐚𝐥</h1>
			<h3><marquee style="color:black;">𝐓𝐞𝐚𝐜𝐡𝐞𝐫𝐬 𝐚𝐫𝐞 𝐥𝐢𝐤𝐞 𝐟𝐥𝐨𝐰𝐞𝐫𝐬; 𝐭𝐡𝐞𝐲 𝐬𝐩𝐫𝐞𝐚𝐝 𝐭𝐡𝐞 𝐬𝐰𝐞𝐞𝐭 𝐬𝐦𝐞𝐥𝐥 𝐨𝐟 𝐤𝐧𝐨𝐰𝐥𝐞𝐝𝐠𝐞."</marquee></h3>
           </center>
        <br>   
        <br>    
</div>
<br>
<div class="container ">
	<div class="row" style="margin-top:1%;">
		<div class="col-sm-8">
			<div class="well ">
				<center><h2 style="margin-top:0px; "><span class="label label-primary">Notice</span></h2></center>
				<br>   

				<?php 
		 	$link = mysqli_connect("localhost","root","","srp");

		 	$query = "SELECT * FROM  noticetb";
		 	$query_run = mysqli_query($link,$query);
		 	$check_details = mysqli_num_rows($query_run)>0;

		 	if($check_details)
		 	{
		 		while ($row = mysqli_fetch_array($query_run))
		 		{  ?>
				<h3><?php echo $row['notice'] ?> </h3>
				<?php }} ?>
		

				<b>
				<p class="text-justify">
				</p>
				<p class="text-justify">	
				</p>
				<p class="text-justify">	
				</p>
				<p class="text-justify">
	</p>
				<!-- <hr>
				<center><h3 style="margin-top:0px;"><span class="label label-danger">Important Links</span></h3></center>
				<hr> -->
			
			<?php	$query = "SELECT * FROM  noticetb";
		 	$query_run = mysqli_query($link,$query);
		 	$check_details = mysqli_num_rows($query_run)>0;

		 	if($check_details)
		 	{
		 		while ($row = mysqli_fetch_array($query_run))
		 		{  ?>
						<h3><?php echo $row['link'] ?> </h3>
				<?php
        } }
		  ?>
			</b></div><b>
			
		</b></div><b>
		<div class="col-sm-4">
			<div class="row" style="margin-top:3%;">
				<div class="col-sm-12">	
				</div>
			</div>
			
			<div class="well well-lg">
			<form method="POST" action="signin.php">
	
					<div class="form-group">
				
						<label >Username</label>
						<input  class="form-control" name="username" require>
					</div>
					<div class="form-group">
						<label>Password</label>
						<input class="form-control" name="password" type="password" require>
					</div>

				<center>	<input type="submit" name="submit" class="btn btn-success btn-md" value="login"><center>
				
				
		   </form>
				<br>
				<br>
				<center><a class="btn btn-info btn-md" href="signup.php">New User Registration</a></center><br>
				<center><a class="btn btn-info btn-md" href="adminlog.php">Admin Login</a></center>
             </div>
		
	    </div>
	</b></div><b>
</b></div><b>
<!-- Footer -->
<footer class="bg-dark text-center text-white">
  <!-- Grid container -->
  <div class="container p-4">
    <!-- Section: Social media -->
    <section class="mb-4">
      <!-- Facebook -->
      <a  href="#!" role="button"
        ><i class="bi bi-facebook"></i></i
      ></a>

      <!-- Twitter -->
      <a href="#!" role="button"
        ><i class="bi bi-twitter"></i
      ></a>

      <!-- Google -->
      <a  href="#!" role="button"
        ><i class="bi bi-google"></i
      ></a>

      <!-- Instagram -->
      <a  href="https://instagram.com/vitthal_patil_8?igshid=ZDdkNTZiNTM=" role="button"
        ><i class="bi bi-instagram"></i
      ></a>

      <!-- Linkedin -->
      <a   href="#!" role="button"
        ><i class="bi bi-linkedin-in"></i
      ></a>

      <!-- Github -->
      <a   href="#!" role="button"
        ><i class="bi bi-github"></i
      ></a>
    </section>
    <!-- Section: Social media -->
  </div>
  <!-- Grid container -->

 
</footer>
<!-- Footer -->
</body>
</div>
</head>
	</html>

	