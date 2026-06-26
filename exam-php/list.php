<?php include __DIR__ . '/../exam-php/component/header.php'; ?>


<?php
$pdo = new PDO(
    'mysql:host=127.0.0.1;dbname=cocktaildb;port=3306',
    'root',
    'root'
);



$sql = "SELECT * FROM cocktail";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$cocktail = $stmt->fetchAll(PDO::FETCH_ASSOC);
//var_dump($cocktail);

?>
<h1 class="text-center m-4">Mes cocktails</h1>

<?php if(empty($cocktail)): ?>

<h2>Aucun cocktail sauvegardé</h2>

<?php else: ?>

    <?php foreach ($cocktail as $info): ?>

        <div class="m-4 col-md-5">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title"><?= $info['name'] ?></h5>
                    <p class="card-text"><?= substr($info['instruction'], 0, 300) . "..."?></p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>



<?php endif; ?>




<a href="index-exam.php">Revenir à la recherche</a>


<?php include __DIR__ . '/../exam-php/component/footer.php'; ?>
