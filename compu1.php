<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Día de la semana</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #148275;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 50px;
      color: #333;
    }

    h1 {
      color: #d6336c;
      margin-bottom: 20px;
    }

    form {
      background: #0A8715;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(255, 105, 135, 0.3);
      text-align: center;
      width: 300px;
    }

    input[type="text"] {
      width: 80%;
      padding: 8px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    input[type="submit"] {
      background-color: #ff4d6d;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: background 0.3s;
    }

    input[type="submit"]:hover {
      background-color: #e63956;
    }

    .resultado {
      margin-top: 20px;
      font-size: 1.2em;
      color: #6b1b3f;
      font-weight: bold;
    }
  </style>
</head>
<body>

  <h1>Verificar Día de la Semana</h1>

  <form action="" method="get">
    Ingrese un número del 1 al 7: <br>
    <input type="text" name="dia" required>
    <br>
    <input type="submit" value="Verificar">
  </form>

  <?php
    if (isset($_GET['dia'])) {
      $dia = intval($_GET['dia']); // Asegura que sea número entero
      echo "<div class='resultado'>";
      switch ($dia) {
        case 1:
          echo "Domingo";
          break;
        case 2:
          echo "Lunes";
          break;
        case 3:
          echo "Martes";
          break;
        case 4:
          echo "Miércoles";
          break;
        case 5:
          echo "Jueves";
          break;
        case 6:
          echo "Viernes";
          break;
        case 7:
          echo "Sábado";
          break;
        default:
          echo "Número no válido. Ingresa del 1 al 7.";
          break;
      }
      echo "</div>";
    }
  ?>

</body>
</html>
