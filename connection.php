<?php
$conn=mysqli_connect("localhost","root","","school");
if($conn==true){
    echo"connected";
}
else{
    echo"not connected";
}
?>