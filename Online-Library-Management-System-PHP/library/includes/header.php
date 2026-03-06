<?php 
// Start Sidebar Architecture 
?>
<?php if($_SESSION['login']) { ?>
<div class="app-container">
    
    <!-- LEFT SIDEBAR -->
    <aside class="sidebar">
        <a class="sidebar-brand" href="dashboard.php">
            <i class="fa fa-book"></i>
            <span>Modern LMS</span>
        </a>
        
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="sidebar-nav-item <?php if(basename($_SERVER['PHP_SELF']) == 'dashboard.php') echo 'active'; ?>">
                <i class="fa fa-home"></i> Dashboard
            </a>
            <a href="issued-books.php" class="sidebar-nav-item <?php if(basename($_SERVER['PHP_SELF']) == 'issued-books.php') echo 'active'; ?>">
                <i class="fa fa-bars"></i> Issued Books
            </a>
            
            <div class="sidebar-divider"></div>
            
            <a href="my-profile.php" class="sidebar-nav-item <?php if(basename($_SERVER['PHP_SELF']) == 'my-profile.php') echo 'active'; ?>">
                <i class="fa fa-user"></i> My Profile
            </a>
            <a href="change-password.php" class="sidebar-nav-item <?php if(basename($_SERVER['PHP_SELF']) == 'change-password.php') echo 'active'; ?>">
                <i class="fa fa-lock"></i> Change Password
            </a>
        </nav>
        
        <div class="sidebar-footer">
            <a href="logout.php" class="btn-premium" style="width: 100%;">
                <i class="fa fa-sign-out" style="margin-right:8px;"></i> LOGOUT
            </a>
        </div>
    </aside>
    <!-- END LEFT SIDEBAR -->

    <!-- MAIN RIGHT CONTENT WRAPPER -->
    <div class="main-wrapper">
        <main class="main-content">
            <!-- Content dynamic per page goes inside here -->
<?php } else { ?>
<!-- GUEST LAYOUT (No Sidebar, Top Navbar) -->
<div class="navbar navbar-inverse set-radius-zero" >
    <div class="container">
        <div class="navbar-header">
            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a class="navbar-brand" href="index.php">
                <i class="fa fa-book fa-lg" style="color: var(--accent-primary); margin-right: 10px;"></i>
                <span style="font-weight: 700;">Modern</span> LMS
            </a>
        </div>
    </div>
</div>

<section class="menu-section">
    <div class="container">
        <div class="row ">
            <div class="col-md-12">
                <div class="navbar-collapse collapse ">
                    <ul id="menu-top" class="nav navbar-nav navbar-right">                        
                        <li><a href="index.php">Home</a></li>
                        <li><a href="index.php#ulogin">User Login</a></li>
                        <li><a href="signup.php">User Signup</a></li>
                        <li><a href="adminlogin.php">Admin Login</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<?php } ?>