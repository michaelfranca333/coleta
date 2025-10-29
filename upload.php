<?php
// Sistema de upload para Hostinger - Versão otimizada
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
    exit;
}

try {
    // Criar pastas se não existirem
    if (!is_dir('uploads')) mkdir('uploads', 0777, true);
    if (!is_dir('leads')) mkdir('leads', 0777, true);
    if (!is_dir('logs')) mkdir('logs', 0777, true);
    
    // Coletar dados
    $nome = $_POST['nome'] ?? '';
    $telefone = $_POST['telefone'] ?? '';
    $email = $_POST['email'] ?? '';
    $cidade = $_POST['cidade'] ?? '';
    $resposta_internet = $_POST['resposta_internet'] ?? '';
    $resposta_disponibilidade = $_POST['resposta_disponibilidade'] ?? '';
    
    // Validações básicas
    if (empty($nome) || empty($email) || empty($telefone)) {
        throw new Exception('Dados obrigatórios não preenchidos');
    }
    
    // Gerar ID único
    $leadId = 'lead_' . date('YmdHis') . '_' . rand(1000, 9999);
    
    // Criar pasta do lead
    $leadFolder = "uploads/$leadId/";
    if (!is_dir($leadFolder)) {
        mkdir($leadFolder, 0777, true);
    }
    
    // Processar uploads
    $uploadedFiles = [];
    $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'application/pdf'];
    $maxSize = 5 * 1024 * 1024; // 5MB
    
    // Documento 1
    if (isset($_FILES['documento1']) && $_FILES['documento1']['error'] === 0) {
        $file = $_FILES['documento1'];
        
        if (in_array($file['type'], $allowedTypes) && $file['size'] <= $maxSize) {
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $fileName = $leadId . '_doc1_' . time() . '.' . $ext;
            $filePath = $leadFolder . $fileName;
            
            if (move_uploaded_file($file['tmp_name'], $filePath)) {
                $uploadedFiles['documento1'] = [
                    'nome_original' => $file['name'],
                    'nome_salvo' => $fileName,
                    'caminho' => $filePath,
                    'tamanho' => $file['size']
                ];
            }
        }
    }
    
    // Documento 2
    if (isset($_FILES['documento2']) && $_FILES['documento2']['error'] === 0) {
        $file = $_FILES['documento2'];
        
        if (in_array($file['type'], $allowedTypes) && $file['size'] <= $maxSize) {
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $fileName = $leadId . '_doc2_' . time() . '.' . $ext;
            $filePath = $leadFolder . $fileName;
            
            if (move_uploaded_file($file['tmp_name'], $filePath)) {
                $uploadedFiles['documento2'] = [
                    'nome_original' => $file['name'],
                    'nome_salvo' => $fileName,
                    'caminho' => $filePath,
                    'tamanho' => $file['size']
                ];
            }
        }
    }
    
    // Dados do lead
    $leadData = [
        'lead_id' => $leadId,
        'nome' => $nome,
        'telefone' => $telefone,
        'email' => $email,
        'cidade' => $cidade,
        'resposta_internet' => $resposta_internet,
        'resposta_disponibilidade' => $resposta_disponibilidade,
        'arquivos' => $uploadedFiles,
        'total_arquivos' => count($uploadedFiles),
        'timestamp' => date('Y-m-d H:i:s'),
        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
    ];
    
    // Salvar JSON
    file_put_contents("leads/$leadId.json", json_encode($leadData, JSON_PRETTY_PRINT));
    
    // Salvar CSV
    $csvFile = 'leads/leads.csv';
    $isNewFile = !file_exists($csvFile);
    
    $fp = fopen($csvFile, 'a');
    
    if ($isNewFile) {
        fputcsv($fp, ['Lead ID', 'Nome', 'Email', 'Telefone', 'Cidade', 'Internet', 'Disponível', 'Arquivos', 'Data/Hora', 'IP']);
    }
    
    fputcsv($fp, [
        $leadId, $nome, $email, $telefone, $cidade, 
        $resposta_internet, $resposta_disponibilidade, 
        count($uploadedFiles), date('Y-m-d H:i:s'), $_SERVER['REMOTE_ADDR'] ?? 'unknown'
    ]);
    
    fclose($fp);
    
    // Log
    $logMsg = date('Y-m-d H:i:s') . " - Novo lead: $nome ($email) - ID: $leadId - Arquivos: " . count($uploadedFiles) . "\n";
    file_put_contents('logs/activity.log', $logMsg, FILE_APPEND);
    
    // Resposta de sucesso
    echo json_encode([
        'success' => true,
        'message' => 'Lead cadastrado com sucesso!',
        'lead_id' => $leadId,
        'arquivos_salvos' => count($uploadedFiles),
        'pasta_criada' => $leadFolder,
        'arquivos_detalhes' => $uploadedFiles
    ]);
    
} catch (Exception $e) {
    // Log do erro
    $errorMsg = date('Y-m-d H:i:s') . " - ERRO: " . $e->getMessage() . "\n";
    file_put_contents('logs/error.log', $errorMsg, FILE_APPEND);
    
    echo json_encode([
        'success' => false,
        'message' => 'Erro: ' . $e->getMessage()
    ]);
}
?>