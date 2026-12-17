<style>
    .current_page_item
    {
        display: inline-block;
        margin-left: 0.50em;
        padding: 1em 1.5em;
        letter-spacing: 0.20em;
        text-decoration: none;
        font-size: 0.60em;
        font-weight: 600;
        text-transform: uppercase;
        outline: 0;
        color: #3C3C3C;
        border: 1px solid #3C3C3C;
        border-radius: 4px;
        background-color: white;
    }

    .nav
    {
        border: 1px solid #3C3C3C;
        background-color: purple;
        display: inline-block;
        margin-left: 0.50em;
        padding: 1em 1.5em;
        letter-spacing: 0.05em;
        text-decoration: none;
        font-size: 0.60em;
        font-weight: 600;
        text-transform: uppercase;
        outline: 0;
        color: white;
        border: 1px solid white;
        border-radius: 4px;

    }
</style>

<div align="center" >
    <br>
    <?php
    $username = $_SESSION['username'];

    if ($_SESSION !== NULL) {
        ?>
        <h1><a href='utente.php' <?= strpos($_SERVER["REQUEST_URI"], "utente.php") ? "class='nav'" : "class='current_page_item'"; ?>>UTENTE</a>
            <?php
            if ($username !== 'tecnico') {
                ?>
                <a href='timbro.php'  <?= strpos($_SERVER["REQUEST_URI"], "timbro.php") ? "class='nav'" : "class='current_page_item'"; ?>>TIMBRO PRESENZA</a>
                <?php } else {
                ?>
                <a href='personale.php'  <?= strpos($_SERVER["REQUEST_URI"], "personale.php") ? "class='nav'" : "class='current_page_item'"; ?>>PERSONALE</a>
                <a href='registrazione.php'  <?= strpos($_SERVER["REQUEST_URI"], "registrazione.php") ? "class='nav'" : "class='current_page_item'"; ?>>INSERIMENTO PERSONALE</a>
                <a href='timbri_di_tutti.php' <?= strpos($_SERVER["REQUEST_URI"], "timbri_di_tutti.php") ? "class='nav'" : "class='current_page_item'"; ?>>TIMBRI</a>
                <?php }
            ?>
            <a href='logout.php'<?= strpos($_SERVER["REQUEST_URI"], "logout.php") ? "class='nav'" : "class='current_page_item'"; ?>>LOGOUT</a></h1><br>
        <?php
    }
    ?>
</div>