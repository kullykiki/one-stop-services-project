</div>
  <!-- /.content-wrapper -->

  <footer class="main-footer">
    <div class="float-right d-none d-sm-block">
      <b>Version 2.10</b>
    </div>
    <strong>Copyright &copy; 2024 Report System ระบบจัดการสิทธ์สำนักงานการตรวจเงินแผ่นดิน</a>.</strong> All rights
    reserved.
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->



<script src="../assets/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="../assets/bootstrap.bundle.min.js"></script>

<!-- Select2 -->
<script src="../assets/select2.full.min.js"></script>
<!-- DataTables -->
<script src="../assets/jquery.dataTables.min.js"></script>
<script src="../assets/dataTables.bootstrap4.min.js"></script>
<script src="../assets/dataTables.responsive.min.js"></script>
<script src="../assets/responsive.bootstrap4.min.js"></script>
<script src="../assets/dataTables.buttons.min.js"></script>
<script src="../assets/buttons.bootstrap4.min.js"></script>

<script src="../assets/jszip.min.js"></script>
<script src="../assets/pdfmake.min.js"></script>
<script src="../assets/vfs_fonts.js"></script>



<script src="../assets/buttons.html5.min.js"></script>
<script src="../assets/buttons.print.min.js"></script>
<script src="../assets/buttons.colVis.min.js"></script>

<script src="../assets/tagsinput.js?v=1"></script>

<script src="../assets/sweetalert2@9.js"></script>

<script src="../assets/adminlte.min.js"></script>

<!-- AdminLTE App -->
<script src="../assets/demo.js"></script>
<!-- AdminLTE for demo purposes -->
<!-- <script src="assets/dist/js/demo.js"></script> -->

<script>
  $(document).ready(function () {
    //$('.sidebar-menu').tree();
    //$('.select2').select2();
    //Initialize Select2 Elements
    $('.select2').select2({
      theme: 'bootstrap4'
    });

    // เมื่อกดปุ่มส่งฟอร์ม ให้ทำการตรวจสอบความสมบูรณ์ของ select2
    $('form').on('submit', function () {
      $('.select2[required]').each(function () {
        const select2Element = $(this);

        if (select2Element.val() === '') {
          select2Element.addClass('is-invalid');
          select2Element.next('.invalid-feedback').show();
        } else {
          select2Element.removeClass('is-invalid');
          select2Element.next('.invalid-feedback').hide();
        }
      });
    });
  });
</script>






<!-- <script>
$(function() {

    // cb(start, end);
    // $('#createContactModal').modal('show')
    $('#example1').DataTable({
        "order": [
            [0, "asc"]
        ],

        "lengthMenu": [
            [10 ,25, 50, -1],
            [10 ,25, 50, "All"]
        ],

    });

    

});
</script> -->


<script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "excel", "print", "colvis"],
      "order": [
            [0, "asc"]
        ],

        "lengthMenu": [
            [10 ,25, 50, -1],
            [10 ,25, 50, "All"]
        ],
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>


<?php if(isset($_GET['save_ok'])){ ?>
<script>
  Swal.fire({
  title: 'สำเร็จ',
  text: 'บันทึกคำสั่งซื้อสำเร็จ',
  icon: 'success',
  confirmButtonText: 'ตกลง'
})
</script>
<?php } ?>

<?php if(isset($_GET['status_add'])){ ?>
<script>
  Swal.fire({
  title: 'สำเร็จ',
  text: 'เพิ่มข้อมูลสำเร็จ',
  icon: 'success',
  confirmButtonText: 'ตกลง'
})
</script>
<?php } ?>

<?php if(isset($_GET['status_del'])){ ?>
<script>
  Swal.fire({
  title: 'สำเร็จ',
  text: 'ลบข้อมูลสำเร็จ',
  icon: 'success',
  confirmButtonText: 'ตกลง'
})
</script>
<?php } ?>


<?php if(isset($_GET['status_edit'])){ ?>
<script>
  Swal.fire({
  title: 'สำเร็จ',
  text: 'แก้ไขเพิ่มข้อมูลสำเร็จ',
  icon: 'success',
  confirmButtonText: 'ตกลง'
})
</script>
<?php } ?>




