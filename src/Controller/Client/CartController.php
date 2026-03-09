<?php

namespace App\Controller\Client;

use App\Entity\Commande;
use App\Entity\Facture;
use App\Entity\LigneCommande;
use App\Repository\PlatRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;


class CartController extends AbstractController
{
    #[Route('/client/cart', name: 'client_cart')]
    public function index(Request $request, PlatRepository $platRepository): Response
    {
        $cart = $request->getSession()->get('cart', []);

        $items = [];
        $total = 0;

        foreach ($cart as $id => $quantity) {
            $plat = $platRepository->find($id);
            if (!$plat) {
                continue;
            }

            $items[] = [
                'plat' => $plat,
                'quantity' => $quantity,
                'subtotal' => $plat->getPrix() * $quantity,
            ];

            $total += $plat->getPrix() * $quantity;
        }

        return $this->render('client/cart/index.html.twig', [
            'items' => $items,
            'total' => $total,
        ]);
    }

    // ---------------------------------------------------------------
    // CHECKOUT : valider le panier → Commande + LignesCommande + Facture
    // ---------------------------------------------------------------
    #[Route('/client/cart/checkout', name: 'client_cart_checkout', methods: ['POST'])]
    public function checkout(
        Request $request,
        PlatRepository $platRepository,
        EntityManagerInterface $em
    ): Response {
        $cart = $request->getSession()->get('cart', []);

        // Panier vide → on redirige avec un message flash
        if (empty($cart)) {
            $this->addFlash('warning', 'Votre panier est vide.');
            return $this->redirectToRoute('client_cart');
        }

        // --- Création de la Commande ---
        $commande = new Commande();
        $commande->setCreatedAt(new \DateTimeImmutable());
        $commande->setStatut('pending');
        // noteClient optionnelle (depuis un champ du formulaire par exemple)
        $commande->setNoteClient($request->request->get('noteClient'));

        $em->persist($commande);

        // --- Création des LignesCommande ---
        $total = 0.0;

        foreach ($cart as $platId => $quantity) {
            $plat = $platRepository->find($platId);
            if (!$plat) {
                continue; // plat supprimé entre-temps, on ignore
            }

            $ligne = new LigneCommande();
            $ligne->setPlat($plat);
            $ligne->setQuantite($quantity);
            $ligne->setPrixUnitaire($plat->getPrix());
            $ligne->setCommande($commande);

            $em->persist($ligne);

            $total += $plat->getPrix() * $quantity;
        }

        // --- Génération automatique de la Facture ---
        $facture = new Facture();
        $facture->setDate(new \DateTimeImmutable());
        $facture->setMontantTotal($total);
        $facture->setCommande($commande);

        $em->persist($facture);

        // --- Sauvegarde en BDD ---
        $em->flush();

        // --- Vider le panier en session ---
        $request->getSession()->remove('cart');

        // --- Redirection vers la confirmation ---
        $this->addFlash('success', 'Votre commande a bien été enregistrée !');

        return $this->redirectToRoute('client_cart');
    }

    // ---------------------------------------------------------------
    // AJAX : ajouter un plat au panier
    // ---------------------------------------------------------------
    #[Route('/client/cart/add', name: 'client_cart_add', methods: ['POST'])]
    public function add(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $cart = $request->getSession()->get('cart', []);

        $id = (string) $data['platId'];
        $qty = max(1, (int) $data['quantity']);

        $cart[$id] = ($cart[$id] ?? 0) + $qty;

        $request->getSession()->set('cart', $cart);

        return new JsonResponse([
            'success' => true,
            'quantity' => $cart[$id],
            'count' => array_sum($cart),
        ]);
    }

    // ---------------------------------------------------------------
    // AJAX : décrémenter un plat du panier
    // ---------------------------------------------------------------
    #[Route('/client/cart/decrement', name: 'client_cart_decrement', methods: ['POST'])]
    public function decrement(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $cart = $request->getSession()->get('cart', []);

        $id = (string) $data['platId'];

        if (isset($cart[$id])) {
            $cart[$id]--;

            if ($cart[$id] <= 0) {
                unset($cart[$id]);
            }
        }

        $request->getSession()->set('cart', $cart);

        return new JsonResponse([
            'success' => true,
            'quantity' => $cart[$id] ?? 0,
            'count' => array_sum($cart),
        ]);
    }
}