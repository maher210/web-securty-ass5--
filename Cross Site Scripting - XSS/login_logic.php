<?php
$host="localhost";
$username_db="root";
$password="";
$database_name="testdatabase";

$conn=new mysqli($host,$username_db,$password,$database_name);

if(isset($_POST["login"])){
    $email_form=$_POST["email"];
    $password_form=$_POST["password"];

    $sql_select="SELECT * FROM users where email='$email_form'";  
    $result=$conn->query($sql_select);
    $data=$result->fetch_assoc();
    if($result->num_rows>=1){
        $hashed_password=$data["password"];
        $user_name=$data["username"];
        if(password_verify($password_form,$hashed_password)){
            header("Location:home_page.php?username=$user_name");
        }else{
            echo "login fail";
        }
    }

}



?>