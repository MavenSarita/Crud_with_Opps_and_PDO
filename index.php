<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Crud App Using PHP-OOP, PDO-Mysql & Ajax </title>
    <!-- Latest compiled and minified CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link href="https://cdn.datatables.net/v/bs4/dt-2.3.3/datatables.min.css" rel="stylesheet" integrity="sha384-UR4hP4bd6JBrj9K0mE2QJMZEH5stRD1KmPoBRg/nF4efhabd+8+ltaNlGbV061Wh" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-md bg-dark navbar-dark">
  <!-- Brand -->
  <a class="navbar-brand" href="#"><i class="fab fa-wolf-pack-battalion">
  </i>  &nbsp;Sarita</a>

  <!-- Toggler/collapsibe Button -->
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsibleNavbar">
    <span class="navbar-toggler-icon"></span>
  </button>

  <!-- Navbar links -->
  <div class="collapse navbar-collapse" id="collapsibleNavbar">
    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        <a class="nav-link" href="#">Home</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#">Blog</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#">About</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#">Contact</a>
      </li>
    </ul>
  </div>
</nav>

<div class="container">
<div class="row">
  <div class="col-lg-12">
    <h4 class="text-center text-danger font-weight-normal my-3">
      CRUD Application Using Bootstrap 4, PHP-OOP, PDO-MYSQL, Ajax,DataTables & SweetAlert2</h4>
  </div>
</div>
<div class="row">
  <div class="col-lg-6">
    <h4 class="mt-2 text-primary">All Users in database!</h4>
  </div>
  <div class="col-lg-6">
  <button type="button" class="btn btn-primary m-1 float-right" data-toggle="modal" data-target="#addModel">
    <i class="fas fa-user fa-lg"></i>
  &nbsp; &nbsp;Add New User</button>

  <a href="action.php?export=excel" class="btn btn-success m-1 float-right"><i class="fas fa-table fa-lg"></i>
  &nbsp; &nbsp;Export to Excel</a>
  </div>
</div>
<hr class="my-1">
<div class="row">
  <div class="col-lg-12">
    <div class="table-responsive" id="showUser">
    <h3 class="text-center text-success" style="margin-top:150px;">Loading.....</h3>
    </div>
  </div>
</div>
</div>

<!-- Add New User Model -->
  <div class="modal fade" id="addModel">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
      
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Add New User</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        
        <!-- Modal body -->
        <div class="modal-body px-4">
          <form action="" method="post" id="form-data">
            <div class="form-group">
              <input type="text" name="fname" class="form-control" placeholder="First Name" required>
            </div>
            <div class="form-group">
              <input type="text" name="lname" class="form-control" placeholder="Last Name" required>
            </div>
            <div class="form-group">
              <input type="email" name="email" class="form-control" placeholder="Email ID" required>
            </div>
            <div class="form-group">
              <input type="tel" name="phone" class="form-control" placeholder="Phone Number" required>
            </div>
            <div class="form-group">
              <input type="submit" name="insert" id="insert" value="Add User" class="btn btn-danger btn-block">
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Edit User Model -->
  <div class="modal fade" id="editModel" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
      
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Edit User</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        
        <!-- Modal body -->
        <div class="modal-body px-4">
          <form action="" method="post" id="edit-form-data">
            <input type="hidden" name="id" id="id">
            <div class="form-group">
              <input type="text" name="fname" class="form-control" id="fname" required>
            </div>
            <div class="form-group">
              <input type="text" name="lname" class="form-control" id="lname" required>
            </div>
            <div class="form-group">
              <input type="email" name="email" class="form-control" id="email" required>
            </div>
            <div class="form-group">
              <input type="tel" name="phone" class="form-control" id="phone" required>
            </div>
            <div class="form-group">
              <input type="submit" name="update" id="update" value="Update User" class="btn btn-primary btn-block">
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

    <!-- jQuery library -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <!-- Popper JS -->
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>

    <!-- Latest compiled JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/v/bs4/dt-2.3.3/datatables.min.js" integrity="sha384-RnAM52ro9Fj/IFAsXehzPUqM3UZczdObsFcdsEssJqdeatDfulAJoQTXRiBzpIT+" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    

    <script type="text/javascript">
      $(document).ready(function() {

        showAllUsers();

        function showAllUsers(){
          $.ajax({
            url: "action.php",
            type: "POST",
            data: {action:"view"},
            success:function(response){
              //  console.log(Response);
              $("#showUser").html(response);
              $("table").DataTable();
              order:[0, desc];
            }
          });
        }

        // insert ajax request
        $("#insert").click(function(e){
          if($("#form-data")[0].checkVisibility()){
            e.preventDefault();
            $.ajax({
              url: "action.php",
              type: "POST",
              data: $("#form-data").serialize()+"&action=insert",
              success:function(response){
                swal.fire({ 
                  title: 'User added successfully!',
                  type: 'success',
                })
                $("#addModel").modal('hide');
                $("#form-data")[0].reset();
                showAllUsers();
              }
            });
          }
        });

        // Edit User
        $("body").on("click",".editBtn", function(e){
          e.preventDefault();
          edit_id = $(this).attr('id');
          $.ajax({
            url:"action.php",
            type:"POST",
            data:{edit_id:edit_id},
            success:function(response){
              data = JSON.parse(response);
              $("#id").val(data.id);
              $("#fname").val(data.first_name);
              $("#lname").val(data.last_name);
              $("#email").val(data.email);
              $("#phone").val(data.phone);
            }
          })
        });


        // Update ajax request
        $("#update").click(function(e){
          if($("#edit-form-data")[0].checkVisibility()){
            e.preventDefault();
            $.ajax({
              url: "action.php",
              type: "POST",
              data: $("#edit-form-data").serialize()+"&action=update",
              success:function(response){
                swal.fire({ 
                  title: 'User updated successfully!',
                  type: 'success',
                })
                $("#editModel").modal('hide');
                $("#edit-form-data")[0].reset();
                showAllUsers();
              }
            });
          }
        });

        // Delete ajax requist
        $("body").on("click", ".delBtn", function(e){
          e.preventDefault();
          var tr = $(this).closest('tr');
          del_id = $(this).attr('id');
          Swal.fire({
          title: "Are you sure?",
          text: "You won't be able to revert this!",
          type: "warning",
          showCancelButton: true,
          confirmButtonColor: "#3085d6",
          cancelButtonColor: "#d33",
          confirmButtonText: "Yes, delete it!"
        }).then((result) => {
          if (result.isConfirmed) {
            $.ajax({
              url:"action.php",
              type:"POST",
              data:{del_id:del_id},
              success:function(response){
                tr.css('background-color','#ff6666');
                swal.fire(
                  'deleted!',
                  'User deleted successfully!',
                  'success'
                )
                showAllUsers();
              }
            });
          }
        });
      });

      // Show User Details
      $("body").on("click",".infoBtn", function(e){
        e.preventDefault();
        info_id = $(this).attr('id');
        $.ajax({
          url:"action.php",
          type:"POST",
          data:{info_id:info_id},
          success:function(response){
            // console.log(response);
            data=JSON.parse(response);
            swal.fire({
              title:'<strong>User info : ID('+data.id+')</strong>',
              type:'info',
              html:'<b>First Name : </b>'+data.first_name+
                    '<br><b>Last Name : </b>'+data.last_name+
                    '<br><b>email : </b>'+data.email+
                    '<br><b>phone : </b>'+data.phone,
              showCancelButton: true,
            });
          }
        });
      });
      });
    </script>
</body>
</html>