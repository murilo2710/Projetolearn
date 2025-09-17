<?php
    function conecta_db(){
       
        $DB_NAME = "learnhub_ep";
        $USER = "root";
        $PASS = "";
        $SERVER = "localhost";
        $PORT = "3306";
        $CONEXAO = new mysqli($SERVER, $USER, $PASS, $DB_NAME);

        return $CONEXAO;
    }


?>