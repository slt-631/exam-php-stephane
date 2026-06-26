<?php include __DIR__ . '/../exam-php/component/header.php'; ?>


<?php
$pdo = new PDO(
    'mysql:host=127.0.0.1;dbname=cocktaildb;port=3306',
    'root',
    'root'
);

$id = $_GET["id"];

$nom = $_POST["cocktail"];
$data = json_decode(file_get_contents("https://www.thecocktaildb.com/api/json/v1/1/lookup.php?i=" . $id), true);
//    var_dump($data['drinks'][0]['strDrink']);
//    die;


$sqlExist = "SELECT * from cocktail WHERE api_id = :id";
$stmt = $pdo->prepare($sqlExist);
$stmt->execute([
    'id' => $id
]);
$ifExist = $stmt->fetch(PDO::FETCH_ASSOC);

//var_dump($ifExist);
//die;

if ($ifExist === false){

    $sqlInsertCocktail= "INSERT INTO cocktail(api_id, name, instruction) VALUES(:api_id, :name, :instruction)";
    $stmt = $pdo->prepare($sqlInsertCocktail);
    $stmt->execute([
        "api_id" => $id,
        "name" => $data['drinks'][0]['strDrink'],
        "instruction" => $data['drinks'][0]['strInstructions']
    ]);
}

header("location: list.php");

?>


<?php include __DIR__ . '/../exam-php/component/footer.php'; ?>

