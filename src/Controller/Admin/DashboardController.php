<?php
namespace App\Controller\Admin;

use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;
use App\Entity\Commande;
use App\Entity\Plat;
use App\Entity\TableRestaurant;
use App\Entity\Facture;
use App\Entity\LigneCommande;
use App\Repository\CommandeRepository;
use App\Repository\FactureRepository;
use App\Repository\LigneCommandeRepository;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    public function __construct(
        private CommandeRepository $commandeRepository,
        private FactureRepository $factureRepository,
        private LigneCommandeRepository $ligneCommandeRepository,
    ) {
    }

    public function index(): Response
    {
        $totalCommandes = $this->commandeRepository->count([]);
        $commandesEnAttente = $this->commandeRepository->count(['statut' => 'pending']);
        $revenuTotal = $this->factureRepository->getTotalRevenue();
        $platsPopulaires = $this->ligneCommandeRepository->findMostOrdered(5);

        return $this->render('admin/dashboard/index.html.twig', [
            'totalCommandes' => $totalCommandes,
            'commandesEnAttente' => $commandesEnAttente,
            'revenuTotal' => $revenuTotal,
            'platsPopulaires' => $platsPopulaires,
        ]);
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()->setTitle('Whole Foods');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Dashboard', 'fa fa-home');
        yield MenuItem::linkToCrud('Plats', 'fa fa-utensils', Plat::class);
        yield MenuItem::linkToCrud('Tables', 'fa fa-chair', TableRestaurant::class);
        yield MenuItem::linkToCrud('Commandes', 'fa fa-receipt', Commande::class);
        yield MenuItem::linkToCrud('Factures', 'fa fa-file-invoice', Facture::class);
        yield MenuItem::linkToCrud('Lignes', 'fa fa-list', LigneCommande::class);
    }
}