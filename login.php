<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

require_once 'google-api/vendor/autoload.php';
include("dbconn.php");

$client = new Google_Client();
$client->setClientId('562106488105-msr06rqp4rlg5is7f309pjmilrdl142c.apps.googleusercontent.com');
$client->setClientSecret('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');

$host = $_SERVER['SERVER_NAME'];

if ($host == 'localhost') {
    $client->setRedirectUri('http://localhost/testweb/login.php');
}
else {
    $client->setRedirectUri('http://localhost/testweb/login.php');
}

$client->addScope('email');
$client->addScope('profile');
$client->setPrompt('select_account');
$login_url = $client->createAuthUrl();

if(isset($_GET['code'])) {
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
    
    if(!isset($token['error'])) {
        $client->setAccessToken($token['access_token']);
        $google_oauth = new Google_Service_Oauth2($client);
        $google_account_info = $google_oauth->userinfo->get();
        $email = $google_account_info->email;

        // student database connection
        $email_student_safe = mysqli_real_escape_string($dbconn_student, $email);
        $student_sql = "SELECT * FROM students WHERE studentemailuitm='$email_student_safe'";
        $student_query = mysqli_query($dbconn_student, $student_sql) or die("Student DB Error: " . mysqli_error($dbconn_student));
        if(mysqli_num_rows($student_query) > 0) {
            $r = mysqli_fetch_assoc($student_query);
            $_SESSION['user_role'] = 'student';
            $_SESSION['studentnumber'] = $r['studentnumber'];
            $_SESSION['studentname'] = $r['studentname'];
            
            header("Location: dashboard.php");
            exit();
        } 
        
        // staff database connection
        $email_staff_safe = mysqli_real_escape_string($dbconn_staff, $email);
        $staff_sql = "SELECT * FROM user WHERE USER_EMAIL='$email_staff_safe'";
        $staff_query = mysqli_query($dbconn_staff, $staff_sql) or die("Staff DB Error: " . mysqli_error($dbconn_staff));
        if(mysqli_num_rows($staff_query) > 0) {
            $r = mysqli_fetch_assoc($staff_query);
            $_SESSION['user_role'] = 'staff';
            $_SESSION['staffnumber'] = $r['staffnumber'];
            $_SESSION['staffname'] = $r['staffname'];
            
            header("Location: dashboard.php");
            exit();
        }

        echo "<script>alert('This Google account is not registered in the Student OR Staff database!');
            window.location='login.php';</script>";
        exit();
    }
    else {
        echo "Error fetching access token. ";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Masuk SSO UiTM - MyStudent</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    
    <style>
         * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body.mystudent-login-body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
            gap: 8px;
        }

        .mystudent-container {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            border-top: 5px solid #4d148c;
        }

        .mystudent-header {
            padding: 35px 30px 10px 30px !important;
            text-align: center !important;
        }

        .mystudent-logo-wrapper {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 12px !important;
            margin-bottom: 24px !important;
        }

        .mystudent-crest {
            height: 52px !important;
            width: auto !important;
        }

        .mystudent-app-title {
            font-size: 26px !important;
            font-weight: 800 !important;
            color: #4d148c !important;
            letter-spacing: -0.5px !important;
        }

        .mystudent-app-title span {
            color: #fbc02d !important;
        }

        .mystudent-headline {
            font-size: 19px !important;
            font-weight: 700 !important;
            color: #111827 !important;
            margin-bottom: 6px !important;
        }

        .mystudent-subheadline {
            font-size: 14px !important;
            color: #6b7280 !important;
            margin-bottom: 28px !important;
        }

        .mystudent-content {
            padding: 0 30px 30px 30px !important;
        }

        .btn-google-sso {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 100% !important;
            padding: 14px 16px !important;
            border-radius: 8px !important;
            font-size: 14px !important;
            font-weight: 600 !important;
            text-decoration: none !important;
            transition: all 0.2s ease !important;
            box-sizing: border-box !important;
            background-color: #ffffff !important;
            color: #374151 !important;
            border: 1px solid #d1d5db !important;
            margin-bottom: 8px !important;
        }

        .btn-google-sso:hover {
            background-color: #f9fafb !important;
            border-color: #9ca3af !important;
            transform: translateY(-1px) !important;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05) !important;
        }

        .sso-icon {
            width: 22px !important;
            height: 22px !important;
            margin-right: 12px !important;
        }

        .activation-guide-link {
            display: block !important;
            text-align: center !important;
            font-size: 13px !important;
            color: #4d148c !important;
            text-decoration: none !important;
            font-weight: 600 !important;
            margin-top: 16px !important;
            margin-bottom: 12px !important;
        }

        .activation-guide-link:hover {
            text-decoration: underline !important;
        }

        .portal-info-box {
            background-color: #f9fafb !important;
            border-top: 1px solid #e5e7eb !important;
            padding: 24px 30px !important;
            font-size: 12px !important;
            color: #4b5563 !important;
            line-height: 1.6 !important;
        }

        .portal-info-box h4 {
            font-size: 12px !important;
            font-weight: 700 !important;
            color: #1f2937 !important;
            margin-bottom: 8px !important;
        }

        .portal-info-box p {
            margin-bottom: 10px !important;
        }

        .portal-info-box p:last-child {
            margin-bottom: 0 !important;
        }

        .mystudent-external-footer {
            text-align: center !important;
            margin-top: 20px !important;
            font-size: 12px !important;
            color: #9ca3af !important;
        }

        .mystudent-external-footer .app-version {
            margin-bottom: 4px !important;
            font-weight: 500 !important;
        }

        .admin-btn {
            display: block !important;
            text-align: center !important;
            font-size: 13px !important;
            color: #4d148c !important;
            text-decoration: none !important;
            font-weight: 600 !important;
            margin-top: 16px !important;
        }
    </style>
</head>
<body class="mystudent-login-body">

    <div class="mystudent-container">
        <div class="mystudent-header">
            <div class="mystudent-logo-wrapper">
                <!-- UiTM Crest fallback image -->
                <img src="LogoUiTM.png" alt="UiTM Logo" class="mystudent-crest">
                <div class="mystudent-app-title">UiTM<span>FBS</span></div>
            </div>
            
            <div class="mystudent-headline">Log Masuk Portal</div>
            <div class="mystudent-subheadline font-medium">Single Sign-On (SSO) UiTM</div>
        </div>
        
        <div class="mystudent-content">
            <a href="<?php echo htmlspecialchars($login_url); ?>" class="btn-google-sso">
                <img src="https://upload.wikimedia.org/wikipedia/commons/c/c1/Google_%22G%22_logo.svg" alt="Google Logo" class="sso-icon">
                Login with Google Mail
            </a>
        </div>

        <div class="admin-btn">
            <a href="admin.php">
                Login as Admin/Staff
            </a>
        </div>

    </div>

    <!-- Page Footer -->
    <div class="mystudent-external-footer">
        <div class="app-version">MyStudent App v2.1.1</div>
        <div>&copy; <?php echo date('Y'); ?> Universiti Teknologi MARA. All rights reserved.</div>
    </div>

</body>
</html>