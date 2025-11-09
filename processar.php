<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Processar upload da foto
    $fotoPath = null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $fotoName = uniqid() . '_' . basename($_FILES['foto']['name']);
        $fotoPath = $uploadDir . $fotoName;
        
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $fotoPath)) {
            // Foto salva com sucesso
        }
    }
    
    // Armazenar dados na sessão
    $_SESSION['dados_curriculo'] = [
        'dados_pessoais' => [
            'nome' => htmlspecialchars($_POST['nome']),
            'email' => htmlspecialchars($_POST['email']),
            'telefone' => htmlspecialchars($_POST['telefone']),
            'endereco' => htmlspecialchars($_POST['endereco']),
            'linkedin' => htmlspecialchars($_POST['linkedin']),
            'foto' => $fotoPath
        ],
        'objetivo' => htmlspecialchars($_POST['objetivo']),
        'formacoes' => $_POST['formacao'] ?? [],
        'experiencias' => $_POST['experiencia'] ?? [],
        'habilidades' => $_POST['habilidade'] ?? [],
        'idiomas' => $_POST['idioma'] ?? []
    ];
    
    // Redirecionar para visualização
    header('Location: visualizar_curriculo.php');
    exit;
} else {
    header('Location: index.php');
    exit;
}
?>