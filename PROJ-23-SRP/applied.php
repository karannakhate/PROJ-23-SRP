<?php 
    include 'dbconnection.php';
    session_start(); 
    $user=$_SESSION['username'];
    $job=$_GET['job'];
    include 'dbconnection.php';

    
    $query = "select * from seeker where email='$user'";
    $result=mysqli_query($conn,$query);
    $num= mysqli_num_rows($result);
    while($row=mysqli_fetch_assoc($result))
    {
    // $id=$row['id'];
    $fname=$row['firstname'];
    $lname=$row['lastname'];
    $email=$row['email'];
    $gender=$row['gender'];
    $contact=$row['contact'];
    $resume=$row['file1']; 
    
    } 
    if($num>0){
    $sql="INSERT INTO `application` (`id`, `job_profile`, `fname`, `lname`, `email`, `gender`, `contact`, `resume`, `interview`, `selection`)
     VALUES (NULL, '$job', '$fname', '$lname', '$user', '$gender','$contact', '$resume', 'pending','pending')";
  $result =mysqli_query($conn,$sql);
  if($result)
  { 
    //   $err=true; 
      echo "<script>alert('applied succefully')</script>";
      header('refresh:0; url=homepg.php');  
   }  }
   else{ 
    echo "<script>alert('imformation not found')</script>";
    header('refresh:0; url=seeker.php');

   }

?>

     


