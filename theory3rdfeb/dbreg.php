<?php
$servername="localhost";
$username= "root";
$password= "";
$dbname= "registration";
//create conection
$conn = mysqli_connect($servername, $username, $password, $dbname);
// chacking the connection 
if(!$conn){
    die("connecting failed " . mysqli_connect_error());
}
//retrival of data 
$sql = "SELECT userID, FName, SName, Department, Salary FROM dbreg";
$result = mysqli_query($conn, $sql);
if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){  
        echo "userID". $row["userID"] ."". $row["FName"] .$row["SName"] .$row["Department"] .$row["Salary"] ."<br>";
    }}
    else{
        echo "Not Found";
    }
    mysqli_close($conn);
    ?>