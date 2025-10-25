
<?php
include "db.php";

$result = $conn->query("SELECT * FROM products");
?>
<!DOCTYPE html>
<html>
<head>
  <title>⚡Arte-Digital</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    
    <h1 class ="letrah1" >⚡Arte-Digital</h1>
    <nav>
      <a href="index.php">Productos</a>
      <a href="productos#">Ofertas</a>
      <a href="contacto#">Blog AD
      </a>
      <a href="contacto#">Contacto</a>
    </nav>
  </header>
  <img src="logoadd.png"  width="70" alt="logo">

<div class="caja busqueda">
    <form action="/search" method="get">
        
        <input type="text" name="query" class="search-input" placeholder="Buscar productos">
        <button type="submit" class="search-button">
            Buscar
        </button>
    </form>
</div>

  <main>
    <center>
    <h2> Nuestros productos</h2></center>
    <div class="productos">
      <?php while($row = $result->fetch_assoc()): ?>
        <div class="producto">
          <img src="<?= $row['imagen'] ?>" alt="<?= $row['nombre'] ?>">
          <h3><?= $row['nombre'] ?></h3>
          <p>$<?= $row['precio'] ?></p>
          <a href="personalizar.php?id=<?= $row['id'] ?>">Personalizar</a>
         
        </div>
      <?php endwhile; ?>
    </div>
  </main>
</body>
</html>
