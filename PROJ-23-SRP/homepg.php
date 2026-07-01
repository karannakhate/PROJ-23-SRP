<?php 
session_start(); 
if(!isset($_SESSION['username'])) { 

header ("location:signin.php");
}
?>
<html>
    <head>
      <style>
        body {
    background-image: url('image/img.jpg');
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

   <?php  
   $username=$_SESSION['username'];
   $link = mysqli_connect("localhost","root","","srp");

   $query = "SELECT * FROM `user` WHERE email='$username'";   
   $query_run = mysqli_query($link,$query);
   $check_details = mysqli_num_rows($query_run)>0;
   $row = mysqli_fetch_array($query_run)
	
  ?> 
    <a class="navbar-brand" href="#"><b>𝐒𝐭𝐚𝐟𝐟 𝐑𝐞𝐜𝐫𝐮𝐢𝐭𝐦𝐞𝐧𝐭 𝐏𝐨𝐫𝐭𝐚𝐥 | 𝐇𝐨𝐦𝐞𝐩𝐚𝐠𝐞
|<h5><hr>welcome_ <?php echo $row['firstname']; ?></h5></a> 
      
 
    <button class="navbar-toggler"  style="background-color:pink"  type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="d-flex" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
      <a href="seeker.php"  class="btn btn-primary">𝐅𝐢𝐥𝐥 𝐏𝐫𝐨𝐟𝐢𝐥𝐞</a>&nbsp
      <a href="result.php"  class="btn btn-primary">𝐑𝐞𝐬𝐮𝐥𝐭</a>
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
      <!-- <form class="d-flex" role="search"> -->
        <!-- <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"> -->
        <!-- <button class="btn btn-outline-success" type="submit">𝐒𝐞𝐚𝐫𝐜h</button> -->
      </form>
    </div>
  </div>
</nav> 
</div><br><br>
<h1><marquee style="color:red;">𝔽𝕚𝕟𝕕 𝕐𝕠𝕦𝕣 𝔻𝕣𝕖𝕒𝕞 𝕁𝕠𝕓 ℍ𝕖𝕣𝕖 </marquee></h1>
<hr>
<!-- <center> -->
  <!-- <h3>𝙵𝚒𝚕𝚕 𝚍𝚎𝚝𝚊𝚒𝚕𝚜 𝚋𝚎𝚏𝚘𝚛𝚎 𝚊𝚙𝚙𝚕𝚢𝚒𝚗𝚐 𝚊 𝚓𝚘𝚋:</h3> -->
<!-- <a href="seeker.php"  class="btn btn-primary">𝐅𝐢𝐥𝐥 𝐏𝐫𝐨𝐟𝐢𝐥𝐞 𝐃𝐞𝐭𝐚𝐢𝐥𝐬</a> -->
  <!-- </center><br><br> -->


<!-- <center> 
<div class="container">
<div id="carouselExampleAutoplaying" class="carousel slide bg-dark" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      
      <img src="image/hire.png" class="d-block w-8-100 h=" alt="...">
    </div>
    <div class="carousel-item">
      <img src="image/hire7.png" class="d-block w-80" alt="...">
    </div>
    <div class="carousel-item">
      <img src="image/img2.png" class="d-block w-80" alt="...">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
</div> 
</center><br><br>--> 
<div class="container">
<h3>Find Acadmic Yearwise Vaccancy</h3>
      <form method="post">
         <select name = "dropdown">
            <option value = "2021-2022">2021-2022</option>
            <option value = "2022-2023">2022-2023</option>
            <option value = "2023-2024">2023-2024</option>
            <option value = "2024-2025">2024-2025</option>
        </select><br>
        <input type="submit" name="filter" value="filter"/>
      </form><br>
      
</div><br>
<div class="container">
<div class="card text-white" style="background-color:gray;">
  <div class="card-header">
  𝐕𝐚𝐜𝐜𝐚𝐧𝐜𝐲:
  </div>  
  <?php
if(isset($_POST['filter']))
{
  $year = $_POST['dropdown'];
  // echo $year;
  include('dbconnection.php');

  $query="select * from job where year='$year'";
  $result=mysqli_query($conn,$query);
		 		while ($row = mysqli_fetch_array($result))
		 		{ 
          $user=$_SESSION['username'];
          $job=$row['job']; 
          $query = "select * from application where email='$user' AND job_profile='$job'";
          $res=mysqli_query($conn,$query);
          $num= mysqli_num_rows($res);
          ?> 
        
  <div class="card-body"> 
  <h5 class="card-title"><?php echo $row['year'] ?></h5> 
    <h5  class="card-title"><h5><?php echo $row['job'] ?></h5> 
    <h5 class="card-title"><?php echo $row['location'] ?></h5> 
    <p class="card-text"><?php echo $row['description']?></p>
    <?php 
      


    $path="applied.php?job=".$row['job'];
     
     if($num>0){
     ?> 
    <a href="#" class="btn btn-primary"><?php echo "Applied"; ?> </a> 
    <?php 
     }
     else{?>
        <a href="<?php echo $path; ?>" class="btn btn-primary"><?php echo "apply"; ?> </a>

    <?php }
        }
        ?>
  <hr>
</div>
<?php
}
?>
</div>
</div>
</div>
</head><br>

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
 
</footer>

      </div>
      </form>
    </div>
    </div>
  </div>
</body>
</html> 

        