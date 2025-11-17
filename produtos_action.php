<?php
// produtos_action.php
require 'conexao.php';

// ADICIONADO: Inicializa a conexão MySQLi para uso em todas as ações
$mysqli = Database::getInstance()->getConnection();

// função para upload simples
function tratarUpload($file) {
    if (!isset($file) || $file['error'] == UPLOAD_ERR_NO_FILE) return null;
    if ($file['error'] !== UPLOAD_ERR_OK) return null;

    $allowed = ['image/jpeg' => '.jpg', 'image/png' => '.png'];
    if (!isset($allowed[$file['type']])) return null;

    $ext = $allowed[$file['type']];
    $nome = bin2hex(random_bytes(8)) . $ext;
    $dst = __DIR__ . '/uploads/' . $nome;
    if (move_uploaded_file($file['tmp_name'], $dst)) {
        return $nome;
    }
    return null;
}

$action = $_GET['action'] ?? '';

if ($action === 'create') {
    $nome = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $preco = (float)($_POST['preco'] ?? 0);
    $estoque = (int)($_POST['estoque'] ?? 0);
    $categoria_id = $_POST['categoria_id'] ?: null;

    // validação básica no servidor
    if ($nome === '' || $preco < 0) {
        header('Location: produto_add.php?error=1');
        exit;
    }

    $img = tratarUpload($_FILES['imagem'] ?? null);

    $stmt = $mysqli->prepare("INSERT INTO produtos (nome, descricao, preco, estoque, categoria_id, imagem) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param('ssdiis', $nome, $descricao, $preco, $estoque, $categoria_id, $img);
    if ($stmt->execute()) {
        header('Location: admin.php?msg=created');
    } else {
        header('Location: produto_add.php?error=1');
    }
    exit;
}

if ($action === 'update') {
    $id = (int)($_POST['id'] ?? 0);
    $nome = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $preco = (float)($_POST['preco'] ?? 0);
    $estoque = (int)($_POST['estoque'] ?? 0);
    $categoria_id = $_POST['categoria_id'] ?: null;

    if (!$id || $nome === '') {
        header('Location: admin.php?error=1');
        exit;
    }

    // verifica imagem nova
    $imgNova = tratarUpload($_FILES['imagem'] ?? null);

    if ($imgNova) {
        // buscar imagem antiga e apagar
        $q = $mysqli->prepare("SELECT imagem FROM produtos WHERE id = ?");
        $q->bind_param('i', $id);
        $q->execute();
        $r = $q->get_result()->fetch_assoc();
        if ($r && $r['imagem'] && file_exists('uploads/'.$r['imagem'])) {
            @unlink('uploads/'.$r['imagem']);
        }

        $stmt = $mysqli->prepare("UPDATE produtos SET nome=?, descricao=?, preco=?, estoque=?, categoria_id=?, imagem=? WHERE id=?");
        $stmt->bind_param('ssdiisi', $nome, $descricao, $preco, $estoque, $categoria_id, $imgNova, $id);
    } else {
        $stmt = $mysqli->prepare("UPDATE produtos SET nome=?, descricao=?, preco=?, estoque=?, categoria_id=? WHERE id=?");
        $stmt->bind_param('ssdiii', $nome, $descricao, $preco, $estoque, $categoria_id, $id);
    }

    if ($stmt->execute()) {
        header('Location: admin.php?msg=updated');
    } else {
        header('Location: produto_edit.php?id='.$id.'&error=1');
    }
    exit;
}

// Linha 78 original
if ($action === 'delete') { 
    $id = (int)($_POST['id'] ?? 0);
    if (!$id) {
        echo json_encode(['success' => false]);
        exit;
    }
    // buscar imagem para remover
    $q = $mysqli->prepare("SELECT imagem FROM produtos WHERE id = ?");
    $q->bind_param('i',$id);
    $q->execute();
    $res = $q->get_result()->fetch_assoc();
    if ($res && $res['imagem'] && file_exists('uploads/'.$res['imagem'])) {
        @unlink('uploads/'.$res['imagem']);
    }
    $stmt = $mysqli->prepare("DELETE FROM produtos WHERE id = ?");
    $stmt->bind_param('i',$id);
    $ok = $stmt->execute();
    echo json_encode(['success' => $ok]);
    exit;
}

// fallback
header('Location: index.php');
exit;