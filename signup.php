<?php
session_start();
include('includes/config.php');
error_reporting(E_ALL);
ini_set('display_errors', 1);

$registration_success = false;
$student_id = '';

if(isset($_POST['signup']))
{
    //Code for student ID
    $count_my_page = "studentid.txt";
    $hits = file($count_my_page);
    $hits[0]++;
    $fp = fopen($count_my_page, "w");
    fputs($fp, "$hits[0]");
    fclose($fp); 
    $StudentId = $hits[0];   
    $fname = $_POST['fullanme'];
    $mobileno = $_POST['mobileno'];
    $email = $_POST['email']; 
    $password = md5($_POST['password']); 
    $status = 1;
    $approvalstatus = 'Pending';

    // Check if full name contains only letters and spaces
    if(!preg_match('/^[a-zA-Z\s]+$/', $fname)) {
        echo '<script>alert("Full name must contain only letters and spaces (no numbers or special characters)!");</script>';
    } else if(strlen($fname) > 30) {
        echo '<script>alert("Full name must not exceed 30 characters!");</script>';
    } else if(!preg_match('/@olfai\.edu\.ph$/', $email)) {
        echo '<script>alert("Only @olfai.edu.ph email addresses are allowed to register!");</script>';
    } else if(!preg_match('/^\d{11}$/', $mobileno)) {
        // Check if mobile number is valid format (exactly 11 digits)
        echo '<script>alert("Mobile number must contain exactly 11 digits (e.g., 09123456789)");</script>';
    } else {
        // Check if email already exists
        $checkSql = "SELECT EmailId FROM tblstudents WHERE EmailId = :email";
        $checkQuery = $dbh->prepare($checkSql);
        $checkQuery->bindParam(':email', $email, PDO::PARAM_STR);
        $checkQuery->execute();
        $checkCount = $checkQuery->rowCount();
        
        if($checkCount > 0) {
            echo '<script>alert("This email is already registered!");</script>';
        } else {
            try {
                $sql = "INSERT INTO tblstudents(StudentId, FullName, MobileNumber, EmailId, Password, Status, ApprovalStatus) VALUES(:StudentId, :fname, :mobileno, :email, :password, :status, :approvalstatus)";
                $query = $dbh->prepare($sql);
                $query->bindParam(':StudentId', $StudentId, PDO::PARAM_STR);
                $query->bindParam(':fname', $fname, PDO::PARAM_STR);
                $query->bindParam(':mobileno', $mobileno, PDO::PARAM_STR);
                $query->bindParam(':email', $email, PDO::PARAM_STR);
                $query->bindParam(':password', $password, PDO::PARAM_STR);
                $query->bindParam(':status', $status, PDO::PARAM_INT);
                $query->bindParam(':approvalstatus', $approvalstatus, PDO::PARAM_STR);
                
                if($query->execute()) {
                    $registration_success = true;
                    $student_id = $StudentId;
                } else {
                    echo '<script>alert("Something went wrong. Please try again");</script>';
                }
            } catch(PDOException $e) {
                echo '<script>alert("Database Error: ' . $e->getMessage() . '");</script>';
            }
        }
    }
}

