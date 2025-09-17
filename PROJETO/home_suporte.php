<?php
session_start();

// ==============================
// VERIFICAÇÃO DE LOGIN DO SUPORTE
// ==============================
if (!isset($_SESSION['suporte_id'])) {
    header("Location: login_suporte.php");
    exit;
}

// Inclui o header após verificar a sessão
include "header.php";
?>

<style>
    body {
        background-color: #f4f4f4;
    }

    h1 {
        margin-top: 40px;
        margin-bottom: 30px;
        color: #333;
        text-align: center;
        font-weight: 600;
    }

    .dashboard-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        background: #fff;
        border-radius: 10px;
        padding: 20px;
        color: #333;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        transition: transform 0.2s, box-shadow 0.2s;
        height: 150px;
    }

    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    }

    .dashboard-icon {
        font-size: 2.5rem;
        color: #28a745;
        margin-bottom: 10px;
    }

    .dashboard-title {
        font-weight: 600;
        font-size: 1rem;
        text-align: center;
        margin: 0;
    }
</style>

<div class="container my-5">
    <h1>Bem-vindo, Suporte!</h1>

    <div class="row g-3 justify-content-center">

        <div class="col-6 col-md-4">
            <a href="chat_aberto.php" class="dashboard-card">
                <i class="bi bi-question-circle-fill dashboard-icon"></i>
                <p class="dashboard-title">Chat em Aberto</p>
            </a>
        </div>

        <div class="col-6 col-md-4">
            <a href="todas_duvidas.php" class="dashboard-card">
                <i class="bi bi-list-ul dashboard-icon"></i>
                <p class="dashboard-title">Todas as Dúvidas</p>
            </a>
        </div>

        <div class="col-6 col-md-4">
            <a href="minha_conta.php" class="dashboard-card">
                <i class="bi bi-person-fill dashboard-icon"></i>
                <p class="dashboard-title">Minha Conta</p>
            </a>
        </div>

        <div class="col-6 col-md-4">
            <a href="logout.php" class="dashboard-card">
                <i class="bi bi-box-arrow-right dashboard-icon"></i>
                <p class="dashboard-title">Sair</p>
            </a>
        </div>

    </div>
</div>
<?php