<!DOCTYPE html>
<html lang="en">
<head>
	<title>Rohirrim Booking</title>
	<meta charset="utf-8">
	<meta name="description" content="Rohirrim Booking Form" >
	<meta name="keywords"    content="MiddleEarth, Tours, Rohan" >
	<meta name="author"      content="Grima Wormtongue" />
    <!-- Place the general style sheet before specific CSS so the specific overides the general formatting-->
	<link rel="stylesheet" type="text/css" href="style/style.css" >
	<link rel="stylesheet" type="text/css" href="style/register.css" >	
</head>
<body>
    <h1>Rohirrim Tour Booking Confirmation</h1>
    <?php
    if($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset ($_POST["firstname"])) {
            $firstname = $_POST["firstname"];
            // echo "<p>This is a test: Your first name is $firstname</p>";
        }
        // else {
        //     echo "<p>Error: Enter data in the <a href=\"register.html\">form</a></p>";
        // }

        if (isset ($_POST["lastname"])) $lastname = $_POST["lastname"];

        if (isset ($_POST["age"])) $age = $_POST["age"];

        if (isset ($_POST["food"])) $food = $_POST["food"];

        if (isset ($_POST["partysize"])) $partysize = $_POST["partysize"];

        if (isset ($_POST["date"])) $date = $_POST["date"];


        if (isset ($_POST["species"])) {
            $species = $_POST["species"];
        }
        else {
            $species = "Unknown species";
        }

        switch ($species) {
            case 'M':
                $species = "Human";
                break;
            case 'D':
                $species = "Drawf";
                break;
            case 'E':
                $species = "Elf";
                break;
            case 'H':
                $species = "Hobbit";
                break;    
            default:
                $species = "Unknown species";
                break;
        }

        $tour = array();
        if (isset ($_POST["1day"])) $tour[] =  "One-day tour";
        if (isset ($_POST["4day"])) $tour[] =  "Four-day tour";
        if (isset ($_POST["10day"])) $tour[] =  "Ten-day tour";
        if (isset ($_POST["accom"])) $tour[] =  "Accomodation";

        $fullname = trim($firstname . " " . $lastname);
        
        echo "<p>Welcome <strong>$fullname</strong> !</p>";

        if (!empty($tour)) {
            echo "<p>You are now booked on the " . implode(" and ", $tour) . ".</p>";
        } else {
            echo "<p>You have not selected any tour options</p>";
        }

        echo "<p>Species: $species</p>";

        echo "<p>Age: $age</p>";

        echo "<p>Meal Preference: $food</p>";

        echo "<p>Number of travellers: $partysize</p>";
    }
    else {
        echo "<p>No Booking Data Recieved</p>";
    }
    ?>

</body>
</html>