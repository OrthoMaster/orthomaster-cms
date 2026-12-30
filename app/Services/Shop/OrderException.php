<?php

namespace App\Services\Shop;

/** Action impossible sur un panier ou une commande. Le message est affiché tel quel. */
class OrderException extends \RuntimeException
{
}
