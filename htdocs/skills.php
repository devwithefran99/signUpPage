<?php
include_once "./include/header.php";
include_once "./database/env.php";
$query = "SELECT * FROM `todos` ORDER BY  status ASC ";
$res = mysqli_query($conn, $query);
$todos = mysqli_fetch_all($res , 1);

?>
   <section id="owner">
    <div class="container py-5">
      <div class="row">
  <?php
       foreach($todos as $todo){  ?>
         <div class="col-lg-4 my-5">
          <div class="card <?= (strtotime($todo['date']) <= strtotime('today') && !$todo['status']) ? 'bg-danger text-white' : '' ?>">
            <div class="card-header"><?= $todo['title'] ?> <span class="btn btn-sm btn-<?=$todo['status'] == true ? 'success' : 'secondary' ?> float-end">
              <?= $todo['status'] == true ? 'completed' : 'pending' ?>
            </span>  </div>
            <div class="card-body"><?= $todo['details'] ?? 'Details Undifined' ?></div>
            <p class="mx-3">Deadline : <?= $todo['date'] ?></p>
            <div class="card-footer">action</div>
          </div>
        </div>

        <?php
       }
  ?>
   </div>
    </div>
   </section>

    <?php
include "./include/footer.php";

?>
</body>
</html>
