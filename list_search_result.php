<?php
  include('./php/dbconn.php'); //db계정과 연결
?>

<html lang="ko">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>렛츠단양 - 공지사항</title>
    <?php include('./php/header.php'); ?>    
    <style>
      main{
        padding-top:100px;
        width:96%; margin: 0 auto;
      }
      .search{padding:30px 0}
      table{
        width: 100%; margin: 0 auto;
        border-top:2px solid var(--c_main2);
        margin-top:30px;
      }
      table caption{display:none}
      table tr{
        line-height: 20px; 
        border-bottom:1px solid var(--c_sub3)
      }
      table td{padding: 20px 10px}
      table tr:last-child{border:none;}
      table tr:last-child td{padding-top:20px}
      .numbers{font-size: 14px; padding: 0px 10px;}
    </style>

    <main>
      <section class="notice_list">
        <div class="back">
          <a href="javascript:window.history.back();" title="뒤로가기"><i class="bi bi-chevron-left"></i></a>
          <h2 class="title">공지사항</h2>
        </div>
        <table>
          <caption>게시판 목록</caption>
          <!-- <thead>
            <tr>
              <th>No.</th><th>제목</th><th>작성자</th><th>작성일</th>
            </tr>
          </thead> -->
          <tbody>
            <?php 
              $search = $_POST['search'];
              // echo "$search";
              $sql = "select * from pro3_notice where subject='$search' or memo='$search'";
              $result = mysqli_query($conn, $sql);
                for($i=0; $row=mysqli_fetch_array($result); $i++): ?>
                  <tr>
                    <td>
                      <h3 style="font-size:var(--f_16); font-weight:var(--f_b)"><a href="view.php?id=<?php echo $row['id']?>" title="<?php echo $row['subject']?>"><?php echo $row['subject'] ?></a></h3>
                      <p style="font-size:var(--f_14)"><?php echo $row['name'] ?></p>
                      <small style="font-size:var(--f_12); float:right; padding-top: 8px"><?php echo date("Y-m-d", strtotime($row['datetime'])) ?>
                      <!-- <td><?php //echo substr($row['datetime'],0,10) ?></td> --></p>
                    </td>
                  </tr>
              <?php endfor; ?>
              
              <?php
                if($result==''){
                  echo '<script>alert("검색결과가 없습니다. 이전페이지로 이동합니다.");</script>';
                  echo '<script>Location.replace("list.php");</script>';
                }
              
              ?>
          </tbody>
        </table>
      </section>
    </main>
    <?php include('./php/footer.php'); ?>
    <!-- <form name="글내용보기" method="post" action="./php/delete.php">
      <input type="hidden" name="id" value="<?php echo $row['id']?>">
      <main>
        
      </main>  -->
  </body>
</html>