<?php
// Connexion à la base de données
$host = 'localhost';
$dbname = 'tanwalbougou';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupérer les données du formulaire
    $nom = $_POST['nom'] ?? '';
    $prenom = $_POST['prenom'] ?? '';
    $age = $_POST['age'] ?? '';
    $numero = $_POST['numero'] ?? '';
    $motivation = $_POST['motivation'] ?? '';

    // Préparer la requête SQL
    $stmt = $pdo->prepare("INSERT INTO motivation1 (nom, prenom, age, numero, motivation) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$nom, $prenom, $age, $numero, $motivation]);

    // Message de succès
    echo "<h2>Données enregistrées avec succès !</h2>";
    echo "<a href='index.html'>← Retour au formulaire</a>";
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>
