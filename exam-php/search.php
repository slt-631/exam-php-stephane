<?php include __DIR__ . '/../exam-php/component/header.php'; ?>

<?php

    $nom = $_POST["cocktail"];
    $data = json_decode(file_get_contents("https://www.thecocktaildb.com/api/json/v1/1/search.php?s=" . $nom), true);
//    var_dump($data);


?>

<a href="index-exam.php">Revenir à la recherche</a>

<h1>Les cocktails</h1>

<?php if(!empty($data['drinks'])): ?>

<?php foreach ($data['drinks'] as $cocktailsData):?>

<?php
//var_dump($cocktailsData);
//    var_dump($cocktailsData['idDrink']);
?>

    <h2><?= $cocktailsData['strDrink'] ?></h2>
    <a href="add.php?id=<?= $cocktailsData['idDrink'] ?>">Ajouter à la liste</a>


<?php endforeach; ?>
<?php else: ?>

<h2>Aucun Cocktail trouvé</h2>

<?php endif; ?>
