<?php

namespace App\Controller\admin;

use App\Entity\Categorie;
use App\Repository\CategorieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;


/**
 * Contrôleur admin des catégories
 *
 * @author Shayn
 */
class AdminCategoriesController extends AbstractController {

    /**
     * Repository des catégories
     * @var CategorieRepository
     */
    private $categorieRepository;
    
    /**
     * Constructeur du contrôleur admin des catégories
     * @param CategorieRepository $categorieRepository
     */
    function __construct(CategorieRepository $categorieRepository) {
        $this->categorieRepository= $categorieRepository;
    }
    /**
     * Affiche la liste des catégories
     * @return Response
     */
    #[Route('/admin/categories', name: 'admin.categories')]
    public function index(): Response{
        $categories = $this->categorieRepository->findAll();
        return $this->render( "admin/admin.categories.html.twig", [
            'categories' => $categories
        ]);
    }
    
    /**
     * Supprime une catégorie (si elle n'est lié à aucune formation)
     * @param int $id
     * @return Response
     */
    #[Route('/admin/categorie/suppr/{id}', name: 'admin.categorie.suppr')]
    public function suppr(int $id): Response{
        $categorie = $this->categorieRepository->find($id);
        if ($categorie->getFormations()->isEmpty()) {
            $this->categorieRepository->remove($categorie);
        }
        return $this->redirectToRoute('admin.categories');
    }
    
    /**
     * Ajoute une nouvelle catégorie (si elle n'existe pas déjà)
     * @param Request $request
     * @return Response
     */
    #[Route('/admin/categorie/ajout', name: 'admin.categorie.ajout')]
    public function ajout(Request $request): Response{
        $nomCategorie = $request->get("nom");
        if ($this->categorieRepository->findOneBy(['name' => $nomCategorie]) === null) {
            $categorie = new Categorie();
            $categorie->setName($nomCategorie);
            $this->categorieRepository->add($categorie);
        }
        return $this->redirectToRoute('admin.categories');
    }
    
}
