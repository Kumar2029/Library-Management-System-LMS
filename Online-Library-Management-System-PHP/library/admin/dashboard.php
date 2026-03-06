<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
  { 
header('location:index.php');
}
else{?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Online Library Management System | Admin Dashboard</title>
    <!-- BOOTSTRAP CORE STYLE  -->
    <link href="../assets/css/bootstrap.css" rel="stylesheet" />
    <!-- FONT AWESOME STYLE  -->
    <link href="../assets/css/font-awesome.css" rel="stylesheet" />
    <!-- CUSTOM STYLE  -->
    <link href="assets/css/style.css" rel="stylesheet" />
    
    <style>
        .dashboard-stat-card {
            text-align: center;
            border-top: 4px solid var(--accent-primary);
            text-decoration: none;
            color: var(--text-primary);
        }
        .dashboard-stat-card:hover {
            color: var(--text-primary);
            text-decoration: none;
        }
        .dashboard-stat-card i {
            color: var(--accent-hover);
            margin-bottom: 15px;
        }
        .dashboard-stat-card h3 {
            font-size: var(--font-size-3xl);
            margin: 10px 0;
            color: white;
            font-weight: 700;
        }
        .dashboard-stat-card span {
            font-size: var(--font-size-md);
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }
        
        .stat-success { border-top-color: var(--success); }
        .stat-success i { color: var(--success); }
        .stat-warning { border-top-color: var(--warning); }
        .stat-warning i { color: var(--warning); }
        .stat-danger { border-top-color: var(--danger); }
        .stat-danger i { color: var(--danger); }
        .stat-info { border-top-color: var(--info); }
        .stat-info i { color: var(--info); }
        
        a.card-link { display: block; text-decoration: none; margin-bottom: 30px; }
        a.card-link:hover { text-decoration: none; }
    </style>
</head>
<body>
      <!------MENU SECTION START-->
<?php include('includes/header.php');?>
<!-- MENU SECTION END-->
    <div class="content-wrapper">
         <div class="container">
        <div class="row pad-botm">
            <div class="col-md-12">
                <h4 class="header-line">ADMIN DASHBOARD</h4>
            </div>
        </div>
             
             <div class="row">

 <div class="col-md-3 col-sm-3 col-xs-6">
  <a href="manage-books.php" class="card-link">
  <div class="glass-card dashboard-stat-card stat-success">
  <i class="fa fa-book fa-5x"></i>
<?php 
$sql ="SELECT id from tblbooks ";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$listdbooks=$query->rowCount();
?>
  <h3><?php echo htmlentities($listdbooks);?></h3>
  <span>Books Listed</span>
  </div>
  </a>
  </div>
            
   <div class="col-md-3 col-sm-3 col-xs-6">
     <a href="manage-issued-books.php" class="card-link">
     <div class="glass-card dashboard-stat-card stat-warning">
         <i class="fa fa-recycle fa-5x"></i>
<?php 
$sql2 ="SELECT id from tblissuedbookdetails where (RetrunStatus='' || RetrunStatus is null)";
$query2 = $dbh -> prepare($sql2);
$query2->execute();
$results2=$query2->fetchAll(PDO::FETCH_OBJ);
$returnedbooks=$query2->rowCount();
?>
         <h3><?php echo htmlentities($returnedbooks);?></h3>
         <span>Books Not Returned Yet</span>
     </div>
     </a>
   </div>

   <div class="col-md-3 col-sm-3 col-xs-6">
     <a href="reg-students.php" class="card-link">
     <div class="glass-card dashboard-stat-card stat-danger">
           <i class="fa fa-users fa-5x"></i>
<?php 
$sql3 ="SELECT id from tblstudents ";
$query3 = $dbh -> prepare($sql3);
$query3->execute();
$results3=$query3->fetchAll(PDO::FETCH_OBJ);
$regstds=$query3->rowCount();
?>
           <h3><?php echo htmlentities($regstds);?></h3>
           <span>Registered Users</span>
       </div>
     </a>
   </div>

  <div class="col-md-3 col-sm-3 col-xs-6">
  <a href="manage-authors.php" class="card-link">
    <div class="glass-card dashboard-stat-card stat-success">
          <i class="fa fa-user fa-5x"></i>
<?php 
$sq4 ="SELECT id from tblauthors ";
$query4 = $dbh -> prepare($sq4);
$query4->execute();
$results4=$query4->fetchAll(PDO::FETCH_OBJ);
$listdathrs=$query4->rowCount();
?>
    <h3><?php echo htmlentities($listdathrs);?></h3>
    <span>Authors Listed</span>
    </div>
  </a>
  </div>
</div>

<div class="row">
    <div class="col-md-3 col-sm-3 col-xs-6">
      <a href="manage-categories.php" class="card-link">            
      <div class="glass-card dashboard-stat-card stat-info">
      <i class="fa fa-file-archive-o fa-5x"></i>
<?php 
$sql5 ="SELECT id from tblcategory ";
$query5 = $dbh -> prepare($sql5);
$query5->execute();
$results5=$query5->fetchAll(PDO::FETCH_OBJ);
$listdcats=$query5->rowCount();
?>
          <h3><?php echo htmlentities($listdcats);?> </h3>
          <span>Listed Categories</span>
      </div>
      </a>
    </div>
</div>             
            
    </div>
    </div>
     <!-- CONTENT-WRAPPER SECTION END-->
<?php include('includes/footer.php');?>
      <!-- FOOTER SECTION END-->
    <!-- JAVASCRIPT FILES PLACED AT THE BOTTOM TO REDUCE THE LOADING TIME  -->
    <!-- CORE JQUERY  -->
    <script src="../assets/js/jquery-1.10.2.js"></script>
    <!-- BOOTSTRAP SCRIPTS  -->
    <script src="../assets/js/bootstrap.js"></script>
      <!-- CUSTOM SCRIPTS  -->
    <script src="../assets/js/custom.js"></script>
</body>
</html>
<?php } ?>
