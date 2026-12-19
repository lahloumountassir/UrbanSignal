<?php
// Exécutable sans Composer : vérification du moteur local seulement.
require __DIR__.'/../app/Services/CategoryClassifier.php';
require __DIR__.'/../app/Services/IncidentAssistant.php';
$a=new App\Services\IncidentAssistant();
$cases=[['Un nid de poule sur la chaussée constitue un danger.','voirie','haute'],['Un lampadaire ne fonctionne plus.','eclairage','normale'],['Les déchets débordent de la poubelle.','dechets','normale'],['Inondation après une fuite de canalisation.','eau','haute'],['Un problème non identifié.','autre','normale'],['Un défaut mineur sur le trottoir.','voirie','faible'],['Un lampadaire en panne sans danger.','eclairage','faible']];
foreach($cases as [$text,$cat,$priority]){$result=$a->local($text);if($result['category']!==$cat||$result['priority']!==$priority){fwrite(STDERR,"ÉCHEC : $text\n");exit(1);}echo "OK : $cat / $priority\n";}
echo count($cases)." cas locaux réussis.\n";
