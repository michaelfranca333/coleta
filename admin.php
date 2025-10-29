<?php
// Painel administrativo para visualizar leads
session_start();

// Senha simples para acesso (MUDE ESTA SENHA!)
$admin_password = 'admin123'; // ⚠️ ALTERE ESTA SENHA!

// Verificar login
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    if (isset($_POST['password']) && $_POST['password'] === $admin_password) {
        $_SESSION['admin_logged'] = true;
    } else {
        // Mostrar formulário de login
        ?>
        <!DOCTYPE html>
        <html lang="pt-BR">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Admin - Funil de Leads</title>
            <style>
                body { font-family: Arial, sans-serif; background: #f5f5f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
                .login-box { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
                input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; }
                button { width: 100%; padding: 12px; background: #007cba; color: white; border: none; border-radius: 5px; cursor: pointer; }
                button:hover { background: #005a87; }
            </style>
        </head>
        <body>
            <div class="login-box">
                <h2>🔐 Acesso Administrativo</h2>
                <form method="POST">
                    <input type="password" name="password" placeholder="Digite a senha" required>
                    <button type="submit">Entrar</button>
                </form>
            </div>
        </body>
        </html>
        <?php
        exit;
    }
}

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

// Função para formatar tamanho de arquivo
function formatBytes($size, $precision = 2) {
    $units = array('B', 'KB', 'MB', 'GB');
    for ($i = 0; $size > 1024 && $i < count($units) - 1; $i++) {
        $size /= 1024;
    }
    return round($size, $precision) . ' ' . $units[$i];
}

// Função para listar leads
function getLeads() {
    $leadsDir = 'leads/';
    $leads = [];
    
    if (is_dir($leadsDir)) {
        $files = glob($leadsDir . '*.json');
        foreach ($files as $file) {
            $content = file_get_contents($file);
            $leadData = json_decode($content, true);
            if ($leadData) {
                $leads[] = $leadData;
            }
        }
    }
    
    // Ordenar por data mais recente
    usort($leads, function($a, $b) {
        return strtotime($b['timestamp']) - strtotime($a['timestamp']);
    });
    
    return $leads;
}

// Ação para download de arquivo
if (isset($_GET['download'])) {
    $filePath = $_GET['download'];
    
    // Verificação de segurança - só permite arquivos da pasta uploads
    if (strpos($filePath, 'uploads/') === 0 && file_exists($filePath)) {
        $fileName = basename($filePath);
        
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $fileName . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($filePath));
        
        readfile($filePath);
        exit;
    } else {
        die('Arquivo não encontrado ou acesso negado.');
    }
}

// Ação para deletar lead
if (isset($_GET['delete_lead'])) {
    $leadId = $_GET['delete_lead'];
    
    // Deletar arquivo JSON
    $jsonFile = "leads/{$leadId}.json";
    if (file_exists($jsonFile)) {
        unlink($jsonFile);
    }
    
    // Deletar pasta de uploads do lead
    $uploadFolder = "uploads/{$leadId}/";
    if (is_dir($uploadFolder)) {
        $files = glob($uploadFolder . '*');
        foreach ($files as $file) {
            unlink($file);
        }
        rmdir($uploadFolder);
    }
    
    header('Location: admin.php?deleted=1');
    exit;
}

$leads = getLeads();
$totalLeads = count($leads);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo - Leads</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f8f9fa; color: #333; }
        
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px 0; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { font-size: 1.8rem; }
        .logout-btn { background: rgba(255,255,255,0.2); color: white; padding: 8px 16px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; }
        .logout-btn:hover { background: rgba(255,255,255,0.3); }
        
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center; }
        .stat-number { font-size: 2rem; font-weight: bold; color: #667eea; }
        .stat-label { color: #666; margin-top: 5px; }
        
        .leads-table { background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow: hidden; }
        .table-header { background: #667eea; color: white; padding: 15px 20px; font-weight: bold; }
        
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; font-weight: 600; }
        tr:hover { background: #f8f9fa; }
        
        .lead-name { font-weight: 600; color: #333; }
        .lead-email { color: #666; font-size: 0.9rem; }
        .lead-phone { color: #666; }
        .lead-date { font-size: 0.9rem; color: #666; }
        
        .file-link { display: inline-block; background: #28a745; color: white; padding: 4px 8px; border-radius: 4px; text-decoration: none; font-size: 0.8rem; margin: 2px; }
        .file-link:hover { background: #218838; }
        
        .delete-btn { background: #dc3545; color: white; padding: 4px 8px; border: none; border-radius: 4px; cursor: pointer; font-size: 0.8rem; }
        .delete-btn:hover { background: #c82333; }
        
        .no-leads { text-align: center; padding: 40px; color: #666; }
        
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        
        @media (max-width: 768px) {
            .container { padding: 10px; }
            table { font-size: 0.9rem; }
            th, td { padding: 8px 4px; }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <h1>📊 Painel de Leads</h1>
            <a href="?logout=1" class="logout-btn">🚪 Sair</a>
        </div>
    </div>
    
    <div class="container">
        <?php if (isset($_GET['deleted'])): ?>
            <div class="alert alert-success">✅ Lead deletado com sucesso!</div>
        <?php endif; ?>
        
        <div class="stats">
            <div class="stat-card">
                <div class="stat-number"><?php echo $totalLeads; ?></div>
                <div class="stat-label">Total de Leads</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo count(array_filter($leads, function($l) { return $l['total_arquivos'] > 0; })); ?></div>
                <div class="stat-label">Com Documentos</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo date('d/m/Y'); ?></div>
                <div class="stat-label">Hoje</div>
            </div>
        </div>
        
        <div class="leads-table">
            <div class="table-header">
                📋 Lista de Leads Cadastrados
            </div>
            
            <?php if (empty($leads)): ?>
                <div class="no-leads">
                    <h3>Nenhum lead cadastrado ainda</h3>
                    <p>Os leads aparecerão aqui conforme forem se inscrevendo no funil.</p>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>👤 Lead</th>
                            <th>📞 Contato</th>
                            <th>📍 Cidade</th>
                            <th>✅ Respostas</th>
                            <th>📎 Arquivos</th>
                            <th>📅 Data</th>
                            <th>🔧 Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($leads as $lead): ?>
                            <tr>
                                <td>
                                    <div class="lead-name"><?php echo htmlspecialchars($lead['nome']); ?></div>
                                    <div class="lead-email"><?php echo htmlspecialchars($lead['email']); ?></div>
                                </td>
                                <td class="lead-phone"><?php echo htmlspecialchars($lead['telefone']); ?></td>
                                <td><?php echo htmlspecialchars($lead['cidade']); ?></td>
                                <td>
                                    Internet: <?php echo $lead['resposta_internet'] === 'sim' ? '✅' : '❌'; ?><br>
                                    Disponível: <?php echo $lead['resposta_disponibilidade'] === 'sim' ? '✅' : '❌'; ?>
                                </td>
                                <td>
                                    <?php if (isset($lead['arquivos']) && !empty($lead['arquivos'])): ?>
                                        <?php foreach ($lead['arquivos'] as $tipo => $arquivo): ?>
                                            <a href="?download=<?php echo urlencode($arquivo['caminho']); ?>" class="file-link">
                                                📄 <?php echo $tipo === 'documento1' ? 'RG/CNH' : 'Comprovante'; ?>
                                                (<?php echo formatBytes($arquivo['tamanho']); ?>)
                                            </a><br>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <span style="color: #999;">Sem arquivos</span>
                                    <?php endif; ?>
                                </td>
                                <td class="lead-date">
                                    <?php echo date('d/m/Y H:i', strtotime($lead['timestamp'])); ?><br>
                                    <small>IP: <?php echo htmlspecialchars($lead['ip']); ?></small>
                                </td>
                                <td>
                                    <button class="delete-btn" onclick="if(confirm('Tem certeza que deseja deletar este lead?')) window.location.href='?delete_lead=<?php echo urlencode($lead['lead_id']); ?>'">
                                        🗑️ Deletar
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        // Auto-refresh a cada 30 segundos
        setTimeout(function() {
            window.location.reload();
        }, 30000);
        
        // Mostrar notificação de novos leads
        if (<?php echo $totalLeads; ?> > 0) {
            document.title = '(<?php echo $totalLeads; ?>) Painel de Leads';
        }
    </script>
</body>
</html>