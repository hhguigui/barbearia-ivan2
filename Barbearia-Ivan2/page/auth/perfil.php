<?php
// ============================================================
// INICIAR SESSÃO E VERIFICAR LOGIN (incluir no topo da página)
// ============================================================
session_start();

// Verificar se está logado (ajustar conforme seu sistema de login)
// if (!isset($_SESSION['id_cliente'])) {
//     header("Location: login.php");
//     exit;
// }

// ============================================================
// CONEXÃO COM BANCO DE DADOS (ajustar conforme seu banco)
// ============================================================
/*
$host = 'localhost';
$dbname = 'barbearia_db';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro ao conectar: " . $e->getMessage());
}
*/

// ============================================================
// BUSCAR DADOS DO CLIENTE (exemplo de consulta)
// ============================================================
/*
$id_cliente = $_SESSION['id_cliente'];

$stmt = $pdo->prepare("SELECT * FROM clientes WHERE id = ?");
$stmt->execute([$id_cliente]);
$cliente = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$cliente) {
    header("Location: login.php");
    exit;
}
*/

// ============================================================
// DEFINIR VARIÁVEIS PARA O TEMPLATE (dados do cliente)
// ============================================================
$cliente = [
    'id' => 1,
    'nome' => 'João Silva',
    'email' => 'joao.silva@email.com',
    'telefone' => '(11) 98765-4321',
    'data_nascimento' => '1990-08-15',
    'endereco' => 'Rua das Flores, 123 - São Paulo, SP',
    'foto' => '' // caminho da foto no banco ou vazio para padrão
];

// ============================================================
// Processar atualização do perfil (POST)
// ============================================================
/*
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'atualizar_perfil') {
    
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $telefone = trim($_POST['telefone']);
    $data_nascimento = trim($_POST['data_nascimento']);
    $endereco = trim($_POST['endereco']);
    
    // Validações here
    
    // Atualizar no banco
    $stmt = $pdo->prepare("UPDATE clientes SET nome = ?, email = ?, telefone = ?, data_nascimento = ?, endereco = ? WHERE id = ?");
    $stmt->execute([$nome, $email, $telefone, $data_nascimento, $endereco, $id_cliente]);
    
    // Atualizar variáveis para exibir
    $cliente['nome'] = $nome;
    $cliente['email'] = $email;
    $cliente['telefone'] = $telefone;
    $cliente['data_nascimento'] = $data_nascimento;
    $cliente['endereco'] = $endereco;
    
    $mensagem_sucesso = "Perfil atualizado com sucesso!";
}
*/

/*
// Buscar histórico de agendamentos do cliente
$stmt = $pdo->prepare("SELECT * FROM agendamentos WHERE id_cliente = ? ORDER BY data_agendamento DESC");
$stmt->execute([$id_cliente]);
$agendamentos = $stmt->fetchAll(PDO::FETCH_ASSOC);
*/

$agendamentos = [
    [
        'id' => 1,
        'servico' => 'Corte Masculino',
        'data' => '2024-05-10',
        'horario' => '14:30',
        'status' => 'concluido'
    ],
    [
        'id' => 2,
        'servico' => 'Aparar Barba',
        'data' => '2024-04-20',
        'horario' => '11:00',
        'status' => 'cancelado'
    ],
    [
        'id' => 3,
        'servico' => 'Design de Sobrancelhas',
        'data' => '2024-03-28',
        'horario' => '16:00',
        'status' => 'concluido'
    ]
];

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Perfil do Cliente - Barbearia Ivan</title>
  
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .profile-card {
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 2px 15px rgba(0,0,0,0.1);
      padding: 30px;
      max-width: 800px;
      margin: 40px auto;
    }
    .profile-img {
      width: 140px;
      height: 140px;
      object-fit: cover;
      border-radius: 50%;
      border: 4px solid #dc3545;
    }
    .profile-name {
      font-weight: 700;
      font-size: 1.8rem;
      margin-top: 15px;
      color: #343a40;
    }
    .profile-email {
      font-size: 1rem;
      color: #6c757d;
    }
    .section-title {
      color: #dc3545;
      margin-bottom: 25px;
      font-weight: 700;
      border-bottom: 3px solid #dc3545;
      display: inline-block;
      padding-bottom: 5px;
    }
    .info-label {
      font-weight: 600;
      color: #495057;
    }
    .info-value {
      color: #6c757d;
    }
    .btn-edit {
      border-radius: 30px;
      padding: 8px 22px;
    }
    .badge-concluido {
      background-color: #dc3545;
    }
    .badge-cancelado {
      background-color: #ffc107;
      color: #000;
    }
    .badge-pendente {
      background-color: #0d6efd;
    }
    .alert-success {
      background-color: #d4edda;
      border-color: #c3e6cb;
      color: #155724;
    }
    /* Loading spinner */
    .loading {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.5);
      z-index: 9999;
      justify-content: center;
      align-items: center;
    }
    .spinner {
      width: 50px;
      height: 50px;
      border: 5px solid #f3f3f3;
      border-top: 5px solid #dc3545;
      border-radius: 50%;
      animation: spin 1s linear infinite;
    }
    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
  </style>
