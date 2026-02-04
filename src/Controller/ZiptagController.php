<?php

namespace App\Controller;

use App\Entity\Ziptag;
use App\Form\ZiptagType;
use App\Repository\ZiptagRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/ziptag')]
final class ZiptagController extends AbstractController
{
    #[Route(name: 'app_ziptag_index', methods: ['GET'])]
    public function index(ZiptagRepository $ziptagRepository): Response
    {
        return $this->render('ziptag/index.html.twig', [
            'ziptags' => $ziptagRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_ziptag_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $ziptag = new Ziptag();
        $form = $this->createForm(ZiptagType::class, $ziptag);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($ziptag);
            $entityManager->flush();

            $this->addFlash('success', 'Ziptag created successfully.');

            return $this->redirectToRoute('app_ziptag_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('ziptag/new.html.twig', [
            'ziptag' => $ziptag,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_ziptag_show', methods: ['GET'])]
    public function show(Ziptag $ziptag): Response
    {
        return $this->render('ziptag/show.html.twig', [
            'ziptag' => $ziptag,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_ziptag_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Ziptag $ziptag, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ZiptagType::class, $ziptag);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Ziptag updated successfully.');

            return $this->redirectToRoute('app_ziptag_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('ziptag/edit.html.twig', [
            'ziptag' => $ziptag,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_ziptag_delete', methods: ['POST'])]
    public function delete(Request $request, Ziptag $ziptag, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$ziptag->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($ziptag);
            $entityManager->flush();

            $this->addFlash('success', 'Ziptag deleted successfully.');
        }

        return $this->redirectToRoute('app_ziptag_index', [], Response::HTTP_SEE_OTHER);
    }
}
