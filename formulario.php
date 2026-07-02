<!DOCTYPE html>
<html lang="de">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Formulario do poder</title>
    </head>
    <body>
        <?php
            $status = $_GET["status"] ?? false;

            if($status !== false)
                echo "<p><b>Mensagem enviada com sucesso!</b></p>";
        ?>
        <form method="POST" action="gravar.php">
            <label for="texto">Texto:</label>
            <!-- <input type="text"> -->
            <textarea name="texto" id=""></textarea>
            <button>Enviar</button>
        </form>
    </body>
</html>