</head>
<body>

<div class="loading" id="loading">
  <div class="spinner"></div>
</div>

<div class="container">
  
  <!-- Mensagem de sucesso -->
  <?php if (isset($mensagem_sucesso)): ?>
  <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
    <?= $mensagem_sucesso ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
  </div>
  <?php endif; ?>

  <div class="profile-card">
    <!-- Foto e Informações Principais -->
    <div class="d-flex align-items-center gap-4 mb-4 flex-wrap justify-content-center">
      <!-- Foto do cliente (ou imagem padrão) -->
      <?php 
      $fotoUrl = !empty($cliente['foto']) ? $cliente['foto'] : 'https://cdn-icons-png.flaticon.com/512/2922/2922510.png';
      ?>
      <img src="<?= $fotoUrl ?>" alt="Foto do Cliente" class="profile-img" id="client-photo" />
      
      <div class="text-center text-md-start">
        <h1 class="profile-name" id="client-name"><?= htmlspecialchars($cliente['nome']) ?></h1>
        <p class="profile-email" id="client-email"><?= htmlspecialchars($cliente['email']) ?></p>
        <button class="btn btn-danger btn-edit mt-2" id="btnEditProfile">Editar Perfil</button>
        <a href="logout.php" class="btn btn-outline-secondary btn-edit mt-2 ms-2">Sair</a>
      </div>
    </div>

    <!-- Informações Pessoais -->
    <section class="mb-5">
      <h3 class="section-title">Informações Pessoais</h3>
      <div class="row mb-3">
        <div class="col-md-6 col-12 mb-3">
          <p class="mb-1"><span class="info-label">Telefone:</span></p>
          <p class="info-value" id="client-phone"><?= htmlspecialchars($cliente['telefone']) ?></p>
        </div>
        <div class="col-md-6 col-12 mb-3">
          <p class="mb-1"><span class="info-label">Data de Nascimento:</span></p>
          <?php 
          $dataBr = '';
          if (!empty($cliente['data_nascimento'])) {
            $dt = new DateTime($cliente['data_nascimento']);
            $dataBr = $dt->format('d/m/Y');
          }
          ?>
          <p class="info-value" id="client-birthdate"><?= htmlspecialchars($dataBr) ?></p>
        </div>
      </div>
      <div class="mb-3">
        <p class="mb-1"><span class="info-label">Endereço:</span></p>
        <p class="info-value" id="client-address"><?= htmlspecialchars($cliente['endereco']) ?></p>
      </div>
      <!-- Campos hidden para uso no JavaScript -->
      <input type="hidden" id="client-id" value="<?= $cliente['id'] ?>" />
      <input type="hidden" id="client-birthdate-iso" value="<?= $cliente['data_nascimento'] ?>" />
    </section>

    <!-- Histórico de Agendamentos -->
    <section>
      <h3 class="section-title">Histórico de Agendamentos</h3>
      
      <?php if (empty($agendamentos)): ?>
      <p class="text-muted">Nenhum agendamento encontrado.</p>
      <?php else: ?>
      <div class="table-responsive">
        <table class="table table-hover">
          <thead class="table-light">
            <tr>
              <th>Serviço</th>
              <th>Data</th>
              <th>Horário</th>
              <th>Status</th>
              <th>Ação</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($agendamentos as $agendamento): ?>
            <tr>
              <td><?= htmlspecialchars($agendamento['servico']) ?></td>
              <?php 
              $dataFormatada = '';
              if (!empty($agendamento['data'])) {
                $dt = new DateTime($agendamento['data']);
                $dataFormatada = $dt->format('d/m/Y');
              }
              ?>
              <td><?= $dataFormatada ?></td>
              <td><?= htmlspecialchars($agendamento['horario']) ?></td>
              <td>
                <?php 
                $badgeClass = match($agendamento['status']) {
                  'concluido' => 'badge-concluido',
                  'cancelado' => 'badge-cancelado',
                  'pendente' => 'badge-pendente',
                  default => 'bg-secondary'
                };
                $statusLabel = match($agendamento['status']) {
                  'concluido' => 'Concluído',
                  'cancelado' => 'Cancelado',
                  'pendente' => 'Pendente',
                  default => ucfirst($agendamento['status'])
                };
                ?>
                <span class="badge <?= $badgeClass ?>"><?= $statusLabel ?></span>
              </td>
              <td>
                <?php if ($agendamento['status'] === 'pendente'): ?>
                <button class="btn btn-sm btn-outline-danger" onclick="cancelarAgendamento(<?= $agendamento['id'] ?>)">Cancelar</button>
                <?php elseif ($agendamento['status'] === 'concluido'): ?>
                <a href="servicos.php?servico=<?= urlencode($agendamento['servico']) ?>" class="btn btn-sm btn-outline-primary">Agendar Novamente</a>
                <?php else: ?>
                <span class="text-muted">-</span>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>
      
    </section>
  </div>
