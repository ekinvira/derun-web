<?php

require_once '../controller/config/db_config.php';


?>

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

                        <!-- Plugins css -->
        <link href="assets/libs/bootstrap-tagsinput/bootstrap-tagsinput.css" rel="stylesheet" />
        <link href="assets/libs/select2/select2.min.css" rel="stylesheet" type="text/css" />
        <link href="assets/libs/multiselect/multi-select.css" rel="stylesheet" type="text/css" />
        <link href="assets/libs/flatpickr/flatpickr.min.css" rel="stylesheet" type="text/css" />
        <link href="assets/libs/bootstrap-colorpicker/bootstrap-colorpicker.min.css" rel="stylesheet" type="text/css" />
        <link href="assets/libs/bootstrap-touchspin/jquery.bootstrap-touchspin.css" rel="stylesheet" type="text/css" />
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
                                                    <h5 class="modal-title" id="modal-title">New Appointment</h5>
                                                </div>
                                                <div class="modal-body p-4">
                                                    <form class="needs-validation" method="post" action="controller/newAppointmentController.php">
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <div class="form-group">
                                                                    <label class="control-label">Customer Name</label>
                                                                    <input class="form-control" style="width: 100%;" placeholder="Please Enter Your Customer Name" type="text" name="CustomerName" >
                                                                </div>
                                                            </div>

                                                            <div class="col-12">
                                                                <br>
                                                                <div class="form-group">
                                                                    <label class="control-label">Customer Mobile No</label>
                                                                    <div class="input-group mb-2" style="width: 100%;">
                                                                        <div class="input-group-prepend">
                                                                        <div class="input-group-text">+880</div>
                                                                        </div>
                                                                        <input type="text" class="form-control" name="mobileNo"  placeholder="Enter your Your Phone Number">
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-12">
                                                                <div class="form-group">
                                                                    <label class="control-label">Customer Email</label>
                                                                    <input class="form-control" style="width: 100%;" placeholder="Please Enter Your Customer Email" type="text" name="customerEmail">
                                                                </div>
                                                            </div>

                                                            <div class="col-12">
                                                                <br>
                                                                <div class="form-group">
                                                                    <label class="control-label">Select Department</label>
                                                                    <select style="width: 100%;" class="form-control custom-select" name="department_id">
                                                                        <option disabled selected="">Chose Department</option>
                                                                        <?php 
                                                                        
                                                                        $get_department_info = "SELECT * FROM services WHERE service_status = 1";

                                                                        $runDepartment = mysqli_query($db_con,$get_department_info);
                                                                        
                                                                        foreach($runDepartment as $departmentInfo){

                                                                        
                                                                        
                                                                        ?>
                                                                        <option value="<?php echo $departmentInfo['service_id'] ?>"><?php echo $departmentInfo['service_title'] ?></option>
                                                                        <?php } ?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-12">
                                                                <br>
                                                                <div class="form-group">
                                                                    <label class="control-label">Select Doctor</label>
                                                                    <select style="width: 100%;" class="form-control custom-select" name="Doctor_id" >
                                                                        <option disabled selected="">Select Doctor</option>
                                                                        <?php 
                                                                        
                                                                        $get_doctor_info = "SELECT * FROM doctors WHERE doctor_status = 1";

                                                                        $runDoctor = mysqli_query($db_con,$get_doctor_info);

                                                                        foreach($runDoctor as $doctorInfo){

                                                                        ?>
                                                                        <option value="<?php echo $doctorInfo['doctor_id'] ?>"><?php echo $doctorInfo['doctor_name'] ?></option>

                                                                        <?php  } ?>
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <div class="col-12">
                                                                <br>
                                                                <div class="form-group">
                                                                    <label class="control-label">Appointment Date</label>
                                                                    <div class="input-group mb-2" style="width: 100%;">
                                                                        <input type="text" id="datetime-datepicker" class="form-control" name="appointmentTime" placeholder="Appointment Date and Time">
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
                                                            <button type="submit" name="newAppointment" class="btn btn-success" id="btn-save-event">
                                                                Add Appointment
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
                                            <i class='uil uil-file-alt mr-1'></i>New Appointment
                                        </button>
                                        
                                    </div>
                                    
                                </nav>
                                <h4 class="mb-1 mt-0">All Appointment</h4>
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="#">Deashbord</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">All Appointment</li>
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
                                        <h4 class="header-title mt-0 mb-1">All Appointment</h4>
                                        <table id="basic-datatable" class="table dt-responsive nowrap">
                                            <thead>
                                                <tr>
                                                    <th scope="col"># ID</th>
                                                    <th scope="col">Customer</th>
                                                    <th scope="col">Email</th>
                                                    <th scope="col">Phone Number</th>
                                                    <th scope="col">Appointment Date</th>
                                                    <th scope="col">Department/Service</th>
                                                    <th scope="col">Doctor</th>
                                                    <th scope="col">Status</th>
                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>
                                        
                                        
                                            <tbody>
                                                <?php 
                                                
                                                  $get_all_appointment_info = "SELECT * FROM `appointment` ORDER BY `appointment`.`appointment_id` DESC";
                                                  
                                                  $all_appointment = mysqli_query($db_con,$get_all_appointment_info);

                                                  foreach($all_appointment as $appointmentInfo){

                                                  
                                                $appointmentStatus = $appointmentInfo['appointment_status'];
                                                
                                                
                                                ?>
                                                <tr>
                                                    <td>#CCBD-0<?php echo $appointmentInfo['appointment_id'] ?></td>
                                                    <td><?php echo $appointmentInfo['customer_name'] ?></td>
                                                    <td><?php if(empty($appointmentInfo['customer_email'])){echo "N/A";}else{echo $appointmentInfo['customer_email'];} ?></td>
                                                    <td><?php echo $appointmentInfo['customer_phone'] ?></td>
                                                    <td><?php echo $appointmentInfo['customer_appointment_date']." / ". $appointmentInfo['appointment_time']?></td>
                                                    <td><?php echo $appointmentInfo['appointment_service_id'] ?></td>
                                                    <td><?php echo $appointmentInfo['doctor_id'] ?></td>
                                                    <td><span class="badge badge-soft-<?php if($appointmentStatus == 0){
                                                        echo "warning";
                                                    }elseif($appointmentStatus == 1){
                                                        echo "info";
                                                    }else{
                                                        echo "success";
                                                    }  ?> py-1"><?php if($appointmentStatus == 0){
                                                        echo "Pending";
                                                    }elseif($appointmentStatus == 1){
                                                        echo "Accept Appointment";
                                                    }else{
                                                        echo "Done";
                                                    }  ?></span></td>
                                                    <td><span class="badge badge-soft-primary"> <a href="#">Edit</a></span> <span class="badge badge-soft-danger"> <a class="badge-soft-danger" href="#">Delete</a></span></td>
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
                <!-- Plugins Js -->
        <script src="assets/libs/bootstrap-tagsinput/bootstrap-tagsinput.min.js"></script>
        <script src="assets/libs/select2/select2.min.js"></script>
        <script src="assets/libs/multiselect/jquery.multi-select.js"></script>
        <script src="assets/libs/flatpickr/flatpickr.min.js"></script>
        <script src="assets/libs/bootstrap-colorpicker/bootstrap-colorpicker.min.js"></script>
        <script src="assets/libs/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js"></script>
        <!-- Init js-->
        <script src="assets/js/pages/form-advanced.init.js"></script>
        <!-- App js -->
        <script src="assets/js/app.min.js"></script>
        <!-- App js -->
        <script src="assets/js/app.min.js"></script>
        
    </body>
</html>