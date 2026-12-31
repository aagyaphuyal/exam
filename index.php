
<?php 
require 'connect.php';

if (isset($_POST['add'])) {


    $city_id = $_POST['city_id'];
    $city_name = $_POST['city_name'];
    $age = $_POST['age'];
    


   
    $query = "INSERT INTO exam_cities (city_id, city_name)
            VALUES (:city_id, :city_name)";


    $stmt = $pdo->prepare($query);


    $stmt->execute([
        ':city_id' => $city_id,
        ':city_name' => $city_name
    ]);



    $city_id = $pdo->lastInsertId();


    $query = "INSERT INTO exam_players (player_id, player_name, age, city_id)
            VALUES (:player_id, :player_name,:age ,:city_id)";


    $stmt = $pdo->prepare($query);


    $stmt->execute([
        ':player_id' => $player_id,
        ':player_name' => $player_name,
        ':age' => $age,
        ':city_id' => $city_id
    ]);






    header("Location: index.php");
    exit();
}

$sql = "SELECT
            exam_cities.city_id,
            exam_cities.city_name,
            exam_players.userID,
            exam_players.player_id,
            exam_players.player_name,
            exam_players.age,
            exam_players.city_id
        FROM exam_cities
        LEFT JOIN exam_players
        ON exam_cities.city_id = exam_players.city_id
        ORDER BY exam_cities.city_id";


$stmt = $pdo->prepare($sql);
$stmt->execute();


$exam_cities = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>exam</title>
</head>
<body>
<h1> Players</h1>
<form method="POST">
	<label> Player name:</label>
	<input type="text" name="player_name">

	<label> Age:</label>
	<input type="number" name="age">

	<label> City ID:</label>
	<input type="number" name="city_id" required>


	<button type="submit" name="add"> Add Player </button>
	
</form>


        <?php } ?>
        </table>

</body>
</html>