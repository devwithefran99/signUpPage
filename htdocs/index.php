<?php
session_start();
include "./include/header.php";
?>
<div class="col-lg-4 mx-auto mt-4">
  <div class="card mainCard">
    <div class="card-header m-auto">Please Enter Your Details</div>
      <div class="card-body">
        <form action="./controller/infoController.php" Method = "POST" >
         <div class="form-group">
            <input name="title" value = "<?= $_SESSION['old_data']['title'] ?? null ?>" type="text" placeholder="Enter your Text here" class="form-control">
             <span class="text-danger"><?php
               echo $_SESSION ['errors']['title_error'] ?? ''
                ?>
            </span>
          </div>
          <div class="form-group my-5">
             <textarea name="details" class="form-control" placeholder="Enter Details"><?= $_SESSION['old_data'] ['details'] ?? '' ?></textarea>
             <span class="text-danger">
              <?= $_SESSION['details_errors']['details_error'] ?? '' ?>
            </span>
         </div>
         <div class="form-group">
             <label for="">Deadline</label>
             <input value="<?= $_SESSION['old_data']['date'] ?? '' ?>" name="date" type="date" class="form-control">
             <span class="text-danger">
               <?= $_SESSION['form_errors']['date_error'] ?? null ?>
             </span>
          </div>
        <button class="btn btn-outline-primary w-100 mt-5">Submit</button>
        <button type="button" class="btn btn-outline-danger  w-100 mt-2">Cancel</button>
        </form>
      </div>
  </div>
</div>
</div>
<?php
include "./include/footer.php";
session_unset();

?>