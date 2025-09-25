<?php

namespace App\Controller;

use App\Entity\Presence;
use App\Form\PresenceForm;
use App\Repository\PresenceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/presence')]
final class PresenceController extends AbstractController
{
    #[Route(name: 'app_presence_index', methods: ['GET'])]
    public function index(PresenceRepository $presenceRepository): Response
    {
        $presences = $presenceRepository->findAll();

        $startOfWeek = new \DateTimeImmutable('monday this week');
        $chartLabels = [];
        $chartData = [];

        for ($i = 0; $i < 5; $i++) {
            $day = $startOfWeek->modify("+$i days");
            $nextDay = $day->modify('+1 day');

            $count = $presenceRepository->createQueryBuilder('p')
                ->select('COUNT(p.id)')
                ->andWhere('p.date_time >= :start AND p.date_time < :end')
                ->setParameter('start', $day)
                ->setParameter('end', $nextDay)
                ->getQuery()
                ->getSingleScalarResult();

            $chartLabels[] = $day->format('D'); // Exemple : Mon, Tue, ...
            $chartData[] = (int) $count;
        }

        return $this->render('presence/index.html.twig', [
            'presences' => $presences,
            'chartData' => [
                'labels' => $chartLabels,
                'data' => $chartData,
            ]
        ]);
    }

    #[Route('/new', name: 'app_presence_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $presence = new Presence();
        $form = $this->createForm(PresenceForm::class, $presence);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($presence);
            $entityManager->flush();

            return $this->redirectToRoute('app_presence_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('presence/new.html.twig', [
            'presence' => $presence,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_presence_show', methods: ['GET'])]
    public function show(Presence $presence): Response
    {
        return $this->render('presence/show.html.twig', [
            'presence' => $presence,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_presence_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Presence $presence, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(PresenceForm::class, $presence);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_presence_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('presence/edit.html.twig', [
            'presence' => $presence,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_presence_delete', methods: ['POST'])]
    public function delete(Request $request, Presence $presence, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $presence->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($presence);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_presence_index', [], Response::HTTP_SEE_OTHER);
    }
}

