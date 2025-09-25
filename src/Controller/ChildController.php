<?php

namespace App\Controller;

use App\Entity\Child;
use App\Entity\User;
use App\Form\ChildType;
use App\Repository\ChildRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/child')]
class ChildController extends AbstractController
{
    #[Route('/', name: 'child_index', methods: ['GET'])]
    public function index(ChildRepository $childRepository): Response
    {
        $children = $childRepository->findAll();

        return $this->render('child/index.html.twig', [
            'children' => $children,
        ]);
    }

    #[Route('/new', name: 'child_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em, UserRepository $userRepository): Response
    {
        $child = new Child();

        // Pour l'exemple, on va récupérer tous les users pour pouvoir sélectionner les parents
        $allUsers = $userRepository->findAll();

        $form = $this->createForm(ChildType::class, $child);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Parents sont ajoutés via formulaire (relation ManyToMany)
            $em->persist($child);
            $em->flush();

            $this->addFlash('success', 'Enfant créé avec succès.');
            return $this->redirectToRoute('child_index');
        }

        return $this->render('child/new.html.twig', [
            'child' => $child,
            'form' => $form->createView(),
            'allUsers' => $allUsers,
        ]);
    }

    #[Route('/{id}/edit', name: 'child_edit', methods: ['GET', 'POST'])]
    public function edit(Child $child, Request $request, EntityManagerInterface $em, UserRepository $userRepository): Response
    {
        $allUsers = $userRepository->findAll();

        $form = $this->createForm(ChildType::class, $child);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $this->addFlash('success', 'Enfant modifié avec succès.');
            return $this->redirectToRoute('child_index');
        }

        return $this->render('child/edit.html.twig', [
            'child' => $child,
            'form' => $form->createView(),
            'allUsers' => $allUsers,
        ]);
    }

    #[Route('/{id}', name: 'child_delete', methods: ['POST'])]
    public function delete(Request $request, Child $child, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$child->getId(), $request->request->get('_token'))) {
            $em->remove($child);
            $em->flush();

            $this->addFlash('success', 'Enfant supprimé avec succès.');
        }

        return $this->redirectToRoute('child_index');
    }
}


