<?php
$conn = new mysqli("localhost", "root", "", "scrum_app");

if ($conn->connect_error) {
    die("Erreur connexion");
}

$etudiant_id = 1;

// Projets
$projets = [];
$res = $conn->query("SELECT * FROM projets WHERE etudiant_id = $etudiant_id");
while($row = $res->fetch_assoc()) {
    $projets[] = $row;
}

// Comptes rendus
$comptes = [];
$res = $conn->query("SELECT * FROM comptes_rendus WHERE etudiant_id = $etudiant_id");
while($row = $res->fetch_assoc()) {
    $comptes[] = $row;
}

// Notifications
$notifications = [];
$res = $conn->query("SELECT * FROM notifications WHERE etudiant_id = $etudiant_id");
while($row = $res->fetch_assoc()) {
    $notifications[] = $row;
}

// JSON
echo json_encode([
    "projets" => $projets,
    "comptes" => $comptes,
    "notifications" => $notifications
]);

$conn->close();
?>