if($registration_success) {
    echo '<script>alert("Your Registration successful! Your student id is ' . $student_id . '. Please wait for admin approval.");</script>';
    echo '<script>window.location.href = "index.php#ulogin";</script>';
    exit;
}
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <!--[if IE]>
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
        <![endif]-->
    <title>Online Library Management System | Student Signup</title>
    <!-- BOOTSTRAP CORE STYLE  -->
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <!-- FONT AWESOME STYLE  -->
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
    <!-- CUSTOM STYLE  -->
    <link href="assets/css/style.css" rel="stylesheet" />
    <!-- GOOGLE FONT -->
    <style>
        .header-line {
            font-weight:900;
            padding-bottom:25px;
            border-bottom:1px solid #eeeeee;
            text-transform:uppercase;
            color: #1e0460ff;
        }
        .navbar-inverse {
            background-color: #3907ffff;
            border-color: transparent;
        }

        #menu-top a {
            color: #110551ff;
        }

        .error-msg {
            color: #d9534f;
            font-size: 12px;
            margin-top: 5px;
            display: none;
        }

        .success-msg {
            color: #5cb85c;
            font-size: 12px;
            margin-top: 5px;
            display: none;
        }

        .password-container {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #666;
            font-size: 18px;
        }

        .form-control {
            padding-right: 38px;
        }
    </style>
    <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
    <script type="text/javascript">
        function valid() {
            var fullname = document.signup.fullanme.value;
            if(!fullname.match(/^[a-zA-Z\s]+$/)) {
                alert("Full name must contain only letters and spaces (no numbers)!");
                document.signup.fullanme.focus();
                return false;
            }

            if(fullname.length > 30) {
                alert("Full name must not exceed 30 characters!");
                document.signup.fullanme.focus();
                return false;
            }

            if(document.signup.password.value != document.signup.confirmpassword.value) {
                alert("Password and Confirm Password Field do not match!!");
                document.signup.confirmpassword.focus();
                return false;
            }

            var email = document.signup.email.value;
            if(!email.match(/@olfai\.edu\.ph$/)) {
                alert("Email must be an @olfai.edu.ph address!");
                document.signup.email.focus();
                return false;
            }

            var mobileno = document.signup.mobileno.value;
            if(!mobileno.match(/^\d{11}$/)) {
                alert("Mobile number must contain exactly 11 digits (e.g., 09123456789)");
                document.signup.mobileno.focus();
                return false;
            }

            return true;
        }
    </script>
    <script>
        function checkAvailability() {
            var email = document.getElementById("emailid").value;
            var errorMsg = document.getElementById("email-error-msg");

            if(email && !email.match(/@olfai\.edu\.ph$/)) {
                errorMsg.style.display = "block";
                errorMsg.textContent = "Email must be an @olfai.edu.ph address!";
                return;
            }

            if(email) {
                $("#loaderIcon").show();
                jQuery.ajax({
                    url: "check_availability.php",
                    data: 'emailid=' + email,
                    type: "POST",
                    success: function(data) {
                        $("#user-availability-status").html(data);
                        $("#loaderIcon").hide();

                        if(data.includes("available")) {
                            errorMsg.style.display = "none";
                        }
                    },
                    error: function() {}
                });
            }
        }

        function validateEmail() {
            var email = document.getElementById("emailid").value;
            var errorMsg = document.getElementById("email-error-msg");

            if(email && !email.match(/@olfai\.edu\.ph$/)) {
                errorMsg.style.display = "block";
                errorMsg.textContent = "Email must be an @olfai.edu.ph address!";
            } else {
                errorMsg.style.display = "none";
            }
        }

        function validateMobile() {
            var mobileno = document.getElementById("mobileno").value;
            var errorMsg = document.getElementById("mobile-error-msg");

            if(mobileno && !mobileno.match(/^\d{11}$/)) {
                errorMsg.style.display = "block";
                errorMsg.textContent = "Mobile must contain exactly 11 digits (e.g., 09123456789)";
            } else {
                errorMsg.style.display = "none";
            }
        }

        function validateFullName() {
            var fullname = document.getElementById("fullanme").value;
            var errorMsg = document.getElementById("fullname-error-msg");
            var charCount = document.getElementById("char-count");

            // Update character count
            charCount.textContent = fullname.length + "/30";

            if(fullname && !fullname.match(/^[a-zA-Z\s]+$/)) {
                errorMsg.style.display = "block";
                errorMsg.textContent = "Full name must contain only letters and spaces (no numbers)";
            } else if(fullname.length > 30) {
                errorMsg.style.display = "block";
                errorMsg.textContent = "Full name must not exceed 30 characters";
            } else {
                errorMsg.style.display = "none";
            }
        }

        function togglePassword(fieldId) {
            var field = document.getElementById(fieldId);
            var icon = event.target;
            
            if(field.type === "password") {
                field.type = "text";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            } else {
                field.type = "password";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            }
        }

        function onlyLetters(e) {
            var char = String.fromCharCode(e.which);
            if (!/[a-zA-Z\s]/.test(char)) {
                e.preventDefault();
            }
        }

        function onlyNumbers(e) {
            var char = String.fromCharCode(e.which);
            if (!/[0-9]/.test(char)) {
                e.preventDefault();
            }
        }
    </script>

</head>
<body>
    <!------MENU SECTION START-->
    <?php include('includes/header.php');?>
    <!-- MENU SECTION END-->
    <div class="content-wrapper">
        <div class="container">
            <div class="row pad-botm">
                <div class="col-md-12">
                    <h4 class="header-line">User Signup</h4>
                </div>
            </div>
            <div class="row">
                <div class="col-md-9 col-md-offset-1">
                    <div class="panel panel-danger">
                        <div class="panel-heading">
                            SIGNUP FORM
                        </div>
                        <div class="panel-body">
                            <form name="signup" method="post" onSubmit="return valid();">
                                <div class="form-group">
                                    <label>Enter Full Name <span id="char-count" style="float:right; font-size:12px; color:#999;"> 0/30 </span></label>
                                    <input class="form-control" type="text" name="fullanme" id="fullanme" onBlur="validateFullName();" onKeyPress="onlyLetters(event);" onKeyUp="validateFullName();" autocomplete="off" required placeholder="juan dela cruz" maxlength="30" />
                                    <span id="fullname-error-msg" class="error-msg"></span>
                                </div>

                                <div class="form-group">
                                    <label>Mobile Number (+63)</label>
                                    <input class="form-control" type="text" name="mobileno" id="mobileno" onBlur="validateMobile();" onKeyPress="onlyNumbers(event);" autocomplete="off" required placeholder="09123456789" maxlength="11" />
                                    <span id="mobile-error-msg" class="error-msg"></span>
                                </div>

                                <div class="form-group">
                                    <label>Enter Email (Must be @olfai.edu.ph)</label>
                                    <input class="form-control" type="email" name="email" id="emailid" onBlur="checkAvailability(); validateEmail();" autocomplete="off" required placeholder="example@olfai.edu.ph" />
                                    <span id="user-availability-status" style="font-size:12px;"></span>
                                    <span id="email-error-msg" class="error-msg"></span>
                                </div>

                                <div class="form-group">
                                    <label>Enter Password</label>
                                    <div class="password-container">
                                        <input class="form-control" type="password" name="password" id="password" autocomplete="off" required  />
                                        <i class="fa fa-eye password-toggle" onclick="togglePassword('password');" title="Show/Hide Password"></i>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Confirm Password </label>
                                    <div class="password-container">
                                        <input class="form-control" type="password" name="confirmpassword" id="confirmpassword" autocomplete="off" required  />
                                        <i class="fa fa-eye password-toggle" onclick="togglePassword('confirmpassword');" title="Show/Hide Password"></i>
                                    </div>
                                </div>

                                <button type="submit" name="signup" class="btn btn-danger" id="submit">Register Now </button>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- CONTENT-WRAPPER SECTION END-->
    <?php include('includes/footer.php');?>
    <script src="assets/js/jquery-1.10.2.js"></script>
    <!-- BOOTSTRAP SCRIPTS  -->
    <script src="assets/js/bootstrap.js"></script>
    <!-- CUSTOM SCRIPTS  -->
    <script src="assets/js/custom.js"></script>
</body>
</html>