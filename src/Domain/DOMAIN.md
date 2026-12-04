Le Domain dit ce que le métier permet

Il décide des règles ex avec commande, produit et stock : « 5 demandés, 3 disponibles → refusé »
Il ne sait pas qu'une base existe, ni qu'un e-mail doit partir.

Avec un exemple du métier de la vente :
- Données : un produit a un nom et un prix.
- Règles : un prix ne peut pas être négatif ; on ne commande pas un produit hors stock ; une commande validée ne se modifie plus ; le total est la somme des lignes.


// Domain/Stock/Stock.php : la règle elle-même
public function reserve(Quantity $quantity): void
{
    if ($quantity->isGreaterThan($this->available)) {
        throw InsufficientStockException::forProduct($this->productId, $quantity, $this->available);
    }
    $this->available = $this->available->minus($quantity);
}


Il y aura plusieurs cas d'usage qui réservent du stock : commande client, commande passée par un admin, import de commandes en masse. Si la règle est écrite dans AddProductToOrder, chacun des autres doit la recopier, et le jour où l'un l'oublie, tu vends ce que tu n'as pas. Dans le Domain, aucun chemin ne peut la contourner : impossible de réduire un Stock sans passer par reserve().

Retiens ce test : si un autre cas d'usage pouvait oublier la règle, elle est au mauvais endroit.