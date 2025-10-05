<?php
session_start();

$title = $_REQUEST['title'];
$details = $_REQUEST['details'];
$date = $_REQUEST['date'];
$min_length = 8;  

$errors = [];

$userDate =  strtotime($date);
$today = strtotime('today');


// title part starts
if (empty($title)){
 $errors['title_error'] = "please Enter a Title";
} else if(strlen($title) < 4){
 $errors['title_error'] = "please Enter a Valid Title";
} else if(strlen($title) > 12){
 $errors['title_error'] = "please Enter a Short Title";
}

if(count($errors) == 0){
//  fbrfgrf
} else{
 $_SESSION['errors'] = $errors;
  $_SESSION['old_data'] = $_REQUEST;

 header("Location: ../index.php");
};

// details part starts

if (empty($details)) {
 $errors['details_error'] = "details errors";
}else if(strlen($details) < $min_length ){
 $errors['details_error'] = "please enter a large details";
}else if(strlen($details) > 20) {
  $errors['details_error'] = "please enter a short details";
}


if (count($errors) == 0) {
//  vedfyefe
}else{
 $_SESSION['details_errors'] = $errors;
   $_SESSION['old_data'] = $_REQUEST;
 header("location: ../index.php");
};


// *date part starts

if (!empty($date) && $userDate < $today) {
    $errors['date_error'] = "Please Enter a valid date!";
}


if(count($errors) > 0){
  $_SESSION['form_errors'] = $errors;
  $_SESSION['old_data'] = $_REQUEST;
  header("location:../index.php");
}else{

  include_once "../database/env.php";
  $query = "INSERT INTO `todos`(`title`, `details`, `date`) VALUES ('$title','$details','$date')";
  $response = mysqli_query($conn , $query);

 if ($response) {
  $_SESSION['res'] = [
    'type' => 'success',
    'msg' => 'Sign up successfully',
  ];
  header("Location: ../skills.php");
  exit;
} else {
  $_SESSION['res'] = [
    'type' => 'error',
    'msg' => 'Something went wrong! Try Again',
  ];
  header("Location: ../index.php");
  exit;
}
}
?>