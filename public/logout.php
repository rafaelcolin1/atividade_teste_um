<?php

//aqui esta encerrando a secessão e saindo site
    session_start();
    session_destroy();
    header("Location: ../index.php");
    exit();

?>