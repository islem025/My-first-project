@extends('layout')

@section('content')
<div class="flex justify-center items-center min-h-screen">
    <form action="https://www.paypal.com/cgi-bin/webscr" method="post" class="bg-white p-8 rounded shadow-md">
        <input type="hidden" name="business" value="votre-email@exemple.com">
        <input type="hidden" name="cmd" value="_xclick">
        <input type="hidden" name="item_name" value="Nom du produit">
        <input type="hidden" name="amount" value="49.99">
        <input type="hidden" name="currency_code" value="EUR">
        <input type="hidden" name="return" value="https://votre-site.com/success">
        <input type="hidden" name="cancel_return" value="https://votre-site.com/annule">
        <input type="submit" value="Payer avec PayPal" class="px-6 py-3 bg-yellow-400 text-white font-bold rounded hover:bg-yellow-500">
    </form>
</div>
@endsection
