<?php

if(!isset($_SESSION)){session_start();}
error_reporting(E_ALL);

require '../config/config.php';
require 'functions/authentication.php';

$db = new dbClass();
$auth = new AdminManager();
$auth->checkSession();
?>

<!DOCTYPE html>
<html lang="en" dir="ltr" data-startbar="light" data-bs-theme="light">

    <head>      
        <meta charset="utf-8" />
        <title><?php echo $websiteTitle ?$websiteTitle: 'Admin'; ?> | Home</title>
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">        
        <meta content="" name="author" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />

        <!-- App favicon -->
        <link rel="shortcut icon" href="images/favicon.png">    
         <!-- App css -->
         <link href="css/bootstrap.min.css" rel="stylesheet" type="text/css" />
         <link href="css/icons.min.css" rel="stylesheet" type="text/css" />
         <link href="libs/toastr/css/toastr.min.css" rel="stylesheet" type="text/css" />
         <link href="css/app.min.css" rel="stylesheet" type="text/css" />
         <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/icofont/1.0.1/css/icofont.min.css">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/iconoir-icons/iconoir@main/css/iconoir.css">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/line-awesome/1.3.0/line-awesome/css/line-awesome.min.css">
         <style>
.modern-center {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  min-height: 50vh;
  position: relative;
  overflow: hidden;
  background: radial-gradient(circle at center, #f8f9fa, #e9ecef);
  border-radius: 16px;
  margin-top : -500px;
}

.modern-heading {
    margin-top:50px;
  font-size: 2.8rem;
  font-weight: 800;
  background: linear-gradient(90deg, #1c9753, #174e1e, #0d2e12);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  animation: shine 3s linear infinite, float 3s ease-in-out infinite;
  letter-spacing: 1px;
}

.modern-subtext {
  color: #6c757d;
  font-size: 1.1rem;
  margin-top: 10px;
  opacity: 0;
  animation: fadeInUp 1s ease-in-out 1.5s forwards;
}

/* gradient animation */
@keyframes shine {
  0% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}

/* float animation */
@keyframes float {
  0%, 100% { transform: translateY(0px); }
  50% { transform: translateY(-10px); }
}

/* fade-in */
@keyframes fadeInUp {
  0% { opacity: 0; transform: translateY(15px); }
  100% { opacity: 1; transform: translateY(0); }
}

         </style>
    </head>


<body>

    <?php include 'include/header.php'; ?>

    <?php include 'include/sidebar.php'; ?>

    <div class="page-wrapper">

        <!-- Page Content-->
        <div class="page-content">
            <div class="container-xxl">
                <!-- <div class="row justify-content-center">
                    <div class="col-md-6 col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="row d-flex justify-content-center border-dashed-bottom pb-3">
                                    <div class="col-9">
                                        <p class="text-dark mb-0 fw-semibold fs-14">Orders</p>
                                        <?php
                                            $totalOrdersCount = $db->getRowCount("SELECT order_id FROM `orders_table`");
                                        ?>
                                        <h3 class="mt-2 mb-0 fw-bold"><?php echo $totalOrdersCount; ?></h3>
                                    </div>
                                    <div class="col-3 align-self-center">
                                        <div class="d-flex justify-content-center align-items-center thumb-xl bg-light rounded-circle mx-auto ho-or">
                                            <i class="fas fa-receipt h1 align-self-center mb-0 text-warning"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 align-self-center text-center mt-3 ho-or-btn">
                                    <a href="orders.php" class="btn btn-outline-warning btn-sm px-2">More Info</a> 
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="row d-flex justify-content-center border-dashed-bottom pb-3">
                                    <div class="col-9">
                                        <p class="text-dark mb-0 fw-semibold fs-14">User </p>
                                        <?php
                                            $totalUsersCount = $db->getRowCount("SELECT customer_id FROM `customers`");
                                        ?>
                                        <h3 class="mt-2 mb-0 fw-bold"><?php echo $totalUsersCount; ?></h3>
                                    </div>
                                    <div class="col-3 align-self-center">
                                        <div class="d-flex justify-content-center align-items-center thumb-xl bg-light rounded-circle mx-auto ho-ur">
                                            <i class="far fa-user h1 align-self-center mb-0 text-secondary"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 align-self-center text-center mt-3 ho-ur-btn">
                                    <a href="users.php" class="btn btn-outline-secondary btn-sm px-2">More Info</a>  
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="row d-flex justify-content-center border-dashed-bottom pb-3">
                                    <div class="col-9">
                                        <p class="text-dark mb-0 fw-semibold fs-14">Users Cart</p>
                                    </div>
                                    <div class="col-3 align-self-center">
                                        <div class="d-flex justify-content-center align-items-center thumb-xl bg-light rounded-circle mx-auto ho-vt">
                                            <i class="fas fa-user-friends h1 align-self-center mb-0 text-primary"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 align-self-center text-center mt-3 ho-vt-btn">
                                    <a href="user-cart.php" class="btn btn-outline-primary btn-sm px-2">More Info</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="row d-flex justify-content-center border-dashed-bottom pb-3">
                                    <div class="col-9">
                                        <p class="text-dark mb-0 fw-semibold fs-14">Product Variants</p>
                                    </div>
                                    <div class="col-3 align-self-center">
                                        <div class="d-flex justify-content-center align-items-center thumb-xl bg-light rounded-circle mx-auto ho-c">
                                            <i class="iconoir-grid-minus h1 align-self-center mb-0 text-success"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 align-self-center text-center mt-3 ho-c-btn">
                                    <a href="product-variants.php" class="btn btn-outline-success btn-sm px-2">More Info</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="row d-flex justify-content-center border-dashed-bottom pb-3">
                                    <div class="col-9">
                                        <p class="text-dark mb-0 fw-semibold fs-14">Coupons</p>
                                    </div>
                                    <div class="col-3 align-self-center">
                                        <div class="d-flex justify-content-center align-items-center thumb-xl bg-light rounded-circle mx-auto ho-sc">
                                            <i class="iconoir-view-grid h1 align-self-center mb-0 text-danger"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 align-self-center text-center mt-3 ho-sc-btn">
                                    <a href="coupons.php" class="btn btn-outline-danger btn-sm px-2">More Info</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="row d-flex justify-content-center border-dashed-bottom pb-3">
                                    <div class="col-9">
                                        <p class="text-dark mb-0 fw-semibold fs-14">Products</p>
                                    </div>
                                    <div class="col-3 align-self-center">
                                        <div class="d-flex justify-content-center align-items-center thumb-xl bg-light rounded-circle mx-auto ho-pt">
                                            <i class="fas fa-chart-pie h1 align-self-center mb-0 text-info"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 align-self-center text-center mt-3 ho-pt-btn">
                                    <a href="products.php" class="btn btn-outline-info btn-sm px-2">More Info</a>
                                </div>
                            </div>
                        </div>
                    </div>                    
                </div> -->
            </div><!-- container -->
       



<div class="modern-center text-center my-5">
  <h1 class="modern-heading">Welcome Admin </h1>
  <p class="modern-subtext">Your control panel is ready to manage everything.</p>
</div>




            <?php include 'include/footer.php'; ?>

        </div>
        <!-- end page content -->
    </div>
    <!-- end page-wrapper -->

    <!-- Javascript  -->
    <!-- vendor js -->
    

        <script src="libs/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="libs/simplebar/simplebar.min.js"></script>
        <script src="js/pages/form-validation.js"></script>
        <script src="libs/toastr/js/toastr.min.js"></script>
        <script src="js/toastr-init.js"></script>
        <script src="js/app.js"></script>

</body>
<!--end body-->

</html>