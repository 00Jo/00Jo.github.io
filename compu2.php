<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Día de la semana</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f0f4f8;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 50px;
      color: #222;
    }

    h1 {
      color: #003366;
      margin-bottom: 20px;
    }

    form {
      background: #ffffff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 20px rgba(0, 51, 102, 0.2);
      text-align: center;
      width: 320px;
    }

    input[type="text"] {
      width: 80%;
      padding: 10px;
      margin: 12px 0;
      border: 1px solid #bbb;
      border-radius: 5px;
      font-size: 1em;
    }

    input[type="submit"] {
      background-color: #005b96;
      color: white;
      padding: 10px 25px;
      border: none;
      border-radius: 8px;
      font-size: 1em;
      cursor: pointer;
      transition: background 0.3s;
    }

    input[type="submit"]:hover {
      background-color: #003f6b;
    }

    .resultado {
      margin-top: 25px;
      font-size: 1.2em;
      color: #003366;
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
      $dia = intval($_GET['dia']);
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
