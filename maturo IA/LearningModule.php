<?php
class LearningModule {
    private $knowledgeBase;
    private $learningPatterns = [
        'equals' => ['=', 'est égale à', 'c\'est', 'équivaut à', '=>', '=='],
        'means' => ['veut dire', 'signifie', 'définition de', 'définition'],
        'is' => ['est', 'sont', 'étaient', 'était']
    ];
    
    public function __construct(KnowledgeBase $knowledgeBase) {
        $this->knowledgeBase = $knowledgeBase;
    }
    
    public function isLearningPattern($input) {
        $input = strtolower(trim($input));
        
        foreach ($this->learningPatterns as $pattern => $indicators) {
            foreach ($indicators as $indicator) {
                // Vérifier si l'indicateur est présent dans l'input
                if (strpos($input, $indicator) !== false) {
                    // Vérifier qu'il y a bien deux parties séparées
                    $parts = explode($indicator, $input, 2);
                    if (count($parts) === 2) {
                        $part1 = trim($parts[0]);
                        $part2 = trim($parts[1]);
                        if (!empty($part1) && !empty($part2)) {
                            return true;
                        }
                    }
                }
            }
        }
        
        return false;
    }
    
    public function learnFromInput($input) {
        $input = strtolower(trim($input));
        
        // Trouver le séparateur d'apprentissage
        $separator = $this->findLearningSeparator($input);
        
        if (!$separator) {
            return "Je n'ai pas compris le format d'apprentissage. Utilisez: 'question = réponse' ou 'question est réponse'";
        }
        
        // Séparer la question et la réponse
        $parts = explode($separator, $input, 2);
        
        if (count($parts) !== 2) {
            return "Format incorrect. Utilisez: 'question = réponse'";
        }
        
        $question = trim($parts[0]);
        $answer = trim($parts[1]);
        
        // Nettoyer la question
        $question = $this->cleanQuestion($question);
        $answer = $this->cleanAnswer($answer);
        
        // Validation
        if (empty($question) || empty($answer)) {
            return "La question et la réponse ne peuvent pas être vides.";
        }
        
        if (strlen($question) < 2) {
            return "La question est trop courte.";
        }
        
        if (strlen($answer) < 2) {
            return "La réponse est trop courte.";
        }
        
        // Vérifier si la connaissance existe déjà
        $existingAnswer = $this->knowledgeBase->findAnswer($question);
        if ($existingAnswer) {
            return "Je connais déjà cela. '$question' = '$existingAnswer'. Voulez-vous mettre à jour ?";
        }
        
        // Ajouter à la base de connaissances
        if ($this->knowledgeBase->addKnowledge($question, $answer)) {
            $stats = $this->getLearningStats();
            return "✅ J'ai appris !\nQuestion : '$question'\nRéponse : '$answer'\n\nTotal connaissances : {$stats['total']} (dont {$stats['learned']} apprises)";
        }
        
        return "Je n'ai pas pu apprendre cette information.";
    }
    
    private function findLearningSeparator($input) {
        // Chercher le meilleur séparateur (le plus spécifique d'abord)
        foreach ($this->learningPatterns as $pattern => $indicators) {
            foreach ($indicators as $indicator) {
                if (strpos($input, $indicator) !== false) {
                    $parts = explode($indicator, $input, 2);
                    if (count($parts) === 2) {
                        $part1 = trim($parts[0]);
                        $part2 = trim($parts[1]);
                        if (!empty($part1) && !empty($part2)) {
                            return $indicator;
                        }
                    }
                }
            }
        }
        return null;
    }
    
    private function cleanQuestion($question) {
        // Supprimer les ponctuations finales inutiles pour les questions
        $question = preg_replace('/[?¿!¡]+$/', '', $question);
        
        // Remplacer plusieurs espaces par un seul
        $question = preg_replace('/\s+/', ' ', $question);
        
        // Mettre en minuscule
        $question = strtolower($question);
        
        return trim($question);
    }
    
