<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Shreyu - Admin & Dashboard Template</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
        <meta content="Coderthemes" name="author" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        
        <!-- App favicon -->
        <link rel="shortcut icon" href="assets/images/favicon.ico">

        <!-- plugin css -->
        <link href="assets/libs/datatables/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
        <link href="assets/libs/datatables/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />
        <link href="assets/libs/datatables/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css" />
        <link href="assets/libs/datatables/select.bootstrap4.min.css" rel="stylesheet" type="text/css" /> 

        <!-- App css -->
        <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/app.min.css" rel="stylesheet" type="text/css" />

    </head>

    <body>

        <!-- Begin page -->
        <div id="wrapper">

            <!-- Topbar Start -->
            <?php include_once "include/topbar.php" ?>
            <!-- end Topbar -->

            <!-- ========== Left Sidebar Start ========== -->
            <?php include_once "include/sidebar.php" ?>
            <!-- Left Sidebar End -->

            <!-- ============================================================== -->
            <!-- Start Page Content here -->
            <!-- ============================================================== -->

            <div class="content-page">
                <div class="content">
                    
                    <!-- Start Content-->
                    <div class="container-fluid">
                        <div class="row page-title">
                            <div class="col-md-12">
                                <nav aria-label="breadcrumb" class="float-right mt-1">
                                    <div class="btn-group">
                                        <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                <div class="modal-header py-3 px-4 border-bottom-0 d-block">
                                                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                                                    ×
                                                    </button>
                                                    <h5 class="modal-title" id="modal-title">Add Doctor</h5>
                                                </div>
                                                <div class="modal-body p-4">
                                                    <form class="needs-validation" method="post" action="controller/addDoctorController.php" name="event-form" id="form-event" novalidate="">
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <div class="form-group">
                                                                    <label class="control-label">Doctor Name</label>
                                                                    <input class="form-control" style="width: 100%;" placeholder="Please Enter Your Doctor Name" type="text" name="doctor_name" id="event-title" required="">
                                                                </div>
                                                            </div>

                                                            
                                                            <div class="col-12">
                                                                <div class="form-group">
                                                                    <label class="control-label">Contact Number</label>
                                                                    <input class="form-control" style="width: 100%;" placeholder="Please Enter Contact Number" type="text" name="doctor_number" id="event-title" required="">
                                                                </div>
                                                            </div>

                                                            <div class="col-12">
                                                                <div class="form-group">
                                                                    <label class="control-label">Join Date</label>
                                                                <input class="form-control" id="example-date" type="date" name="doctor_join_date">
                                                                </div>
                                                            </div>

                                                            <div class="col-12">
                                                                <div class="form-group">
                                                                <label class="control-label">Select Department</label>
                                                                
                                                                <?php 
                                                                
                                                                require_once '../controller/config/db_config.php';

                                                                $get_department_info = "SELECT * FROM `services` WHERE `service_status` = 1 ";

                                                                $get_department = mysqli_query($db_con, $get_department_info);

                                                                
                                                                
                                                                ?>


                                                                <select style="width: 100%;" class="form-control custom-select" name="department_id" id="event-category" required="">
                                                                    <option disabled selected="">Select Department</option>

                                                                    <?php 
                                                                    
                                                                    foreach($get_department as $departmentInfo){ 
                                                                    
                                                                    ?>

                                                                    <option value="<?php echo $departmentInfo['service_id'] ?>"><?php echo $departmentInfo['service_title'] ?></option>

                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                            <div class="col-12">
                                                                <div class="form-group">
                                                                    <label class="control-label">Doctor Salary</label>
                                                                    <input class="form-control" style="width: 100%;" placeholder="Please Enter Salary" type="number" name="doctor_salary" id="event-title" required="">
                                                                </div>
                                                            </div>
                                                            </div>
                                                            
                                                            <div class="col-12">
                                                                <div class="form-group">
                                                                    <label class="control-label">Doctor Image</label>
                                                                    <div class="input-group mb-2" style="width: 100%;">
                                                                        <input type="file" accept="image/*" class="form-control" id="inlineFormInputGroup" name="doctor_img">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row mt-2">
                                                            <div class="col-6">
                                                            </div>
                                                            <div class="col-6 text-right">
                                                            <button type="button" class="btn btn-light mr-1" data-dismiss="modal">
                                                                Close
                                                            </button>
                                                            <button type="submit" name="submit" class="btn btn-success" id="btn-save-event">
                                                                Add Doctor
                                                            </button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                                </div>
                                                <!-- end modal-content-->
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="modal" data-target="#exampleModal">
                                            <i class='uil uil-user mr-1'></i>Add Doctor
                                        </button>
                                        
                                    </div>
                                </nav>
                                <h4 class="mb-1 mt-0">Our Doctors</h4>
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="#">Deashbord</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Doctors</li>
                                </ol>
                            </div>
                        </div>
                        <?php
                        
                        if(!empty(isset($_GET['msg']))){

                            $msg = $_GET['msg'];

                            echo '  <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        <strong>'.$msg.'</strong>
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>';
                        }
                        
                        
                        
                        ?>

                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="header-title mt-0 mb-1">Our Doctors</h4>
                                       

                                        <table id="basic-datatable" class="table dt-responsive nowrap">
                                            <thead>
                                                <tr>
                                                    <th>Id</th>
                                                    <th>Doctor Name</th>
                                                    <th>Department</th>
                                                    <th>Contuct No</th>
                                                    <th>Salary</th>
                                                    <th>Join Date</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                        
                                        
                                            <tbody>

                                                <?php
                                                
                                                $get_doctor_info = "SELECT * FROM doctors";

                                                $runDoctorQry = mysqli_query($db_con,$get_doctor_info);

                                                foreach($runDoctorQry as $key => $single_doctor){

                                                    $doctorName             = $single_doctor['doctor_name'];
                                                    $doctor_contact_no      = $single_doctor['doctor_contact_no'];
                                                    $doctor_salary          = $single_doctor['doctor_salary'];
                                                    $join_date              = $single_doctor['join_date'];
                                                    $doctor_img             = $single_doctor['doctor_img'];
                                                    $doctor_status          = $single_doctor['doctor_status'];
                                                ?>


                                                <tr>
                                                    <td><?php echo ++$key ?></td>
                                                    <td> <img style="width: 50px;" src="../assets/uploaded/doctor/<?php echo $doctor_img  ?>" alt="" srcset=""><?php echo $doctorName ?></td>
                                                    <td><?php echo ++$key ?></td>
                                                    <td><?php echo $doctor_contact_no ?></td>
                                                    <td><?php echo $doctor_salary  ?></td>
                                                    <td><?php echo $join_date ?></td>
                                                    <td><?php if($doctor_status == 1){
                                                        echo "Active";
                                                    }else{
                                                        echo "<p style='color: red;'>Deactive</p>";
                                                    } ?></td>
                                                    <td><span class="badge badge-soft-primary"> <a href="edit_doctor.php">Edit</a></span> <span class="badge badge-soft-danger"> <a class="badge-soft-danger" href="#">Delete</a></span></td>
                                                </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>

                                    </div> <!-- end card body-->
                                </div> <!-- end card -->
                            </div><!-- end col-->
                        </div>
                        <!-- end row-->

                    </div> <!-- container-fluid -->

                </div> <!-- content -->

                

                <!-- Footer Start -->
                <?php include_once 'include/footer.php' ?>
                <!-- end Footer -->

            </div>

            <!-- ============================================================== -->
            <!-- End Page content -->
            <!-- ============================================================== -->


        </div>
        <!-- END wrapper -->

        <!-- Right Sidebar -->
        <div class="right-bar">
            <div class="rightbar-title">
                <a href="javascript:void(0);" class="right-bar-toggle float-right">
                    <i data-feather="x-circle"></i>
                </a>
                <h5 class="m-0">Customization</h5>
            </div>
    
            <div class="slimscroll-menu">
    
                <h5 class="font-size-16 pl-3 mt-4">Choose Variation</h5>
                <div class="p-3">
                    <h6>Default</h6>
                    <a href="index.html"><img src="assets/images/layouts/vertical.jpg" alt="vertical" class="img-thumbnail demo-img" /></a>
                </div>
                <div class="px-3 py-1">
                    <h6>Top Nav</h6>
                    <a href="layouts-horizontal.html"><img src="assets/images/layouts/horizontal.jpg" alt="horizontal" class="img-thumbnail demo-img" /></a>
                </div>
                <div class="px-3 py-1">
                    <h6>Dark Side Nav</h6>
                    <a href="layouts-dark-sidebar.html"><img src="assets/images/layouts/vertical-dark-sidebar.jpg" alt="dark sidenav" class="img-thumbnail demo-img" /></a>
                </div>
                <div class="px-3 py-1">
                    <h6>Condensed Side Nav</h6>
                    <a href="layouts-dark-sidebar.html"><img src="assets/images/layouts/vertical-condensed.jpg" alt="condensed" class="img-thumbnail demo-img" /></a>
                </div>
                <div class="px-3 py-1">
                    <h6>Fixed Width (Boxed)</h6>
                    <a href="layouts-boxed.html"><img src="assets/images/layouts/boxed.jpg" alt="boxed"
                            class="img-thumbnail demo-img" /></a>
                </div>
            </div> <!-- end slimscroll-menu-->
        </div>
        <!-- /Right-bar -->

        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>

        <!-- Vendor js -->
        <script src="assets/js/vendor.min.js"></script>

        <!-- datatable js -->
        <script src="assets/libs/datatables/jquery.dataTables.min.js"></script>
        <script src="assets/libs/datatables/dataTables.bootstrap4.min.js"></script>
        <script src="assets/libs/datatables/dataTables.responsive.min.js"></script>
        <script src="assets/libs/datatables/responsive.bootstrap4.min.js"></script>
        
        <script src="assets/libs/datatables/dataTables.buttons.min.js"></script>
        <script src="assets/libs/datatables/buttons.bootstrap4.min.js"></script>
        <script src="assets/libs/datatables/buttons.html5.min.js"></script>
        <script src="assets/libs/datatables/buttons.flash.min.js"></script>
        <script src="assets/libs/datatables/buttons.print.min.js"></script>

        <script src="assets/libs/datatables/dataTables.keyTable.min.js"></script>
        <script src="assets/libs/datatables/dataTables.select.min.js"></script>

        <!-- Datatables init -->
        <script src="assets/js/pages/datatables.init.js"></script>

        <!-- App js -->
        <script src="assets/js/app.min.js"></script>
        
    </body>
</html>