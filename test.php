<?php 

  include('./php/dbconn.php');

  $mb_id = $_SESSION['ss_mb_id'];
  $mb_name = $_SESSION['ss_mb_id'];

  echo $mb_id . '님';
  echo '<br>';
  echo $mb_name;

  phpinfo();

?>