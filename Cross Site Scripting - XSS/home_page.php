<?php 
$username=htmlspecialchars($_GET["username"]);
$host="localhost";
$username_db="root";
$password="";
$database_name="testdatabase";

$conn=new mysqli($host,$username_db,$password,$database_name);

 $sql_select="SELECT * FROM comments";  
    $result=$conn->query($sql_select);
    $data=$result->fetch_all();

foreach($data as $key=>$value){
    foreach($value as $key => $comment_data){
       echo htmlspecialchars($comment_data)."<br>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="XSS attacks">
    <title>Home page</title>
</head>
<body>

<h1>hello <?php echo $username?> in home page</h1>
<form action="add_comment_logic.php" method="post">
    <textarea name="comment">

    </textarea>
    <input type="submit" name="add_comment" value="add coment">

</form>
 
    
</body>
</html>

