<?php
include "web/config.php";
include "web/functions.php";

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <?php
            include "web/header.php";
        ?>
        <meta charset="utf-8" />
        <title>בלסים - פתח דף ברכות</title>
        <link rel="stylesheet" href="//code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
  <script src="//code.jquery.com/jquery-1.10.2.js"></script>
  <script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
        <script>
            $(function() {
                $.datepicker.regional['he'] = {
                    closeText: 'סגור',
                    prevText: '&#x3c;הקודם',
                    nextText: 'הבא&#x3e;',
                    currentText: 'היום',
                    monthNames: ['ינואר','פברואר','מרץ','אפריל','מאי','יוני',
                    'יולי','אוגוסט','ספטמבר','אוקטובר','נובמבר','דצמבר'],
                    monthNamesShort: ['1','2','3','4','5','6',
                    '7','8','9','10','11','12'],
                    dayNames: ['ראשון','שני','שלישי','רביעי','חמישי','שישי','שבת'],
                    dayNamesShort: ['א\'','ב\'','ג\'','ד\'','ה\'','ו\'','ש\''],
                    dayNamesMin: ['א\'','ב\'','ג\'','ד\'','ה\'','ו\'','ש\''],
                    weekHeader: 'Wk',
                    dateFormat: 'dd/mm/yy',
                    firstDay: 0,
                    isRTL: true,
                    showMonthAfterYear: false,
                    yearSuffix: ''
                };
                $.datepicker.setDefaults($.datepicker.regional['he']);

                $(".datepicker").datepicker();
            });
        </script>
    </head>
    <body class="center">
        <span class="name">
             צור דף ברכות חדש
        </span>
        <br />

        <p id="description">
            פתחו דף ברכות עבור המכר שלכם
        </p>
            <br />
        <div class="blessing-make">
            <form action="add.php" method="post" enctype="multipart/form-data">
            <table style="border: initial;margin: 0 auto;width: 100%;">
                <tr>
                    <td><span>שם החבר החוגג:</span></td>
                    <td><input type="text" name="name" placeholder="שם החבר..." <?php if(isset($_POST['name'])) { echo 'value="'.$_POST['name'].'"';}?>/></td>
                </tr>
                <tr>
                    <td><span>תיאור האירוע אותו הוא חוגג:</span></td>
                    <td><textarea name="description" placeholder="תיאור האירוע..." <?php if(isset($_POST['description'])) { echo 'value="'.$_POST['description'].'"';}?>></textarea></td>
                </tr>
                <tr>
                    <td><span>הגדרת לינק לברכה:</span></td>
                    <td><input type="text" name="url" placeholder="example" <?php if(isset($_POST['url'])) { echo 'value="'.$_POST['url'].'"';}?>/></td>
                    <td><span style="direction: rtl;">/http://blesshim.cf/bless</span></td>
                </tr>
                <tr>
                    <td><span>תאריך האירוע (פרסום הדף):</span></td>
                    <td><input class="datepicker" type="text" name="closedate" <?php if(isset($_POST['closedate'])) { echo 'value="'.$_POST['closedate'].'"';}?>/></td>
                </tr>
                <tr>
                    <td><span>ברכות יצטרכו לעבור אישור לפני פרסום:</span></td>
                    <td><div>
  <input type="radio" id="radio01" name="permission" value="yes"/>
  <label for="radio01"><span></span> כן </label>
</div>

<div>
 <input type="radio" id="radio02" name="permission" value="no" checked />
 <label for="radio02"><span></span> לא </label>
</div></td>
                </tr>
            </table>
            <input type="submit" value="צור ברכה" name="MakeBlessing" />
            </form>
            <?php
                if(isset($_POST['MakeBlessing']))
                {
                    $blessfor = $_POST['name'];
                    $description_bless = $_POST['description'];
                    $url = $_POST['url'];
                    $closebless = $_POST['closedate'];
                    $permission = $_POST['permission'];
                    $error = FALSE;

                    try {
                        if(empty($blessfor)) {
                            throw new Exception("שם המכר ריק");
                        }
                        if(strlen($blessfor) > 50) {
                            throw new Exception("שם המכר ארוך מידי");
                        }
                        if(strlen($description_bless) > 250) {
                            throw new Exception("התיאור ארוך מידי");
                        }
                        if(empty($url)) {
                            throw new Exception("כתובת הURL ריקה");
                        }
                        if(!preg_match("/^[a-zA-Z0-9._]+$/", $url)) {
                            throw new Exception("כתובת הURL יכולה להכיל רק אותיות , אנגלית, מספרים ונקודות");
                        }
                        if($permission !== "yes" && $permission !== "no") {
                            throw new Exception(" $permission עלייך להגדיר אישור ברכות");
                        }
                        // connect db
                        $bless = mysqli_connect("mysql.hostinger.co.il","u808118345_bless","omrib123","u808118345_bless");
                        if(mysqli_num_rows($bless->query("SELECT `ID` FROM `blesspage` WHERE `URL` = '$url' LIMIT 1;")) !== 0) {
                            throw new Exception("הכתובת כבר תפוסה, אנא שנה אותה");
                        }
                    } catch (Exception $e) {
                        echo '<div class="login-msg error"><strong>שגיאה:</strong> '.$e->getMessage().'</div>';
                        $error = TRUE;
                    }
                    if($error == FALSE) {
                        if($permission == "no") {
                            $permission = "f";
                        } elseif($permission == "yes") {
                            $permission = "t";
                        }
                        date_default_timezone_set('Asia/Tel_Aviv');
                        $date = date("d/m/Y H:i");
                        $bless = mysqli_connect("mysql.hostinger.co.il","","","");
                        $bless->query("INSERT INTO `u808118345_bless`.`blesspage` (`ID`, `ByUserID`, `BlessFor`, `Description`, `URL`, `Permission`, `IP`, `CloseDate`, `CreatedDate`) VALUES (NULL, '".$_SESSION['ID']."', '".$blessfor."', '".$description_bless."', '".$url."', '".$permission."', '".$_SESSION['IP']."', '".$closebless."', '".$date."');");
                        echo '<div class="login-msg success"><strong>הצלחה:</strong> הברכה עבור '.$blessfor.' נוצרה בהצלחה. תוכל לבקר בדף הברכה ע"י לחיצה על הקישור הבא <a href="http://blesshim.cf/bless/'.$url.'">http://blesshim.cf/bless/'.$url.'</a></div>';
                    }
                }
            ?>
        </div>
    </body>
</html>
