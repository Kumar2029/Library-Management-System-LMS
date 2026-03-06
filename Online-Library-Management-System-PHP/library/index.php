<?php
session_start();
error_reporting(0);
include('includes/config.php');
if($_SESSION['login']!=''){
$_SESSION['login']='';
}
if(isset($_POST['login']))
{

$email=$_POST['emailid'];
$password=md5($_POST['password']);
$sql ="SELECT EmailId,Password,StudentId,Status FROM tblstudents WHERE EmailId=:email and Password=:password";
$query= $dbh -> prepare($sql);
$query-> bindParam(':email', $email, PDO::PARAM_STR);
$query-> bindParam(':password', $password, PDO::PARAM_STR);
$query-> execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);

if($query->rowCount() > 0)
{
 foreach ($results as $result) {
 $_SESSION['stdid']=$result->StudentId;
if($result->Status==1)
{
$_SESSION['login']=$_POST['emailid'];
echo "<script type='text/javascript'> document.location ='dashboard.php'; </script>";
} else {
echo "<script>alert('Your Account Has been blocked .Please contact admin');</script>";

}
}

} 

else{
echo "<script>alert('Invalid Details');</script>";
}
}

?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Online Library Management System | Login</title>
    <!-- BOOTSTRAP CORE STYLE  -->
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <!-- FONT AWESOME STYLE  -->
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
    <!-- CUSTOM STYLE  -->
    <link href="assets/css/style.css" rel="stylesheet" />
    
    <style>
        /* Custom tweaks for the landing page */
        body {
            background: linear-gradient(135deg, var(--bg-primary) 0%, var(--bg-secondary) 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .content-wrapper {
            flex-grow: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 0;
            padding-bottom: 0;
            min-height: auto;
        }
        .login-glass-card {
            background: var(--glass-bg);
            backdrop-filter: var(--glass-backdrop-filter);
            -webkit-backdrop-filter: var(--glass-backdrop-filter);
            border: var(--glass-border);
            border-radius: var(--border-radius-xl);
            box-shadow: var(--shadow-lg);
            padding: var(--spacing-2xl);
            width: 100%;
            max-width: 450px;
            margin: auto;
            text-align: center;
            animation: fadeIn 0.6s ease-out forwards;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .login-logo {
            font-size: 3rem;
            color: var(--accent-primary);
            margin-bottom: var(--spacing-sm);
        }
        
        .login-title {
            font-size: var(--font-size-2xl);
            font-weight: 700;
            margin-bottom: var(--spacing-sm);
            letter-spacing: -0.5px;
        }
        
        .login-subtitle {
            color: var(--text-muted);
            margin-bottom: var(--spacing-xl);
            font-size: var(--font-size-sm);
        }

        .form-group {
            text-align: left;
            margin-bottom: var(--spacing-lg);
        }

        .login-links {
            margin-top: var(--spacing-lg);
            font-size: var(--font-size-sm);
            display: flex;
            justify-content: space-between;
        }
    </style>
</head>
<body>
    <!------MENU SECTION START-->
<?php include('includes/header.php');?>
<!-- MENU SECTION END-->

<div class="content-wrapper">
    <div class="container">
        
        <!--LOGIN PANEL START-->           
        <div class="row">
            <div class="col-md-12" >
                <div class="login-glass-card">
                    
                    <i class="fa fa-book login-logo"></i>
                    <h2 class="login-title">Welcome Back</h2>
                    <p class="login-subtitle">Enter your credentials to access the library dashboard.</p>
                    
                    <form role="form" method="post">
                        <div class="form-group">
                            <label>Email Address</label>
                            <input class="premium-input" type="email" name="emailid" placeholder="name@example.com" required autocomplete="off" />
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input class="premium-input" type="password" name="password" placeholder="••••••••" required autocomplete="off"  />
                        </div>
                        
                        <button type="submit" name="login" class="btn-premium" style="width: 100%; margin-top: 10px; font-size: 1rem; padding: 12px;">LOGIN TO ACCOUNT</button>
                    </form>
                    
                    <div class="login-links">
                        <a href="signup.php">Create an Account</a>
                        <a href="user-forgot-password.php">Forgot Password?</a>
                    </div>

                </div>
            </div>
        </div>  
        <!---LOGIN PABNEL END-->            
             
    </div>
</div>
<!-- CONTENT-WRAPPER SECTION END-->
<?php include('includes/footer.php');?>
<!-- FOOTER SECTION END-->
<script src="assets/js/jquery-1.10.2.js"></script>
<!-- BOOTSTRAP SCRIPTS  -->
<script src="assets/js/bootstrap.js"></script>
<!-- CUSTOM SCRIPTS  -->
<script src="assets/js/custom.js"></script>

</body>
</html>
