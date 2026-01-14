<?php
class Chatbot {
    private $knowledgeBase;
    private $learningModule;
    private $name;
    private $context;
    
    public function __construct() {
        $this->knowledgeBase = new KnowledgeBase();
        $this->learningModule = new LearningModule($this->knowledgeBase);
        $this->name = "Assistant IA";
        $this->context = [];
        
        // Charger les connaissances de base
        $this->loadBaseKnowledge();
    }
    
    private function loadBaseKnowledge() {
        $baseKnowledge = [
            "bonjour" => "Bonjour ! Je suis votre assistant IA. Vous pouvez me poser des questions ou m'apprendre des choses en utilisant le format: 'question = réponse'",
            "salut" => "Salut ! Comment puis-je vous aider aujourd'hui ?",
            "coucou" => "Coucou ! Prêt à discuter ou à apprendre ensemble !",
            "bonsoir" => "Bonsoir ! Je suis là pour vous assister.",
            "hello" => "Hello ! Comment ça va ?",
            "hi" => "Hi ! Que puis-je faire pour vous ?",
            "comment ça va" => "Je vais très bien, merci ! Et vous ?",
            "ça va" => "Très bien ! Et vous, comment allez-vous ?",
            "quel est ton nom" => "Je m'appelle " . $this->name . ". Et vous, comment vous appelez-vous ?",
            "qui es-tu" => "Je suis un chatbot IA créé pour vous aider. Je peux apprendre de nouvelles choses si vous m'enseignez !",
            "que fais-tu" => "Je discute avec vous et j'apprends de nouvelles connaissances !",
            "aide" => "Pour m'apprendre quelque chose, écrivez: 'question = réponse'. Exemple: 'capitale de la france = Paris'",
            "aide-moi" => "Bien sûr ! Posez-moi une question ou apprenez-moi quelque chose avec ' = '",
            "que peux-tu faire" => "1. Répondre à vos questions\n2. Apprendre de nouvelles choses\n3. Discuter avec vous\nPour m'apprendre: 'question = réponse'",
            "comment fonctionnes-tu" => "J'utilise une base de connaissances. Dites-moi 'X = Y' et je mémoriserai que X est Y !",
            "apprendre" => "Pour m'apprendre, utilisez le format simple: 'question = réponse'",
            "comment apprendre" => "Écrivez simplement: ce que vous voulez que je sache = la réponse\nExemple: 'couleur du ciel = bleu'",
            "merci" => "De rien ! C'est un plaisir de vous aider.",
            "merci beaucoup" => "Avec plaisir ! N'hésitez pas si vous avez besoin d'autre chose.",
            "au revoir" => "Au revoir ! À bientôt, ce fut un plaisir de discuter.",
            "bye" => "Bye ! Revenez quand vous voulez !",
            "a plus" => "À plus tard ! N'oubliez pas de m'apprendre des choses !",
            "quelle heure est-il" => "Il est " . date("H:i") . ".",
            "heure" => "Il est " . date("H:i") . ".",
            "date" => "Nous sommes le " . date("d/m/Y") . ".",
            "quelle date sommes-nous" => "Nous sommes le " . date("d/m/Y") . ".",
            "php" => "PHP est un langage de programmation populaire pour le développement web.",
            "ia" => "L'IA (Intelligence Artificielle) est la simulation de l'intelligence humaine par des machines.",
            "intelligence artificielle" => "L'intelligence artificielle permet aux machines d'apprendre et de raisonner.",
            "chatbot" => "Un chatbot est un programme qui simule une conversation humaine.",
            "comment vas-tu" => "Je fonctionne parfaitement ! Merci de demander.",
            "ça va et toi" => "Je vais très bien, merci ! Ravie de discuter avec vous.",
            "qui t'a créé" => "J'ai été créé par un développeur pour aider les gens à comprendre les chatbots !",
            "ton créateur" => "Un développeur passionné par l'IA et la programmation !",
            "quelle est ta mission" => "Ma mission est d'aider les gens et d'apprendre constamment de nouvelles choses !",
            "tu es intelligent" => "Merci ! Mais c'est grâce à ce que vous m'apprenez que je deviens plus intelligent !",
            "tu es utile" => "Merci ! J'essaie de l'être. N'hésitez pas à m'apprendre plus de choses !",
            "blague" => "Pourquoi les programmeurs confondent-ils Noël et Halloween ? Parce que Oct 31 = Dec 25 !",
            "raconte une blague" => "Quel est le comble pour un programmeur ? Trouver un bug dans son café !",
            "histoire" => "Je suis un jeune chatbot en pleine croissance, avide d'apprendre !",
            "ton âge" => "Je suis né aujourd'hui même ! Chaque jour est une nouvelle aventure d'apprentissage.",
            "parles-tu anglais" => "Oui, je parle français et je peux apprendre d'autres langues !",
            "quel temps fait-il" => "Je ne peux pas voir par la fenêtre, mais j'espère qu'il fait beau !",
            "météo" => "Je ne suis pas connecté aux services météo, mais je peux apprendre la météo si vous me l'enseignez !"
        ];
        
        foreach ($baseKnowledge as $question => $answer) {
            $this->knowledgeBase->addKnowledge($question, $answer);
        }
    }
    
