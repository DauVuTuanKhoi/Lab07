<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8"/>
    <title>Using PHP Variables, arrays and operators</title>
</head>
<body>
    <h1>PHP Variables, arrays and operators</h1>
<?php
    $days = array ("Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday");
    echo "<p>The days of the week in English are:<br>";
    echo implode(", ",$days). ".</p>";

    $day_France = array ("Dimanche", "Lundi", "Mardi", "Mercredi", "Jeudi", "Vendredi", "Samedi");
    echo "<p>The days of the week in French are:<br>";
    echo implode(", ",$day_France). ".</p>";
?>

</body>
</html>