    private function cleanAnswer($answer) {
        // Remplacer plusieurs espaces par un seul
        $answer = preg_replace('/\s+/', ' ', $answer);
        
        // Capitaliser la première lettre
        $answer = ucfirst($answer);
        
        return trim($answer);
    }
    
    public function reinforceLearning($question, $answer, $correct = true) {
        $question = strtolower(trim($question));
        
        if ($correct) {
            // Renforcer l'apprentissage en l'ajoutant à nouveau
            $this->knowledgeBase->addKnowledge($question, $answer);
            return "Merci pour votre confirmation ! J'ai renforcé cette connaissance.";
        } else {
            // Demander la bonne réponse
            return "Quelle serait la bonne réponse pour '$question' ?";
        }
    }
    
    public function correctKnowledge($oldQuestion, $newAnswer) {
        $oldQuestion = strtolower(trim($oldQuestion));
        
        if ($this->knowledgeBase->addKnowledge($oldQuestion, $newAnswer)) {
            return "Merci pour la correction ! J'ai mis à jour ma connaissance.";
        }
        
        return "Je n'ai pas pu mettre à jour cette information.";
    }
    
    public function getLearningStats() {
        $knowledge = $this->knowledgeBase->getAllKnowledge();
        $baseKnowledge = 15; // Connaissances de base initiales
        $learnedCount = count($knowledge) - $baseKnowledge;
        
        return [
            'total' => count($knowledge),
            'learned' => max(0, $learnedCount),
            'base' => $baseKnowledge,
            'percentage' => count($knowledge) > 0 ? round(($learnedCount / count($knowledge)) * 100, 1) : 0
        ];
    }
    
    public function getLearningPatterns() {
        return $this->learningPatterns;
    }
    
    public function addLearningPattern($pattern, $indicators) {
        if (!isset($this->learningPatterns[$pattern])) {
            $this->learningPatterns[$pattern] = [];
        }
        
        if (is_array($indicators)) {
            $this->learningPatterns[$pattern] = array_merge(
                $this->learningPatterns[$pattern],
                $indicators
            );
        } else {
            $this->learningPatterns[$pattern][] = $indicators;
        }
        
        return true;
    }
    
    public function autoLearnFromContext($question, $userFeedback) {
        // Tente d'apprendre automatiquement à partir du contexte
        // et des retours utilisateur
        
        if (strpos($userFeedback, 'non') === 0 || 
            strpos($userFeedback, 'faux') === 0 ||
            strpos($userFeedback, 'incorrect') === 0) {
            return "Désolé ! Quelle serait la bonne réponse ?";
        }
        
        if (strpos($userFeedback, 'oui') === 0 || 
            strpos($userFeedback, 'correct') === 0 ||
            strpos($userFeedback, 'vrai') === 0) {
            return "Parfait ! J'ai renforcé cette connaissance.";
        }
        
        return null;
    }
    
    public function analyzeInputForLearning($input) {
        $analysis = [
            'is_learning' => false,
            'pattern' => null,
            'confidence' => 0,
            'suggested_format' => null
        ];
        
        $input = strtolower(trim($input));
        
        foreach ($this->learningPatterns as $pattern => $indicators) {
            foreach ($indicators as $indicator) {
                if (strpos($input, $indicator) !== false) {
                    $parts = explode($indicator, $input, 2);
                    if (count($parts) === 2) {
                        $analysis['is_learning'] = true;
                        $analysis['pattern'] = $pattern;
                        $analysis['confidence'] = 0.8;
                        $analysis['suggested_format'] = "question {$indicator} réponse";
                        return $analysis;
                    }
                }
            }
        }
        
        // Vérifier les patterns implicites
        if (preg_match('/^(.*?)\s+(est|sont|équivaut|veut dire|signifie)\s+(.*)$/i', $input)) {
            $analysis['is_learning'] = true;
            $analysis['pattern'] = 'implicit';
            $analysis['confidence'] = 0.6;
            $analysis['suggested_format'] = "question = réponse";
        }
        
        return $analysis;
    }
}
?>