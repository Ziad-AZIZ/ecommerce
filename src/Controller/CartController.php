<?php
namespace App\Controller;

use App\Cart\CartHandler;
use App\Entity\Cart;
use App\Entity\CartItem;
use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CartController extends AbstractController
{
    public function __construct(private CartHandler $cartHandler) {}

    #[Route('/cart', name: 'app_cart')]
    public function index(ProductRepository $productRepository): Response
    {
        $session = $this->cartHandler->getStrategy();
        $cart = $session->getCart('session');
        $items = $this->cartHandler->getStrategy()->getRawItems();
        
        $enrichedItems = [];
        foreach ($items as $productId => $row) {
            $product = $productRepository->find($productId);
            if ($product) {
                $enrichedItems[] = [
                    'product' => $product,
                    'quantity' => $row['quantity'],
                    'price' => $row['price'],
                    'subtotal' => $row['price'] * $row['quantity'],
                ];
            }
        }

        $total = array_sum(array_column($enrichedItems, 'subtotal'));

        return $this->render('cart/index.html.twig', [
            'items' => $enrichedItems,
            'total' => $total,
        ]);
    }

    #[Route('/cart/add/{id}', name: 'app_cart_add', methods: ['POST'])]
    public function add(int $id, Request $request, ProductRepository $productRepository): Response
    {
        $product = $productRepository->find($id);
        $quantity = (int) $request->request->get('quantity', 1);

        $cartItem = new CartItem();
        $cartItem->setProduct($product);
        $cartItem->setQuantity($quantity);
        $cartItem->setPrice($product->getPrice());

        $cart = new Cart();
        $this->cartHandler->getStrategy()->add($cartItem, $cart);

        return $this->redirectToRoute('app_cart');
    }

    #[Route('/cart/remove/{id}', name: 'app_cart_remove')]
    public function remove(int $id, ProductRepository $productRepository): Response
    {
        $product = $productRepository->find($id);
        $cartItem = new CartItem();
        $cartItem->setProduct($product);
        $cartItem->setQuantity(1);
        $cartItem->setPrice(0);

        $cart = new Cart();
        $this->cartHandler->getStrategy()->remove($cartItem, $cart);

        return $this->redirectToRoute('app_cart');
    }

    #[Route('/cart/clear', name: 'app_cart_clear')]
    public function clear(): Response
    {
        $this->cartHandler->getStrategy()->clearCart('session');
        return $this->redirectToRoute('app_cart');
    }
}
