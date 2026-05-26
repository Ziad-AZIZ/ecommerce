<?php
namespace App\Cart;

use App\Entity\Cart;
use App\Entity\CartItem;
use Symfony\Component\HttpFoundation\RequestStack;

class SessionCart implements CartInterface
{
    private const CART_KEY = 'cart';

    public function __construct(private RequestStack $requestStack) {}

    public function add(CartItem $item, Cart $cart): Cart
    {
        $session = $this->requestStack->getSession();
        $data = $session->get(self::CART_KEY, []);
        if (!is_array($data)) $data = [];

        $productId = $item->getProduct()->getId();

        if (isset($data[$productId]) && is_array($data[$productId])) {
            $data[$productId]['quantity'] += $item->getQuantity();
        } else {
            $data[$productId] = [
                'productId' => $productId,
                'quantity' => $item->getQuantity(),
                'price' => $item->getPrice(),
            ];
        }

        $session->set(self::CART_KEY, $data);
        return $cart;
    }

    public function remove(CartItem $item, Cart $cart): Cart
    {
        $session = $this->requestStack->getSession();
        $data = $session->get(self::CART_KEY, []);
        if (!is_array($data)) $data = [];
        unset($data[$item->getProduct()->getId()]);
        $session->set(self::CART_KEY, $data);
        return $cart;
    }

    public function getCart(string $identifier): Cart
    {
        $data = $this->getRawItems();
        $cart = new Cart();
        foreach ($data as $row) {
            if (!is_array($row)) continue;
            $item = new CartItem();
            $item->setQuantity($row['quantity']);
            $item->setPrice($row['price']);
            $cart->addCartItem($item);
        }
        return $cart;
    }

    public function getRawItems(): array
    {
        $data = $this->requestStack->getSession()->get(self::CART_KEY, []);
        return is_array($data) ? $data : [];
    }

    public function clearCart(string $identifier): void
    {
        $this->requestStack->getSession()->remove(self::CART_KEY);
    }
}
