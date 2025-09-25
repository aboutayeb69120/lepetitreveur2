<?php


namespace App\Controller;

use App\Entity\Presence;
use App\Repository\ChildRepository;
use App\Repository\PresenceRepository;
use App\Repository\ActivitiesRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard')]
    public function index(
        ChildRepository $childRepository,
        PresenceRepository $presenceRepository,
        ActivitiesRepository $activityRepository
    ): Response {
        $user = $this->getUser();

        $children = [];
        $activities = [];

        // Si l'utilisateur est parent (ManyToMany)
        if ($this->isGranted('ROLE_PARENT')) {
            $children = $childRepository->createQueryBuilder('c')
                ->leftJoin('c.users', 'u')
                ->andWhere('u = :user')
                ->setParameter('user', $user)
                ->getQuery()
                ->getResult();
            // À adapter si tu veux filtrer les activités liées à ces enfants
        } else {
            // Admin ou employé : voir tous les enfants
            $children = $childRepository->findAll();
        }

        $today = new \DateTimeImmutable('today');
        $tomorrow = $today->modify('+1 day');

        $todaysPresences = $presenceRepository->createQueryBuilder('p')
            ->leftJoin('p.child', 'c')->addSelect('c')
            ->andWhere('p.date_time >= :today')
            ->andWhere('p.date_time < :tomorrow')
            ->setParameter('today', $today)
            ->setParameter('tomorrow', $tomorrow)
            ->getQuery()
            ->getResult();

        $allPresences = $presenceRepository->findAll();

        return $this->render('dashboard/index.html.twig', [
            'user' => $user,
            'children' => $children,
            'activities' => $activities,
            'total_children' => $childRepository->count([]),
            'todaysPresences' => $todaysPresences,
            'presences' => $allPresences,
        ]);
    }

    #[Route('/dashboard/mark-presence', name: 'app_dashboard_mark_presence', methods: ['POST'])]
    public function markPresence(
        Request $request,
        ChildRepository $childRepository,
        PresenceRepository $presenceRepository,
        EntityManagerInterface $entityManager
    ): Response {
        $childId = $request->request->get('child_id');
        $isPresent = $request->request->getBoolean('present');

        $child = $childRepository->find($childId);
        if (!$child) {
            $this->addFlash('danger', 'Enfant non trouvé.');
            return $this->redirectToRoute('app_dashboard');
        }

        $today = new \DateTimeImmutable('today');
        $tomorrow = $today->modify('+1 day');

        $presence = $presenceRepository->createQueryBuilder('p')
            ->andWhere('p.child = :child')
            ->andWhere('p.date_time >= :today AND p.date_time < :tomorrow')
            ->setParameter('child', $child)
            ->setParameter('today', $today)
            ->setParameter('tomorrow', $tomorrow)
            ->getQuery()
            ->getOneOrNullResult();

        if (!$presence) {
            $presence = new Presence();
            $presence->setChild($child);
            $presence->setDateTime(new \DateTimeImmutable());
            $entityManager->persist($presence);
        }

        $presence->setPresent($isPresent);
        $entityManager->flush();

        $this->addFlash('success', 'Présence mise à jour pour ' . $child->getFirstname());

        return $this->redirectToRoute('app_dashboard');
    }
}


