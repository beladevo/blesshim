<?php
session_start();
class user {
    public static function refreshSessions($userID, $cookie) {
        require "config.php";
			    $usernameQuery = $con->query("SELECT * FROM `users` WHERE `ID` = '$userID' LIMIT 1;");
				  $usernameD = mysqli_fetch_array($usernameQuery);
				  $_SESSION['username'] = $usernameD['Username'];
				  $_SESSION['Level'] = $usernameD['Level'];
				  $_SESSION['ID'] = $usernameD['ID'];
                  $_SESSION['email'] = $usernameD['Email'];
                  $_SESSION['IP'] = $usernameD['IP'];

				  $password = $usernameD['Password'];
                  $username = $usernameD['Username'];
				  if($cookie == true) {
					setcookie("user_login", "usr=$username&p=".base64_encode($password), time()+31536000);
				  }
		}
    public function login($username, $password, $cookie) {
        require "config.php";
        $username = mysqli_real_escape_string($con, $username);
        $password = mysqli_real_escape_string($con, $password);
        $usernameTrueQuery = mysqli_query($con, "SELECT * FROM `users` WHERE `Username` = '$username' AND `Password` = '$password' LIMIT 1;");
		$usernameTrue = mysqli_num_rows($usernameTrueQuery);
        if($usernameTrue == 1) {
            return $success = true;
        }
        else {
            return $success = false;
        }

        if($success == true) {
            $info = mysqli_fetch_array($usernameTrueQuery);
            print_r($info);
            $this->refreshSessions($userID, TRUE);
            if($cookie == true) {
            // make some cookies
            setcookie("user_login", "usr=".$username."&p=".base64_encode($password), time()+31536000);
            }
        }

    }
    public static function register($username, $password, $password_again, $email, $level, $IP, $date) {
        if($date == "" || NULL) {
             date_default_timezone_set('Asia/Tel_Aviv');
             $date = date("H:i:s d/m/Y");
        }
        if($IP == "" || NULL) {
            $IP = $_SERVER['REMOTE_ADDR'];
        }
        if($level == ("" || NULL)) {
            $level = "";
        }
        $success = TRUE;
        try {
            if(empty($username)) {
                throw new Exception("לא הוזן שם משתמש");
            }
            if(ceil(mb_strlen($username)/2) > 15) {
                throw new Exception("שם המשתמש ארוך מידי");
            }
            if(strlen($username) < 2) {
                throw new Exception("שם המשתמש קצר מידי");
            }
            if($password_again !== $password) {
                throw new Exception("הסיסמאות אינם זהות");
            }
            if(ceil(mb_strlen($password)/2) > 25) {
                throw new Exception("הסיסמה ארוכה מידי");
            }
            if(strlen($password) < 5) {
                throw new Exception("הסיסמה קצרה מידי");
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new Exception("כתובת המייל אינה חוקית");
            }
            require "config.php";
            $user_exsist = mysqli_query($con, "SELECT `ID` FROM `u808118345_main`.`users` WHERE `Username` = '$username' LIMIT 1;");
            if(mysqli_num_rows($user_exsist) !== 0) {
                throw new Exception("שם המשתמש <strong>$username</strong> כבר תפוס. נסה שם אחר");
            }
        } catch (Exception $e) {
            session_start();
            $_SESSION['error_msg'] = $e->getMessage();
            return $success = false;
             
        }
        if($success == TRUE) {
            session_start();
            require "config.php";
            $insert = mysqli_query($con, "INSERT INTO `u808118345_main`.`users` (`ID`, `Username`, `Password`, `Email`, `IP`, `Date`) VALUES (NULL, '$username', '$password', '$email', '$IP', '$date');");
            $userID = $con->insert_id;
            $_SESSION['userID'] = $con->insert_id;
            self::refreshSessions($_SESSION['userID'], TRUE);
            if($insert == true) {
                return true;
            }
            
            
       //     echo "INSERT INTO `u808118345_main`.`users` (`ID`, `Username`, `Password`, `Email`, `IP`, `Date`) VALUES (NULL, '$username', '$password', '$email', '$IP', '$date');";
        }
    }
}
class password {
    public function decode($password) {
			return base64_decode($password);
		}
		public function encode($password) {
			return base64_encode($password);
		}
}
?>