<?php if(isset($_GET['structure_add'])){ ?>
<script>
  Swal.fire({
  title: 'สำเร็จ',
  text: 'เพิ่มข้อมูลสำเร็จ',
  icon: 'success',
  confirmButtonText: 'ตกลง'
})
</script>
<?php } ?>

<?php if(isset($_GET['structure_del'])){ ?>
<script>
  Swal.fire({
  title: 'สำเร็จ',
  text: 'ลบข้อมูลสำเร็จ',
  icon: 'success',
  confirmButtonText: 'ตกลง'
})
</script>
<?php } ?>


<?php if(isset($_GET['structure_edit'])){ ?>
<script>
  Swal.fire({
  title: 'สำเร็จ',
  text: 'แก้ไขเพิ่มข้อมูลสำเร็จ',
  icon: 'success',
  confirmButtonText: 'ตกลง'
})
</script>
<?php } ?>



<?php if(isset($_GET['personnel_add'])){ ?>
<script>
  Swal.fire({
  title: 'สำเร็จ',
  text: 'เพิ่มข้อมูลสำเร็จ',
  icon: 'success',
  confirmButtonText: 'ตกลง'
})
</script>
<?php } ?>

<?php if(isset($_GET['personnel_del'])){ ?>
<script>
  Swal.fire({
  title: 'สำเร็จ',
  text: 'ลบข้อมูลสำเร็จ',
  icon: 'success',
  confirmButtonText: 'ตกลง'
})
</script>
<?php } ?>


<?php if(isset($_GET['personnel_edit'])){ ?>
<script>
  Swal.fire({
  title: 'สำเร็จ',
  text: 'แก้ไขเพิ่มข้อมูลสำเร็จ',
  icon: 'success',
  confirmButtonText: 'ตกลง'
})
</script>
<?php } ?>


<?php if(isset($_GET['type_add'])){ ?>
<script>
  Swal.fire({
  title: 'สำเร็จ',
  text: 'เพิ่มข้อมูลสำเร็จ',
  icon: 'success',
  confirmButtonText: 'ตกลง'
})
</script>
<?php } ?>

<?php if(isset($_GET['type_del'])){ ?>
<script>
  Swal.fire({
  title: 'สำเร็จ',
  text: 'ลบข้อมูลสำเร็จ',
  icon: 'success',
  confirmButtonText: 'ตกลง'
})
</script>
<?php } ?>


<?php if(isset($_GET['type_edit'])){ ?>
<script>
  Swal.fire({
  title: 'สำเร็จ',
  text: 'แก้ไขเพิ่มข้อมูลสำเร็จ',
  icon: 'success',
  confirmButtonText: 'ตกลง'
})
</script>
<?php } ?>



<?php if(isset($_GET['mem_add'])){ ?>
<script>
  Swal.fire({
  title: 'สำเร็จ',
  text: 'เพิ่มข้อมูลสำเร็จ',
  icon: 'success',
  confirmButtonText: 'ตกลง'
})
</script>
<?php } ?>

<?php if(isset($_GET['mem_del'])){ ?>
<script>
  Swal.fire({
  title: 'สำเร็จ',
  text: 'ลบข้อมูลสำเร็จ',
  icon: 'success',
  confirmButtonText: 'ตกลง'
})
</script>
<?php } ?>


<?php if(isset($_GET['mem_edit'])){ ?>
<script>
  Swal.fire({
  title: 'สำเร็จ',
  text: 'แก้ไขข้อมูลสำเร็จ',
  icon: 'success',
  confirmButtonText: 'ตกลง'
})
</script>
<?php } ?>



<?php if(isset($_GET['admin_dup'])){ ?>
<script>
  Swal.fire({
  title: 'ไม่สำเร็จ',
  text: 'Username ซ้ำ',
  icon: 'error',
  confirmButtonText: 'ตกลง'
})
</script>
<?php } ?>

admin_add
<?php if(isset($_GET['admin_add'])){ ?>
<script>
  Swal.fire({
  title: 'สำเร็จ',
  text: 'เพิ่มข้อมูลสำเร็จ',
  icon: 'success',
  confirmButtonText: 'ตกลง'
})
</script>
<?php } ?>

