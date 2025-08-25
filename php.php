<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire</title>
</head>
<body>
    <div class="formulaire">
        <form action="php.php" method="POST">
            <div >
                <h1> Inscriptions </h1>
            </div>
        <div class="listes">
            <label for="Nom"> Nom</label>
        <input type="text" id="Nom" name="Nom" require="veiilez saisir votre nom">
        <label for="Prenom"> Prenom</label>
        <input type="text" id="Prenom" name="Prenom" require="veiilez saisir votre Prenom">
        <label for="Anne_naissance"> Anne de naissance</label>
        <input type="date" id="Anne_naissance" name="Anne_naissance" require="veiilez saisir votre anne de naissance">
        <label for="Lieu_naissance"> Nom</label>
        <input type="text" id="Lieu_naissance" name="Lieu_naissance" require="veiilez saisir votre lieu de naissance">
        </div>
        </form>

    </div>
</body>
</html>