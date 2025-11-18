<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\UserType;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/user')]
final class UserController extends AbstractController
{
    #[Route(name: 'app_user_index', methods: ['GET'])]
    public function index(UserRepository $userRepository): Response
    {
        return $this->render('user/index.html.twig', [
            'users' => $userRepository->findAll(),
        ]);
    }

    

/*
#[Route('/add', name: 'app_user_add', methods: ['GET'])]
public function add(EntityManagerInterface $entityManager): Response
{
    $user = new User();
    
    $user->setNom('Dupont');
    $user->setPrenom('Jean');
    $user->setEmail('jean.dupont@example.com');
    
    // Plain password (not hashed) – works only if you're NOT using Symfony Security
    $user->setPassword('123456');
    
    $user->setRoles(['ROLE_USER']);

    $entityManager->persist($user);
    $entityManager->flush();

    return $this->render('user/success.html.twig', [
        'message' => 'Utilisateur ajouté ! ID = ' . $user->getId(),
    ]);
}*/

    
#[Route('/add', name: 'app_user_add')]
public function add(EntityManagerInterface $entityManager): Response
{
    $user = (new User())
        ->setNom('Toto')
        ->setPrenom('Titi')
        ->setEmail('toto@example.com')
        ->setPassword('123456')        // plain text, no hash
        ->setRoles(['ROLE_USER']);

    $entityManager->persist($user);
    $entityManager->flush();

    return new Response('Utilisateur ajouté ! ID = ' . $user->getId());
}


    #[Route('/new', name: 'app_user_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $user = new User();
        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($user);
            $entityManager->flush();

            return $this->redirectToRoute('app_user_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('user/new.html.twig', [
            'user' => $user,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_user_show', methods: ['GET'])]
    public function show(User $user): Response
    {
        return $this->render('user/show.html.twig', [
            'user' => $user,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_user_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, User $user, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_user_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('user/edit.html.twig', [
            'user' => $user,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_user_delete', methods: ['POST'])]
    public function delete(Request $request, User $user, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$user->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($user);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_user_index', [], Response::HTTP_SEE_OTHER);
    }
}
