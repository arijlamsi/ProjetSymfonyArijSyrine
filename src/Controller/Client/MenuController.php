<?php

namespace App\Controller\Client;

use App\Repository\PlatRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;

class MenuController extends AbstractController
{
    #[Route('/menu/{category}', name: 'client_menu')]
    public function menu(
        string $category,
        PlatRepository $platRepository
    ): Response {
        $categories = $platRepository->findCategories();

        // if category from URL exists, use it
        $activeCategory = in_array($category, $categories)
            ? $category
            : ($categories[0] ?? null);

        $plats = $activeCategory
            ? $platRepository->findByCategory($activeCategory)
            : [];

        return $this->render('client/menu/index.html.twig', [
            'categories' => $categories,
            'plats' => $plats,
            'activeCategory' => $activeCategory,
        ]);
    }

    #[Route('/client/menu/search', name: 'client_menu_search')]
    public function search(Request $request, PlatRepository $platRepository): Response
    {
        $query = $request->query->get('q', '');

        $plats = $platRepository->findByNomLike($query);

        return $this->render('client/menu/index.html.twig', [
            'plats' => $plats,
            'query' => $query,
            'categories' => $platRepository->findAllCategories(),
            'activeCategory' => null,
        ]);
    }

}
