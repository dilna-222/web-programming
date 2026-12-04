<html>
<head>
<title>Cricket</title>
<style>
table{
width:50%;
border-collapse:collapse;
}
th,td{
border: 1px solid black;
padding:10px;
text-align:center;
}th{
background-color:#fff2f2;
}
h1{
text-align:center;
}
</style>
</head>
<body bgcolor="lightblue">
<center>
<h1>Indian Cricket Players</h1>
<?php
$indianPlayers=array(
"Virat Kohli",
"Rohit Sharma",
"Jasprit Bumrah",
"Ravindra Jadeja",
"Hardik Pandeya",
"Shubman Gill"
);
$playerEarnings=array(
"Virat Kohli"=>23904,
"Rohit Sharma"=>20000,
"Jasprit Bumrah"=>15000,
"Ravindra Jadeja"=>12000,
"Hardik Pandeya"=>10000,
"Shubman Gill"=>5000
);

echo"<table>";
echo"<thead>";
echo"<tr>";
echo"<th>Player Name</th>";
echo"<th>Earnings(Yearly)</th>";
echo"</tr>";
echo"</thead>";
echo"<tbody>";
 foreach ($indianPlayers as $player){
 echo"<tr>";
 echo"<td>".htmlspecialchars($player)."</td>";
 echo"<td>RS ".number_format($playerEarnings[$player])."</td>";
 echo"</tr>";
 }
 echo"</tbody>";
 echo"</table>";
 ?>
 </body>
 </html>