</div>

<!-- Modal Editar Perfil -->
<div class="modal fade" id="modalEditProfile" tabindex="-1" aria-labelledby="modalEditProfileLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" id="formEditProfile">
      <div class="modal-header">
        <h5 class="modal-title" id="modalEditProfileLabel">Editar Perfil</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="acao" value="atualizar_perfil" />
        
        <div class="mb-3">
          <label for="inputName" class="form-label">Nome Completo</label>
          <input type="text" class="form-control" id="inputName" name="nome" required />
        </div>
        
        <div class="mb-3">
          <label for="inputEmail" class="form-label">Email</label>
          <input type="email" class="form-control" id="inputEmail" name="email" required />
        </div>
        
        <div class="mb-3">
          <label for="inputPhone" class="form-label">Telefone</label>
          <input type="tel" class="form-control" id="inputPhone" name="telefone" placeholder="(11) 98765-4321" required />
        </div>
        
        <div class="mb-3">
          <label for="inputBirthdate" class="form-label">Data de Nascimento</label>
          <input type="date" class="form-control" id="inputBirthdate" name="data_nascimento" required />
        </div>
        
        <div class="mb-3">
          <label for="inputAddress" class="form-label">Endereço</label>
          <textarea class="form-control" id="inputAddress" name="endereco" rows="2" required></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-danger" id="btnSalvar">Salvar</button>
      </div>
    </form>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// ============================================================
// JavaScript Preparado para Integração PHP
// ============================================================

document.addEventListener('DOMContentLoaded', function() {
  
  // Elementos do DOM
  const btnEditProfile = document.getElementById('btnEditProfile');
  const modalEditProfile = new bootstrap.Modal(document.getElementById('modalEditProfile'));
  const formEditProfile = document.getElementById('formEditProfile');
  const loading = document.getElementById('loading');
  
  // Campos de exibição
  const clientName = document.getElementById('client-name');
  const clientEmail = document.getElementById('client-email');
  const clientPhone = document.getElementById('client-phone');
  const clientBirthdate = document.getElementById('client-birthdate');
  const clientBirthdateIso = document.getElementById('client-birthdate-iso');
  const clientAddress = document.getElementById('client-address');
  
  // Campos do formulário
  const inputName = document.getElementById('inputName');
  const inputEmail = document.getElementById('inputEmail');
  const inputPhone = document.getElementById('inputPhone');
  const inputBirthdate = document.getElementById('inputBirthdate');
  const inputAddress = document.getElementById('inputAddress'); }