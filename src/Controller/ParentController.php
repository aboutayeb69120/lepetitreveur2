<?php

namespace App\Controller;

use App\Repository\ChildRepository;
use App\Repository\DocumentRepository;
use App\Repository\ActivitiesRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/parent')]
class ParentController extends AbstractController
{
    #[Route('/', name: 'app_parent_dashboard')]
    public function index(
        ChildRepository $childRepository,
        DocumentRepository $documentRepository,
        ActivitiesRepository $activitiesRepository
    ): Response {
        $user = $this->getUser();

        if (!$this->isGranted('ROLE_PARENT')) {
            throw $this->createAccessDeniedException('Accès réservé aux parents.');
        }

        $children = $childRepository->findBy(['parent' => $user]);
        $documents = $documentRepository->findBy(['user' => $user]);
        $activities = $activitiesRepository->findByChildren($children); // à créer si nécessaire

        return $this->render('parent/dashboard.html.twig', [
            'user' => $user,
            'children' => $children,
            'documents' => $documents,
            'activities' => $activities,
        ]);
    }
}
