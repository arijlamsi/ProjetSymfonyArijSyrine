<?php

namespace App\Controller\Client;

use App\Entity\Commande;
use App\Entity\LigneCommande;
use App\Entity\Plat;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CommandeController extends AbstractController
{
    #[Route('/commande/add/{id}', name: 'client_commande_add')]
    public function add(
        Plat $plat,
        EntityManagerInterface $em
    ): Response {
        $commande = new Commande();
        $commande->setCreatedAt(new \DateTimeImmutable());
        $commande->setStatut('pending');

        $ligne = new LigneCommande();
        $ligne->setPlat($plat);
        $ligne->setQuantite(1);
        $ligne->setPrixUnitaire($plat->getPrix());
        $ligne->setCommande($commande);

        $em->persist($commande);
        $em->persist($ligne);
        $em->flush();

        return $this->redirectToRoute('client_commande_view', [
            'id' => $commande->getId()
        ]);
    }

    #[Route('/commande/{id}', name: 'client_commande_view')]
    public function view(Commande $commande): Response
    {
        return $this->render('client/commande/index.html.twig', [
            'commande' => $commande,
        ]);
    }
}

