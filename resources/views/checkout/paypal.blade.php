<form action="https://www.paypal.com/cgi-bin/webscr" method="post">
    
    <!-- Identifiant du vendeur PayPal -->
    <input type="hidden" name="business" value="votre-email@exemple.com">

    <!-- Type de commande -->
    <input type="hidden" name="cmd" value="_xclick">

    <!-- Informations sur le produit -->
    <input type="hidden" name="item_name" value="Nom du produit">
    <input type="hidden" name="amount" value="49.99">
    <input type="hidden" name="currency_code" value="EUR">

    <!-- URL de retour après paiement -->
    <input type="hidden" name="return" value="https://votre-site.com/success">
    <input type="hidden" name="cancel_return" value="https://votre-site.com/annule">

    <!-- Bouton PayPal -->
    <input type="submit" value="Payer avec PayPal">
</form>