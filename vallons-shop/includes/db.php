<?php
require_once __DIR__ . '/../config.php';

function get_db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            die('<div style="font-family:sans-serif;padding:2rem;max-width:640px;margin:2rem auto;background:#2E3532;color:#F1F3F0;border-radius:8px">'
                . '<h2 style="margin-top:0">Connexion à la base de données impossible</h2>'
                . '<p>Vérifie les identifiants dans <code>config.php</code> et que la base a bien été importée avec :</p>'
                . '<pre style="background:#1c2220;padding:1rem;border-radius:4px;overflow:auto">mysql -u root -p &lt; schema.sql</pre>'
                . '<p style="opacity:.7">Détail technique : ' . htmlspecialchars($e->getMessage()) . '</p>'
                . '</div>');
        }
    }
    return $pdo;
}
