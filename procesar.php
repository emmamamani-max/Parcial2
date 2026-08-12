<?php
$nombre = $_POST["nombre"] ?? "";
$correo = $_POST["correo"] ?? "";
$consulta = $_POST["consulta"] ?? "";

$servicios = [
    "Examen de vista - Bs 50",
    "Armazón clásico - Bs 180",
    "Lentes de sol - Bs 120"
];

echo "<!DOCTYPE html>";
echo "<html lang='es'>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
echo "<title>Óptica Mirasol</title>";
echo "<link rel='stylesheet' href='style.css'>";
echo "</head>";
echo "<body>";

echo "<main class='resultado'>";
echo "<h1>Cita reservada en Óptica Mirasol</h1>";

echo "<p><strong>Nombre completo:</strong> " . htmlspecialchars($nombre, ENT_QUOTES, "UTF-8") . "</p>";
echo "<p><strong>Correo electrónico:</strong> " . htmlspecialchars($correo, ENT_QUOTES, "UTF-8") . "</p>";
echo "<p><strong>Consulta:</strong> " . htmlspecialchars($consulta, ENT_QUOTES, "UTF-8") . "</p>";

echo "<h2>Servicios de la óptica</h2>";
echo "<ul>";

foreach ($servicios as $servicio) {
    echo "<li>" . htmlspecialchars($servicio, ENT_QUOTES, "UTF-8") . "</li>";
}

echo "</ul>";

echo "<p><strong>Te atiende Emma Mamani.</strong></p>";
echo "</main>";

echo "</body>";
echo "</html>";
?>
