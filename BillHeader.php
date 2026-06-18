 <?php
 require_once('../config.php');
 include('BillLink.php') ?>
 <style>
     .brand-icon {
         color: #e63946;
         /* Red Bag */
         font-size: 28px;
         margin-right: 5px;
     }

     .brand-text {
         color: #ff7b00;
         /* Orange Text */
         font-size: 28px;
         font-weight: 700;
         letter-spacing: 1px;
     }

     /* Hover Effect */
     .navbar-brand:hover .brand-text {
         color: #e63946;
         transition: 0.3s;
     }

     .navbar-brand:hover .brand-icon {
         transform: rotate(-10deg);
         transition: 0.3s;
     }

     .logo-title.text-orange {
    font-size: 32px; /* Precise sizing */
    letter-spacing: -1px; /* Tighter letters look more like a logo */
    line-height: 1;
    vertical-align: middle;
}

.brand-icon {
    font-size: 32px;
    vertical-align: middle;
}
 </style>
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">

<div class="wrapper">
     <div class="iq-sidebar  sidebar-default ">
         <div class="col-md-4 col-lg-3 text-center text-lg-start mb-3 mt-3">
            
            <div class="iq-sidebar-logo d-flex align-items-center justify-content-between">
    <a href="#" class="header-logo d-flex align-items-center text-decoration-none">
        <i class="fas fa-shopping-bag me-2 brand-icon" style="font-size: 2.5rem; color: red;"></i>
        
        <span class="logo-title light-logo text-orange display-6 fw-bold m-0">Electro</span>
    </a>
    <div class="iq-menu-bt-sidebar ml-0">
        <i class="las la-bars wrapper-menu"></i>
    </div>
