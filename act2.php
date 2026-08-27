<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ALINCASTRE</title>
</head>
<body>
<?php

// HI HELLO EVERYONE, my nickname is Cath
/*I am 19 years old and I live in Hagonoy Bulacan*/

$me = ["name" => "Catherine Alincastre", "age" => 19, "address" => "Hagonoy, Bulacan", "hobbies" => "watching kdramas", "dream job" => "Data Analyst", "course" => "BSIS", "school" => "Bulacan Polytechnic College"];

echo "<br>Name: ";
echo $me['name'];
echo "<br>Age: ";
echo $me['age'];
echo "<br>Address: ";
echo $me['address'];
echo "<br>Hobbies : ";
echo $me['hobbies'];
echo "<br>Dream Job: ";
echo $me['dream job'];
echo "<br>Course: ";
echo $me['course'];
echo "<br>School: ";
echo $me['school'];

echo "<br><br>";

print "<i>I am ".$me['name']. " a ".$me['course']." student of ".$me['school'];

?>
</body>
</html>