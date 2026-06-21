<?php
class Validator {
    private $rawData;
    private $sanitizedData = [];
    private $errors = [];

    public function __construct(array $postData) {
        // On vire le submit d'office
        if (isset($postData['submit'])) {
            unset($postData['submit']);
        }
        $this->rawData = $postData;

        // ÉTAPE 1 : Sécurisation automatique avec htmlspecialchars
        foreach ($this->rawData as $key => $value) {
            // On applique htmlspecialchars pour neutraliser les balises HTML/Script
            $this->sanitizedData[$key] = htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
        }
    }

    /**
     * Valide les données en fonction du tableau de règles fourni
     */
    public function validate(array $rulesConfig): self {
        foreach ($rulesConfig as $field => $rules) {
            foreach ($rules as $rule) {
                
                // Gestion des règles avec paramètres (ex: min:8)
                $ruleName = $rule;
                $parameter = null;
                if (strpos($rule, ':') !== false) {
                    list($ruleName, $parameter) = explode(':', $rule);
                }

                // On appelle dynamiquement la fonction de validation correspondante
                if (method_exists($this, $ruleName)) {
                    $this->$ruleName($field, $parameter);
                }
            }
        }
        return $this;
    }

    // --- LES RÈGLES DE VALIDATION (RULES) ---

    private function required(string $field): void {
        if (!isset($this->sanitizedData[$field]) || $this->sanitizedData[$field] === '') {
            $this->errors[$field] = "Ce champ est obligatoire.";
        }
    }

    private function email(string $field): void {
        // On ne valide le format que s'il y a quelque chose d'écrit
        if (!empty($this->sanitizedData[$field])) {
            // filter_var utilise la valeur brute (sans htmlspecialchars) pour éviter de casser la validation de l'email
            if (!filter_var($this->rawData[$field], FILTER_VALIDATE_EMAIL)) {
                $this->errors[$field] = "L'adresse email n'est pas valide.";
            }
        }
    }

    private function min(string $field, $limit): void {
        if (!empty($this->sanitizedData[$field])) {
            // htmlspecialchars peut modifier la taille de la chaîne (ex: & devient &amp;),
            // donc on check la longueur sur la donnée brute (raw) nettoyée
            $rawLen = mb_strlen(trim($this->rawData[$field]));
            if ($rawLen < (int)$limit) {
                $this->errors[$field] = "Ce champ doit contenir au moins $limit caractères.";
            }
        }
    }

    // private function psedo(string $field,)
    
    private function securePassword(string $field): void {
        if (!empty($this->sanitizedData[$field])) {
            // On teste la regex sur la donnée brute pour éviter que htmlspecialchars ne fausse les caractères spéciaux
            $regex = '/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/';
            
            if (!preg_match($regex, $this->rawData[$field])) {
                $this->errors[$field] = "Le mot de passe doit contenir au moins une majuscule, un chiffre et un caractère spécial.";
            }
        }
    }

    // --- RÉCUPÉRATION DES RÉSULTATS ---

    /**
     * Retourne le rapport de validation (vrai/faux + message) pour chaque champ
     */
    public function getResult(): array {
        $result = [];
        foreach ($this->sanitizedData as $key => $value) {
            if (isset($this->errors[$key])) {
                $result[$key] = [
                    'is_valid' => false,
                    'message' => $this->errors[$key]
                ];
            } else {
                $result[$key] = [
                    'is_valid' => true,
                    'message' => null
                ];
            }
        }
        return $result;
    }

    /**
     * Retourne les données nettoyées et sécurisées prêtes pour la BDD
     */
    public function getSanitizedData(): array {
        return $this->sanitizedData;
    }

    public function isValid(): bool {
        return empty($this->errors);
    }
}