</div>


         </div>

         <div class="data-scrollbar" data-scroll="1">
             <nav class="iq-sidebar-menu">
                 <ul id="iq-sidebar-toggle" class="iq-menu">
                     <li class="active">
                         <a href="BiilDeshbord.php" class="svg-icon">
                             <svg class="svg-icon" id="p-dash1" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                 <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                                 <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                                 <line x1="12" y1="22.08" x2="12" y2="12"></line>
                             </svg>
                             <span class="ml-4">Dashboards</span>
                         </a>
                     </li>

                      <li class=" ">
                         <a href="#task" class="collapsed" data-toggle="collapse" aria-expanded="false">
                             <svg class="svg-icon" id="p-dash2" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                 <circle cx="9" cy="21" r="1"></circle>
                                 <circle cx="20" cy="21" r="1"></circle>
                                 <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                             </svg>
                             <span class="ml-4">Orders</span>
                             <svg class="svg-icon iq-arrow-right arrow-active" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                 <polyline points="10 15 15 20 20 15"></polyline>
                                 <path d="M4 4h7a4 4 0 0 1 4 4v12"></path>
                             </svg>
                         </a>
                         <ul id="task" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                             <li class="">
                                 <a href="order_list.php">
                                     <i class="las la-minus"></i><span>Orders</span>
                                 </a>
                             </li>
                            
                         </ul>
                     </li>
                     <li class=" ">
                         <a href="#task" class="collapsed" data-toggle="collapse" aria-expanded="false">
                             <svg class="svg-icon" id="p-dash2" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                 <circle cx="9" cy="21" r="1"></circle>
                                 <circle cx="20" cy="21" r="1"></circle>
                                 <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                             </svg>
                             <span class="ml-4">My Task</span>
                             <svg class="svg-icon iq-arrow-right arrow-active" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                 <polyline points="10 15 15 20 20 15"></polyline>
                                 <path d="M4 4h7a4 4 0 0 1 4 4v12"></path>
                             </svg>
                         </a>
                         <ul id="task" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                             <li class="">
                                 <a href="view_task.php">
                                     <i class="las la-minus"></i><span>Assigned Task</span>
                                 </a>
                             </li>
                            
                         </ul>
                     </li>

                      <li class=" ">
                         <a href="#activity" class="collapsed" data-toggle="collapse" aria-expanded="false">
                             <svg class="svg-icon" id="p-dash2" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                 <circle cx="9" cy="21" r="1"></circle>
                                 <circle cx="20" cy="21" r="1"></circle>
                                 <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                             </svg>
                             <span class="ml-4">My Daily Activity</span>
                             <svg class="svg-icon iq-arrow-right arrow-active" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                 <polyline points="10 15 15 20 20 15"></polyline>
                                 <path d="M4 4h7a4 4 0 0 1 4 4v12"></path>
                             </svg>
                         </a>
                         <ul id="activity" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                             <li class="">
                                 <a href="staff_activity.php">
                                     <i class="las la-minus"></i><span>Add Activity</span>
                                 </a>
                             </li>
                            
                         </ul>
                     </li>
            
                     <li class=" ">
                         <a href="#return" class="collapsed" data-toggle="collapse" aria-expanded="false">
                             <svg class="svg-icon" id="p-dash6" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                 <polyline points="4 14 10 14 10 20"></polyline>
                                 <polyline points="20 10 14 10 14 4"></polyline>
                                 <line x1="14" y1="10" x2="21" y2="3"></line>
                                 <line x1="3" y1="21" x2="10" y2="14"></line>
                             </svg>
                             <span class="ml-4">Returns</span>
                             <svg class="svg-icon iq-arrow-right arrow-active" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                 <polyline points="10 15 15 20 20 15"></polyline>
                                 <path d="M4 4h7a4 4 0 0 1 4 4v12"></path>
                             </svg>
                         </a>
                         <ul id="return" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                             <li class="">
                                 <a href="return_list.php">
                                     <i class="las la-minus"></i><span>View all Returns</span>
                                 </a>
                             </li>
                         </ul>

                     </li>

                     <li class=" ">
                         <a href="#billing" class="collapsed" data-toggle="collapse" aria-expanded="false">

                             <svg class="svg-icon" width="20" height="20" xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                 <path d="M3 3h18v18H3z"></path>
                                 <path d="M8 12h8"></path>
                             </svg>

                             <span class="ml-4">Billing</span>

                             <svg class="svg-icon iq-arrow-right arrow-active" width="20" height="20"
                                 xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2">
                                 <polyline points="10 15 15 20 20 15"></polyline>
                                 <path d="M4 4h7a4 4 0 0 1 4 4v12"></path>
                             </svg>

                         </a>

                         <ul id="billing" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">

                             <li>
                                 <a href="View_bill.php">
                                     <i class="las la-minus"></i>
                                     <span>View Bills</span>
                                 </a>
                             </li>

                         </ul>
                     <li>

                       <li class=" ">
                         <a href="#purchase" class="collapsed" data-toggle="collapse" aria-expanded="false">
                             <svg class="svg-icon" id="p-dash3" width="20" height="20"
                                 xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                 <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                 <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                             </svg>
                             <span class="ml-4">Staff Productivity</span>
                             <svg class="svg-icon iq-arrow-right arrow-active" width="20" height="20"
                                 xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                 <polyline points="10 15 15 20 20 15"></polyline>
                                 <path d="M4 4h7a4 4 0 0 1 4 4v12"></path>
                             </svg>
                         </a>
                         <ul id="purchase" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                            
                             <li class="">
                                 <a href="staff_activity.php">
                                     <i class="las la-minus"></i><span>Staff Activity</span>
                                 </a>
                             </li>
                              <li class="">
                                 <a href="view_task.php">
                                     <i class="las la-minus"></i><span>Staff Task</span>
                                 </a>
                             </li>
                         </ul>
                     </li>

                     <li class=" ">
                         <a href="#leave" class="collapsed" data-toggle="collapse" aria-expanded="false">
                             <svg class="svg-icon" id="p-dash2" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                 <circle cx="9" cy="21" r="1"></circle>
                                 <circle cx="20" cy="21" r="1"></circle>
                                 <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                             </svg>
                             <span class="ml-4">Sttaf Leave</span>
                             <svg class="svg-icon iq-arrow-right arrow-active" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                 <polyline points="10 15 15 20 20 15"></polyline>
                                 <path d="M4 4h7a4 4 0 0 1 4 4v12"></path>
                             </svg>
                         </a>
                         <ul id="leave" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                             <li class="">
                                 <a href="staff_leave_request.php">
                                     <i class="las la-minus"></i><span>Sttaf Leave</span>
                                 </a>
                             </li>
                             <!-- <li class="">
                                 <a href="">
                                     <i class="las la-minus"></i><span>Add Product</span>
                                 </a>
                             </li> -->
                         </ul>
                     </li>

                       <li class=" ">
                         <a href="#activity" class="collapsed" data-toggle="collapse" aria-expanded="false">
                             <svg class="svg-icon" id="p-dash2" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                 <circle cx="9" cy="21" r="1"></circle>
                                 <circle cx="20" cy="21" r="1"></circle>
                                 <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                             </svg>
                             <span class="ml-4">My Attendance</span>
                             <svg class="svg-icon iq-arrow-right arrow-active" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                 <polyline points="10 15 15 20 20 15"></polyline>
                                 <path d="M4 4h7a4 4 0 0 1 4 4v12"></path>
                             </svg>
                         </a>
                         <ul id="activity" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                             <li class="">
                                 <a href="my_attendance.php">
                                     <i class="las la-minus"></i><span>Show Daily Attendance</span>
                                 </a>
                             </li>
                            
                         </ul>
                     </li>

                      <li class=" ">
                         <a href="#salary" class="collapsed" data-toggle="collapse" aria-expanded="false">
                             <svg class="svg-icon" id="p-dash6" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                 <polyline points="4 14 10 14 10 20"></polyline>
                                 <polyline points="20 10 14 10 14 4"></polyline>
                                 <line x1="14" y1="10" x2="21" y2="3"></line>
                                 <line x1="3" y1="21" x2="10" y2="14"></line>
                             </svg>
                             <span class="ml-4">Salary</span>
                             <svg class="svg-icon iq-arrow-right arrow-active" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                 <polyline points="10 15 15 20 20 15"></polyline>
                                 <path d="M4 4h7a4 4 0 0 1 4 4v12"></path>
                             </svg>
                         </a>
                         <ul id="salary" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                             <li class="">
                                 <a href="view_salary.php">
                                     <i class="las la-minus"></i><span>View Salary</span>
                                 </a>
                             </li>
                         </ul>

                     </li>
                 </ul>
                 
                 <a href="../logout.php" class="btn btn-danger"><span>Logout</span></a>
             </nav>

             <div class="p-3"></div>
         </div>
     </div>


     <div class="iq-top-navbar">
         <div class="iq-navbar-custom">
             <nav class="navbar navbar-expand-lg navbar-light">

                 <!-- Left Side (Logo / Menu Button etc) -->
                 <a class="navbar-brand" href="#"></a>

                 <!-- Right Side User Icon -->
                 <div class="collapse navbar-collapse justify-content-end" id="navbarSupportedContent">
                     <ul class="navbar-nav align-items-center">

                         <li class="nav-item dropdown">
                             <a class="nav-link dropdown-toggle p-0"
                                 href="#"
                                 id="userDropdown"
                                 data-toggle="dropdown">

                                 <img src="../assets/images/user/1.png"
                                     class="rounded-circle"
                                     width="45"
                                     height="45"
                                     alt="User">
                             </a>

                             <div class="iq-sub-dropdown dropdown-menu">
                                 <div class="card shadow-none m-0">
                                     <div class="card-body p-0 text-center">
                                         <div class="media-body profile-detail text-center">
                                             <img src="../assets/images/page-img/profile-bg.jpg" alt="profile-bg"
                                                 class="rounded-top img-fluid mb-4">
                                             <img src="../assets/images/user/1.png" alt="profile-img"
                                                 class=" profile-img img-fluid avatar-70" style="border-radius: 100%;">
                                         </div>

                                        <?php if(isset($_SESSION['id'])){
                                            $id = $_SESSION['id'];
                                            $query = "select * from tblstaff where id = '$id'";
                                            $result = mysqli_query($link,$query);
                                            $row = mysqli_fetch_assoc($result);
                                            ?>
                                         <div class="p-3">
                                             <h5 class="mb-1"><?php echo $row['S_name']; ?></h5>
                                             <p class="mb-0">Since <?php echo $row['joining_date']; ?></p>
                                             <div class="d-flex align-items-center justify-content-center mt-3">
                                                 <a href="BillProfile.php" class="btn border mr-2">Profile</a>
                                                 <a href="../logout.php" class="btn border">Sign Out</a>
                                             </div>
                                         </div>

                                        <?php } ?>
                                     </div>
                                 </div>
                             </div>


                         </li>

                     </ul>
                 </div>

             </nav>
         </div>
     </div>
 </div>


 <?php include('BillScript.php') ?>