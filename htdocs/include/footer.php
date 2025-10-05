<!-- footer starts here -->
    <footer>
      <section id="footerPart">
        <div class="container">
          <div class="row">
            <div class="footer">
              <h5>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Enim magni culpa eos! Animi exercitationem a quis quam dignissimos iste. Quo odit, perferendis debitis obcaecati numquam veritatis voluptatum quam dolores repudiandae!</h5>
            </div>
          </div>
        </div>
      </section>
    </footer>
    <!-- footer ends here -->
     <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

     <script>
      const Toast = Swal.mixin({
  toast: true,
  height: 200,
  showConfirmButton: false,
  timerProgressBar: true,
  timer: 3000,
  customClass: {
    popup: 'custom-toast',
  },
  didOpen: (toast) => {
    toast.onmouseenter = Swal.stopTimer;
    toast.onmouseleave = Swal.resumeTimer;
  }
});
 </script>

<?php 
if(isset($_SESSION['res'])){ 
  ?>
<script>
Toast.fire({
  icon: `<?= $_SESSION['res']['type'] ?? 'Success' ?>`,
  title: `<?= $_SESSION['res']['msg'] ?? 'Sign up successfully!' ?>`
});
     </script>
     <?php

}

session_unset();
?>
 

</body>
</html>