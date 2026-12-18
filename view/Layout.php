<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title> Tema 6 · Login Logoff · Juan Miguel Dominguez </title>
        <link rel="stylesheet" href="webroot/css/ejercicios.css">
    </head>
    <body>
        <header>
            <div class="logo">
                <img src="webroot/images/logoProyectoTema5.png" alt="logo"/>
            </div>
            <h2><?php echo $aTituloLayout[$_SESSION['paginaEnCurso']];?></h2>
            <?php if ($_SESSION['paginaEnCurso']== 'inicioPublico'){?>
            <div class="idiomaDiv">
                <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="POST">
                    <select name="idioma" id="idioma" onchange="this.form.submit()">
                        <option value="es" <?php echo ($_COOKIE['cookieIdioma'] == 'es') ? 'selected' : ''; ?>>🇪🇸 Español</option>
                        <option value="en" <?php echo ($_COOKIE['cookieIdioma'] == 'en') ? 'selected' : ''; ?>>🇬🇧 English</option>
                        <option value="pt" <?php echo ($_COOKIE['cookieIdioma'] == 'pt') ? 'selected' : ''; ?>>🇵🇹 Português</option>
                    </select>
                </form>
            </div>
            <?php } ?>
        </header>

        <main>            
            <?php require_once $aVistas[$_SESSION['paginaEnCurso']];// Vista de la pagina en curso?>
        </main>

        <footer>
            <address>
                <p class="foo-txt">
                    © 2026 <span ><a class="miweb-link" href="../JDPDWESProyectoDWES/indexProyectoDWES.php" >Juan Miguel Dominguez</a></span> Todos los derechos reservados.
                    <a href="https://github.com/Juan-D07/JDPDWESLoginLogoff" target="_blank"> <img class="github" src="webroot/images/github.png"  alt="Github logo"/></a>
                </p>
            </address>
        </footer>

    </body>
</html>