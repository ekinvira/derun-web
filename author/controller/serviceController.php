<?php 

    require_once '../../controller/config/db_config.php';

    if(isset($_POST['submit'])){

        $service_name       = $_POST['service_name']; 
        $service_short_bio  = $_POST['short_service_bio']; 
        $service_icon       = $_POST['service_icon']; 
        $service_status     = $_POST['service_status']; 
        

        
        if(!empty($service_name && $service_short_bio && $service_icon && $service_status)){
            // if not empty to insert this data....
            $add_service = "INSERT INTO `services`(`service_title`, `service_short_bio`, `service_icon`, `service_status`) VALUES ('{$service_name}','{$service_short_bio}','{$service_icon}','{$service_status}')";
            $runQry = mysqli_query($db_con,$add_service);


            if($runQry == true){
                $msg = "Data insert Successfully";
                header('location: ../our_services.php?msg='.$msg);
            }else{
                $msg = "Data insert Failed";
                header('location: ../our_services.php?msg='.$msg);
            }

        }else{
            $msg = "All Fild are Requered ! Try again....";
            header('location: ../our_services.php?msg='.$msg);
        }
    }


