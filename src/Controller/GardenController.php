<?php

namespace App\Controller;

use App\Entity\GardenTesnimeFekih;
use App\Repository\GardenTesnimeFekihRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\garden;
use App\Form\AddEditGardenType;
use App\Repository\gardenRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;

final class GardenController extends AbstractController
{
    #[Route('/garden', name: 'app_garden')]
    public function index(): Response
    {
        return $this->render('garden/index.html.twig', [
            'controller_name' => 'GardenController',
        ]);
    }
    #[Route('/garden/list', name:'app_garden_list')]
    public function gardenList(GardenTesnimeFekihRepository $repo): Response {
    $gardensDB = $repo->findAll();
    return $this->render('garden/garden.html.twig', [
        'gardens' => $gardensDB
    ]);
}
#[Route('/garden/details/{id}', name: 'app_garden_details')]
    public function details($id, GardenTesnimeFekihRepository $repo): Response
    {
        $garden = $repo->find($id);

        return $this->render('garden/details.html.twig', [
            'garden' => $garden,
            'title' => 'Garden Details',
        ]);
    }

    // ✅ CREATE
    #[Route('/garden/create', name:'app_garden_create')]
    public function create(Request $request, EntityManagerInterface $em): Response
    {
        $garden = new GardenTesnimeFekih();
        $form = $this->createForm(AddEditGardenType::class, $garden);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($garden);
            $em->flush();
            return $this->redirectToRoute('app_garden_list');
        }

        return $this->render('garden/form.html.twig', [
            'form' => $form,
            'title' => 'Create Garden',
        ]);
    }

    // ✅ UPDATE
    #[Route('/garden/update/{id}', name:'app_garden_update')]
    public function update($id, Request $request, GardenTesnimeFekihRepository $repo, EntityManagerInterface $em): Response
    {
        $garden = $repo->find($id);
        $form = $this->createForm(AddEditGardenType::class, $garden);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            return $this->redirectToRoute('app_garden_list');
        }

        return $this->render('garden/form.html.twig', [
            'form' => $form,
            'title' => 'Update Garden',
        ]);
    }

    // ✅ DELETE
    #[Route('/garden/delete/{id}', name:'app_garden_delete')]
    public function delete($id, GardenTesnimeFekihRepository $repo, EntityManagerInterface $em): Response
    {
        $garden = $repo->find($id);
        if ($garden) {
            $em->remove($garden);
            $em->flush();
        }

        return $this->redirectToRoute('app_garden_list');
    }
}