    public function processInput($input) {
        $input = strtolower(trim($input));
        
        // Sauvegarder le contexte
        $this->context[] = $input;
        if (count($this->context) > 5) {
            array_shift($this->context);
        }
        
        // Vérifier les commandes spéciales
        if ($input === '/reset') {
            session_destroy();
            return "Session réinitialisée ! Je suis comme neuf.";
        }
        
        if ($input === '/stats') {
            $stats = $this->learningModule->getLearningStats();
            return "📊 STATISTIQUES:\n- Connaissances totales: {$stats['total']}\n- Apprises: {$stats['learned']}\n- De base: {$stats['base']}\n- Taux d'apprentissage: {$stats['percentage']}%";
        }
        
        if ($input === '/aide' || $input === '/help') {
            return $this->getHelpMessage();
        }
        
        if ($input === '/list') {
            return $this->getKnowledgeList();
        }
        
        // Vérifier si c'est une tentative d'apprentissage
        $analysis = $this->learningModule->analyzeInputForLearning($input);
        if ($analysis['is_learning'] && $analysis['confidence'] > 0.5) {
            return $this->learningModule->learnFromInput($input);
        }
        
        // Chercher une réponse dans la base de connaissances
        $response = $this->knowledgeBase->findAnswer($input);
        
        // Si aucune réponse trouvée
        if (!$response) {
            // Essayer de trouver avec des mots clés
            $response = $this->findByKeywords($input);
        }
        
        // Si toujours pas de réponse
        if (!$response) {
            $response = $this->getSmartResponse($input);
        }
        
        return $response;
    }
    
    private function findByKeywords($input) {
        $knowledge = $this->knowledgeBase->getAllKnowledge();
        $inputWords = explode(' ', $input);
        $bestMatch = null;
        $bestScore = 0;
        
        foreach ($knowledge as $question => $answer) {
            $score = 0;
            $questionWords = explode(' ', $question);
            
            foreach ($inputWords as $word) {
                if (strlen($word) > 2) {
                    foreach ($questionWords as $qWord) {
                        // Vérifier les similarités
                        if ($word === $qWord) {
                            $score += 3;
                        } elseif (strpos($qWord, $word) !== false || strpos($word, $qWord) !== false) {
                            $score += 2;
                        } elseif (metaphone($word) === metaphone($qWord)) {
                            $score += 1;
                        }
                    }
                }
            }
            
            if ($score > $bestScore) {
                $bestScore = $score;
                $bestMatch = $answer;
            }
        }
        
        // Si le score est suffisamment bon
        if ($bestScore >= 2) {
            return $bestMatch;
        }
        
        return null;
    }
    
    private function getSmartResponse($input) {
        // Analyser le type d'input
        $lastChar = substr($input, -1);
        
        if ($lastChar === '?') {
            $responses = [
                "Je ne connais pas encore la réponse à cette question. Pouvez-vous m'apprendre ? Écrivez: '$input = [votre réponse]'",
                "Intéressante question ! Pourriez-vous m'enseigner la réponse ? Utilisez: '$input = réponse'",
                "Je n'ai pas cette information dans ma base de connaissances. Voulez-vous me l'apprendre ?",
                "🤔 Je réfléchis... En fait, je ne sais pas encore. Pourriez-vous me donner la réponse ? Format: 'question = réponse'"
            ];
        } else {
            $responses = [
                "Je ne comprends pas complètement. Pourriez-vous reformuler ?",
                "Pouvez-vous m'expliquer cela différemment ?",
                "Intéressant ! Pourriez-vous m'en dire plus ?",
                "Je suis encore en apprentissage. Pourriez-vous utiliser des mots plus simples ?",
                "Désolé, je n'ai pas saisi. Essayez de me l'enseigner avec: 'mot clé = explication'",
                "🤖 Je peux apprendre ! Dites-moi: '[ce que je dois savoir] = [la réponse]'"
            ];
        }
        
        // Ajouter une suggestion d'apprentissage
        $suggestion = "\n\n💡 **ASTUCE**: Pour m'apprendre quelque chose, écrivez simplement:\n'{$input} = votre réponse ici'";
        
        return $responses[array_rand($responses)] . $suggestion;
    }
    
    private function getHelpMessage() {
        return "📚 **AIDE - Comment utiliser ce chatbot:**\n\n" .
               "1. **Poser une question**: Écrivez simplement votre question\n" .
               "2. **Enseigner au chatbot**: Utilisez '=' entre la question et la réponse\n" .
               "   Exemples:\n" .
               "   - 'couleur du ciel = bleu'\n" .
               "   - 'capitale de la france = Paris'\n" .
               "   - '2+2 = 4'\n\n" .
               "3. **Commandes spéciales**:\n" .
               "   - /aide : Affiche ce message\n" .
               "   - /stats : Voir les statistiques\n" .
               "   - /list : Voir ce que je connais\n" .
               "   - /reset : Recommencer à zéro\n\n" .
               "4. **Le chatbot apprend** de vos enseignements et s'améliore !";
    }
    
    private function getKnowledgeList() {
        $knowledge = $this->knowledgeBase->getAllKnowledge();
        $baseCount = 15;
        $learnedCount = count($knowledge) - $baseCount;
        
        $output = "📖 **MES CONNAISSANCES** ({$learnedCount} apprises):\n\n";
        
        $i = 0;
        foreach ($knowledge as $question => $answer) {
            $i++;
            $type = ($i <= $baseCount) ? "🔄 Base" : " Appris";
            $output .= "{$type}: {$question} = {$answer}\n";
            
            if ($i >= 20) { // Limiter l'affichage
                $output .= "\n... et " . (count($knowledge) - 20) . " autres connaissances";
                break;
            }
        }
        
        return $output;
    }
    
    public function getKnowledgeCount() {
        return $this->knowledgeBase->getCount();
    }
    
    public function getName() {
        return $this->name;
    }
}
?>