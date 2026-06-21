<?php

// Cette classe est une classe qui permet de gerer la connexion a la BDD et de faire des requetes a la BDD.
class BDD_manager
{
    // Cette fonction permet de verifier la connectio a la BDD et de la
    // retouner si elle est reussi ou de retouner false si elle a echouer.
    public static function get_BDD_Connection()
    {
        $configFile = __DIR__ . '/bd_config.php';
        if (!file_exists($configFile)) {
            return false;
        }
        require_once $configFile;

        try {
            $option = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ];
            $dsn = sprintf('pgsql:host=%s;port=%s;dbname=%s', DB_HOST, DB_PORT, DB_NAME);
            $BDD_Access = new PDO($dsn, DB_USER, DB_PASS, $option);
            // $BDD_Access = new PDO("pgsql:host=aws-1-eu-central-1.pooler.supabase.com;port=5432;dbname=postgres", 'postgres.ijiznuchgwdcqrlbcwio', 'E-sport-exaRoot', $option);
        } catch (PDOException $e) {
            return false;
        }
        return $BDD_Access;
    }

    // Cette fonction permet de faire une requete a la BDD et de retouner le resultat de la requete.
    public static function BDD_Request($request, $params = [], $fetchAll = true) : array
    {
        $BDD_Access = self::get_BDD_Connection();
        if (!$BDD_Access) {
            return ['success' => false, 'returnval' => 'DB connection failed'];
        }
        if (empty($request) || !is_string($request)) {
            return ['success' => false, 'returnval' => 'Empty request'];
        }
        if (!is_array($params)) {
            return ['success' => false, 'returnval' => 'Params must be an array'];
        }
        if (!is_bool($fetchAll)) {
            return ['success' => false, 'returnval' => 'fetchAll must be a boolean'];
        }
    
        try {
            // s'assurer du mode d'erreur pour obtenir des exceptions claires
            $BDD_Access->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
            $stmt = $BDD_Access->prepare($request);
            $executed = $stmt->execute($params);
        } catch (PDOException $e) {
            return ['success' => false, 'returnval' => $e->getMessage()];
        }
    
        // déterminer le verbe SQL (SELECT, INSERT, UPDATE, DELETE, etc.)
        $verb = strtoupper(strtok(trim($request), " \t\n\r\0\x0B"));
    
        // si c'est une requete de lecture, retourner les résultats
        if (in_array($verb, ['SELECT', 'SHOW', 'DESCRIBE', 'EXPLAIN'])) {
            $result = $fetchAll ? $stmt->fetchAll(PDO::FETCH_ASSOC) : $stmt->fetch(PDO::FETCH_ASSOC);
            return ['success' => true, 'returnval' => $result];
        }
    
        // pour les autres types de requete, retourner les infos SQL
        return [
            'success' => $executed !== false,
            'returnval' => [
                'rowCount' => $stmt->rowCount(),
                'lastInsertId' => $BDD_Access->lastInsertId(),
                'errorInfo' => $stmt->errorInfo()
            ]
        ];
    }
}

