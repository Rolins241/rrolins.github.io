<?php
class KnowledgeBase {
    private $knowledge = [];
    private $filePath = 'knowledge.json';
    
    public function __construct() {
        $this->knowledge = [];
        $this->loadFromFile();
    }
    
    public function addKnowledge($question, $answer) {
        // Simplifié au maximum
        $question = strtolower(trim($question));
        $this->knowledge[$question] = trim($answer);
        $this->saveToFile();
        return true;
    }
    
    public function findAnswer($question) {
        $question = strtolower(trim($question));
        
        // Recherche exacte
        if (isset($this->knowledge[$question])) {
            return $this->knowledge[$question];
        }
        
        return null;
    }
    
    public function getAllKnowledge() {
        return $this->knowledge;
    }
    
    public function getCount() {
        return count($this->knowledge);
    }
    
    private function loadFromFile() {
        if (file_exists($this->filePath)) {
            $content = file_get_contents($this->filePath);
            if (!empty($content)) {
                $data = json_decode($content, true);
                if (is_array($data)) {
                    $this->knowledge = $data;
                }
            }
        }
    }
    
    private function saveToFile() {
        $json = json_encode($this->knowledge, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        file_put_contents($this->filePath, $json);
    }
}
?>