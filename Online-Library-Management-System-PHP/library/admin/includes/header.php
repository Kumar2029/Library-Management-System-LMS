<?php 
// Start Sidebar Architecture 
?>
<?php if(strlen($_SESSION['alogin'])!=0) { ?>
<div class="app-container">
    
    <!-- LEFT SIDEBAR -->
    <aside class="sidebar">
        <a class="sidebar-brand" href="dashboard.php">
            <i class="fa fa-book"></i>
            <span>LMS Admin</span>
        </a>
        
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="sidebar-nav-item <?php if(basename($_SERVER['PHP_SELF']) == 'dashboard.php') echo 'active'; ?>">
                <i class="fa fa-home"></i> Dashboard
            </a>

            <!-- Categories -->
            <a href="#categoriesSubmenu" data-toggle="collapse" class="sidebar-nav-item <?php if(in_array(basename($_SERVER['PHP_SELF']), ['add-category.php', 'manage-categories.php'])) echo 'active'; ?>" aria-expanded="false">
                <i class="fa fa-file-archive-o"></i> Categories <i class="fa fa-angle-down" style="margin-left: auto; width: auto;"></i>
            </a>
            <ul class="collapse list-unstyled" id="categoriesSubmenu" style="padding-left: 40px; margin-bottom: 10px;">
                <li><a href="add-category.php" style="color: var(--text-secondary); padding: 5px 0; display: block;">Add Category</a></li>
                <li><a href="manage-categories.php" style="color: var(--text-secondary); padding: 5px 0; display: block;">Manage Categories</a></li>
            </ul>

            <!-- Authors -->
            <a href="#authorsSubmenu" data-toggle="collapse" class="sidebar-nav-item <?php if(in_array(basename($_SERVER['PHP_SELF']), ['add-author.php', 'manage-authors.php'])) echo 'active'; ?>" aria-expanded="false">
                <i class="fa fa-user"></i> Authors <i class="fa fa-angle-down" style="margin-left: auto; width: auto;"></i>
            </a>
            <ul class="collapse list-unstyled" id="authorsSubmenu" style="padding-left: 40px; margin-bottom: 10px;">
                <li><a href="add-author.php" style="color: var(--text-secondary); padding: 5px 0; display: block;">Add Author</a></li>
                <li><a href="manage-authors.php" style="color: var(--text-secondary); padding: 5px 0; display: block;">Manage Authors</a></li>
            </ul>

            <!-- Books -->
            <a href="#booksSubmenu" data-toggle="collapse" class="sidebar-nav-item <?php if(in_array(basename($_SERVER['PHP_SELF']), ['add-book.php', 'manage-books.php'])) echo 'active'; ?>" aria-expanded="false">
                <i class="fa fa-book"></i> Books <i class="fa fa-angle-down" style="margin-left: auto; width: auto;"></i>
            </a>
            <ul class="collapse list-unstyled" id="booksSubmenu" style="padding-left: 40px; margin-bottom: 10px;">
                <li><a href="add-book.php" style="color: var(--text-secondary); padding: 5px 0; display: block;">Add Book</a></li>
                <li><a href="manage-books.php" style="color: var(--text-secondary); padding: 5px 0; display: block;">Manage Books</a></li>
            </ul>

            <!-- Issue Books -->
            <a href="#issueSubmenu" data-toggle="collapse" class="sidebar-nav-item <?php if(in_array(basename($_SERVER['PHP_SELF']), ['issue-book.php', 'manage-issued-books.php'])) echo 'active'; ?>" aria-expanded="false">
                <i class="fa fa-recycle"></i> Issue Books <i class="fa fa-angle-down" style="margin-left: auto; width: auto;"></i>
            </a>
            <ul class="collapse list-unstyled" id="issueSubmenu" style="padding-left: 40px; margin-bottom: 10px;">
                <li><a href="issue-book.php" style="color: var(--text-secondary); padding: 5px 0; display: block;">Issue New Book</a></li>
                <li><a href="manage-issued-books.php" style="color: var(--text-secondary); padding: 5px 0; display: block;">Manage Issued Books</a></li>
            </ul>

            <div class="sidebar-divider"></div>
            
            <a href="reg-students.php" class="sidebar-nav-item <?php if(basename($_SERVER['PHP_SELF']) == 'reg-students.php') echo 'active'; ?>">
                <i class="fa fa-users"></i> Reg Students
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
<!-- GUEST ADMIN LAYOUT -->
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
                <span style="font-weight: 700;">Modern</span> LMS Admin
            </a>
        </div>
    </div>
</div>
<?php } ?>