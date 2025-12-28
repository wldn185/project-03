<?php
  include('./php/dbconn.php');

  $id = $_GET['id'];
  $id = mysqli_real_escape_string($conn, $id);

  // echo $id; //넘겨받은 id값 출력해보기
  $sql = "select * from pro3_notice where id='$id'";

  $result = mysqli_query($conn, $sql);
  $row = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="ko">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>렛츠단양 - 글내용보기</title>
    <?php include('./php/header.php'); ?>
    <style>
      main{
        padding-top:100px;
        width:96%; margin: 0 auto;
      }
      .notice_from h2{display:none;}
      textarea.form-control {
        min-height: calc(1.5em + .75rem + calc(var(--bs-border-width)* 2));
        background-color: var(--c_sub3);
        resize: none;
        height: 300px;
      }
      table{
        width: 96%; margin: 0 auto;
        border-top:2px solid var(--c_main2)
      }
      table caption, table th{display:none}
      table tr{
        line-height: 20px; 
        border-bottom:1px solid var(--c_sub3);
      }
      table td{padding: 20px 10px}
      
      table tr:last-child{border:none;}
      table tr:last-child td{padding-top:20px}
    </style>
    <main>
      <div class="back">
        <a href="javascript:window.history.back();" title="뒤로가기"><i class="bi bi-chevron-left"></i></a>
        <h2 class="title">공지사항</h2>
      </div>
      <section class="notice_from">
        <h2>글보기</h2>
        <form name="글내용보기" method="post" action="./php/delete.php">
          <input type="hidden" value="<?php echo $row['id']?>" name="id">
          <table>
            <caption>글내용보기</caption>
            <tr>
              <th>제목</th>
              <td style="font-size:var(--f_16); font-weight:var(--f_b)"><?php echo $row['subject']?></td>
            </tr>
            <tr>
              <th>작성자</th>
              <td><?php echo $row['name']?></td>
            </tr>
            <tr>  
              <th>작성날짜</th>
              <td><?php echo substr($row['datetime'],0,10)?></td>
            </tr>
            <tr>
              <th>내용</th>
              <td><?php echo $row['memo']?></td>
            </tr>
            <tr>
              <th><label for="pwd">비밀번호 : </label></th>
              <td class="input-group">
                <input type="password" id="pwd" name="pwd" class="form-control" placeholder="비밀번호를 입력하세요" style="margin:0">
                <input type="submit" value="삭제" class="btn submit" onclick='return formCheck();'>
              </td>
            </tr>
          </table>
        </form>
        <p class="text-center">      
          <a href='update.php?id=<?=$row['id']?>' title="수정하기" class="btn submit">수정하기</a>          
          <a href="list.php" title='목록' class="btn cancle">목록</a>
        </p>
      </section>
    </main>
    

    <?php include('./php/footer.php'); ?>
    <script>
      function formCheck(){
        // alert('dsfa');
        let pwd = document.getElementById('pwd').value;
        // console.log(pwd);
        if(pwd.length<1){
          alert('패스워드를 입력해주세요');
          return false;
        }else{
          return true;
        }
      }
    </script>
  </body>
</html>