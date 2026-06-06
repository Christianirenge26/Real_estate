<?php 

include 'include/config.php';



mysqli_query($con,"update admin set status='3' where a_id='".$_GET['id']."'");
echo"<script>window.location.href='view-agent.php';</script>";		
	

?>