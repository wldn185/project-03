<?php
  include('./php/dbconn.php'); //db계정과 연결

  $sql = "select * from pro3_notice";
  $result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="ko">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>레츠단양 - 공지사항</title>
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
        <!-- 검색 -->
        <form name="목록조회" method="post" action="list_search_result.php" class="search">
          <p>
            <span class="input-group" style="width:200px; float:right;">
              <input type="search" id="search" name="search" class="form-control" placeholder="검색(제목+내용)">
              <input type="submit" value="검색" id="search_btn" onclick= "return form_check();" class="btn submit">
            </span>
            <a href="write.php" title="글쓰기" class="btn submit" style="float:left">글 작성하기</a>
          </p>
        </form>
        <table>
          <caption>게시판 목록</caption>
          <tbody>
            <?php 
              $num = 50;
              //한 페이지에 보여질 게시물 개수
              $list_num = 5;
              
              //이전, 다음 버튼 클릭시 나오는 페이지 수
              $page_num =3;
              
              //현재 페이지
              $page = isset($_GET["page"])? $_GET["page"] : 1;
              
              // 전체페이지수 계산
              $total_page = ceil($num / $list_num);
              //10페이지 = 게시물 50개 / 5 한페이지 출력개수
              
              //전체블럭 계산
              $total_block = ceil($total_page / $page_num);
              //3.333333 =  10/3
              
              //현재블럭번호 계산
              $now_block = ceil($page / $page_num);
              
              //블럭당 시작페이지 번호
              $s_pageNum = ($now_block - 1) * $page_num + 1;
              
              //데이터가 0인 경우
              if($s_pageNum <= 0){ $s_pageNum = 1; };
              
              //블럭당 마지막페이지 번호
              $e_pageNum = $now_block * $page_num;
              
              //마지막 번호가 전체 페이지번호보다 크다면 동일한 값을 준다.
              if($e_pageNum > $total_page){ $e_pageNum = $total_page; };
      
              $start = ($page - 1) * $list_num;
              $cnt = $start + 1;

              // $sql = "select * from pro3_notice order by id DESC";
              // $result = mysqli_query($conn, $sql);       
              $query = "select * from pro3_notice order by id DESC limit $start, $list_num;";
              $result = mysqli_query($conn, $query);     
              for($i=0; $row=mysqli_fetch_assoc($result); $i++): 
            ?>
              <tr>
                <td>
                  <!-- <?php echo $row['id'] ?> -->
                  <h3 style="font-size:var(--f_16); font-weight:var(--f_b)"><a href="view.php?id=<?php echo $row['id']?>" title="<?php echo $row['subject']?>"><?php echo $row['subject'] ?></a></h3>
                  <p style="font-size:var(--f_14)"><?php echo $row['name'] ?></p>
                  <small style="font-size:var(--f_12); float:right; padding-top: 8px"><?php echo date("Y-m-d", strtotime($row['datetime'])) ?>
                  <!-- <td><?php //echo substr($row['datetime'],0,10) ?></td> --></small>
                </td>
              </tr>
            <?php endfor; 
              $cnt++;
            ?>
          </tbody>     
        </table>
      </section>
      
      <p class="text-center" style="padding: 20px 0 50px 0">
        <?php 
          //페이지네이션이 들어가는 곳
          //이전페이지
          if($page <= 1){ ?> 
            <a href="list.php?page=1" class="btn submit"><i class="bi bi-chevron-left"></i></a> 
            <?php } 
            else{ ?> 
            <a href="list.php?page=<?php echo ($page-1); ?>" class="btn submit"><i class="bi bi-chevron-left"></i></a>
            <?php };
            ?> 
        <?php //여기서부터 페이지 번호출력하기
          for($print_page=$s_pageNum;$print_page<=$e_pageNum;$print_page++){?>
            <a href="list.php?page=<?php echo $print_page; ?>" class="numbers">
              <?php echo $print_page ?>
            </a>
          <?php }; ?>  

          <!-- 다음 버튼 나오는 곳 -->
          <?php if($page>=$total_page){ ?>
            <a href="list.php?page=<?php echo $total_page; ?>" title="다음페이지로" class="btn submit"><i class="bi bi-chevron-right"></i></a>
          <?php }else{ ?>
            <a href="list.php?page=<?php echo ($page+1); ?>" class="btn submit"><i class="bi bi-chevron-right"></i></a>
        <?php };    
        ?>
      </p>

      
    </main>

    <?php include('./php/footer.php'); ?>
    <script>
      // let s_btn = document.getElementById('search_btn');

      // s_btn.addEventListener('click', function(){
      //   form_check();
      // });

      function form_check(){
        // alert('click');
        if(document.getElementById('search').value.length<1){
          alert('검색어를 입력하지 않았습니다. 확인하세요.');
          return false;
        }
        return true;
      }
    </script>
  </body>
</html>