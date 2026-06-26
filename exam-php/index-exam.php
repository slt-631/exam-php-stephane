<?php include __DIR__ . '/../exam-php/component/header.php'; ?>

<a class="btn btn-primary m-4" href="list.php">Voir mes cocktails</a>

<h1 class="text-center m-4">Rechercher un cocktail</h1>

<p class="text-center mb-3">Recherchez votre cocktail ci-dessus</p>

<form method="post" action="search.php" enctype="multipart/form-data">
    <div class="input-group justify-content-center">


        <input type="text" id="cocktail" name="cocktail" placeholder="Recherchez votre cocktail"/>

        <a class="btn btn-primary" href="search.php">Rechercher</a>


        </button>

    </div>



<?php include __DIR__ . '/../exam-php/component/footer.php'; ?>
