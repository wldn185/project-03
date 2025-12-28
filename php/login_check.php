<?php
  include("./dbconn.php"); //데이터베이스 연결

  $mb_id = trim($_POST['mb_id']);  //login폼에서 전달받은 값을 변수에 저장한다.
  $mb_password = trim($_POST['mb_password']); //login폼에서 전달받은 값을 변수에 저장한다

  //db에서 아이디, 패스워드를 조회하여 일치하는지 확인하고 로그인 성공하게끔 한다.
  $sql = "select * from pro3_member where mb_id='$mb_id'";
  // $result = mysqli_query($conn, $sql); //조회한 결과를 변수에 저장
  // $mb = mysqli_fetch_assoc($result); 

  // 입력한 비밀번호를 MySQL password() 함수를 이용해 암호화해서 가져옴
  // $sql = "select PASSWORD('$mb_password') AS pass";

  $result = mysqli_query($conn,$sql);
  $row = mysqli_fetch_array($result);
  $password = $row['mb_password'];

  if(password_verify($mb_password, $password)) { //아이디나 패스워드를 입력하지 않았다면 아래 에러 출력하고 다시 로그인 페이지로 이동한다.
    echo "<script>alert('로그인성공하셨습니다.');</script>";
    echo "<script>location.replace('../index.php');</script>";
    $_SESSION['ss_mb_id'] = $mb_id; // 아이디, 비밀번호 확인 후 세션 생성
    exit;
  }else{
    echo "<script>alert('회원정보가 없거나 다릅니다. 다시 입력해주세요.');</script>";
    echo "<script>location.replace('../login.php');</script>";
  }

  // echo $password . '<br>';
  // echo $mb['mb_password'];
  

mysqli_close($conn); // 데이터베이스 접속 종료
// 세션이 있다면 회원목록 페이지로 이동
// if(isset($_SESSION['ss_mb_id'])) {
//   echo "<script>alert('로그인 되었습니다.');</script>";
//   echo "<script>location.replace('../index.php');</script>";
// }

?>