<?php
namespace App\Cart;

use App\Entity\Cart;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class CartHandler
{
    public function __construct(
        #[Autowire(service: SessionCart::class)]
        private CartInterface $cart
    ) {}

    public function handle(Cart $cart, CartInterface $strategy): Cart
    {
        return $strategy->getCart('session');
    }

    public function getStrategy(): CartInterface
    {
        return $this->cart;
    }
}
