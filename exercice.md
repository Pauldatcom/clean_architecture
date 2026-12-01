Exercice 1 

Le pattern Command permet de :
mémoriser les actions de l’utilisateur ;
annuler et réappliquer ces actions ;
découpler l’interface graphique de la logique métier ;
ajouter facilement de nouvelles actions ;
regrouper plusieurs actions dans une commande composite, par exemple un dessin réalisé au pinceau.
Une alternative est le pattern Memento, qui consiste à sauvegarder l’état complet du canvas avant chaque modification. Il est plus simple à implémenter, mais peut consommer beaucoup plus de mémoire.

Exercice 2 

Utiliser le **Singleton** pour montrer comment empêcher la création de plusieurs instances.

Utiliser l’**injection de dépendances**, éventuellement avec une **Factory** pour créer la connexion et un **Repository** pour gérer les requêtes.

// Empêche l'extension / la surcharge :
final class DatabaseConnection {}  // ne peut PAS être étendue (class Child extends DatabaseConnection → erreur)
class Foo {
    final public function bar() {} // ne peut PAS être surchargée dans une sous-classe
 

 