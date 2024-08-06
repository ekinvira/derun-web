<?php 


    require_once '../../controller/config/db_config.php';

    if(isset($_POST['submit'])){

        $doctor_name        = $_POST['doctor_name'];
        $doctor_number      = $_POST['doctor_number'];
        $doctor_join_date   = $_POST['doctor_join_date'];
        $department_id      = $_POST['department_id'];
        $doctor_salary      = $_POST['doctor_salary'];

        if(!empty($doctor_name && $doctor_number && $doctor_join_date && $department_id)){

            $add_doctor = "INSERT INTO `doctors`(`doctor_name`, `service_id`, `doctor_contact_no`, `doctor_salary`, `join_date`) VALUES ('{$doctor_name}','{$department_id}','{$doctor_number}','{$doctor_salary}','{$doctor_join_date}')";

            $runQry = mysqli_query($db_con,$add_doctor);

            if($runQry == true){
                $msg = "Doctor Add Successfully";
                header('location: ../our_doctors.php?msg='.$msg);
            }else{
                $msg = "Doctor Add Faild ! Please Try Again...";
                header('location: ../our_doctors.php?msg='.$msg);
            }
        }else{
            echo "All Field are requered...!";
            header('location: ../our_doctors.php?msg='.$msg);
        }

    }