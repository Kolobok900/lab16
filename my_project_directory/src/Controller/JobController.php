<?php

namespace App\Controller;

use App\Entity\User;
use App\Entity\Job;
use App\Repository\JobRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

final class JobController extends AbstractController
{
    #[Route('/job', name: 'app_job')]
    public function index(JobRepository $jobRepository): Response
    {
        $jobs = $jobRepository->createQueryBuilder('job')
            ->select('job.id', 'job.name', 'u.username as creator')
            ->join('job.creator', 'u')
            ->getQuery()
            ->getResult();
        return $this->render('job/index.html.twig', [
            'jobs' => $jobs,
        ]);
    }
    #[Route('/job/jobcreateform', name: 'jobformcreate', methods: ['GET'])]
    public function formCreate(Request $request, UserRepository $userRepository)
    {
        $users = $userRepository->findAll();
        return $this->render('job/create.html.twig', [
            'users' => $users,
        ]);
    }
    #[Route('/job/create', name: 'jobcreate', methods: ['POST'])]
    public function create(Request $request, UserRepository $userRepository, EntityManagerInterface $entityManager): Response
    {
        $job = new Job();
        $job->setName($request->request->get('name'));
        $user = $userRepository->find($request->request->get('user'));
        $job->setCreator($user);
        $entityManager->persist($job);
        $entityManager->flush();
        return $this->redirectToRoute('app_job');
    }
    #[Route('/greetings', name: 'greet')]
    public function greetings(): Response
    {
        $user = $this->getUser();
        return $this->render('job/greet.html.twig', [
            'user' => $user,
        ]);
    }
    #[Route(path: '/formregister', name: 'form_register')]
    public function formregister(): Response
    {
        return $this->render('security/register.html.twig');
    }
    #[Route(path: '/register', name: 'app_register')]
    public function register(Request $request, UserPasswordHasherInterface $passwordHasher, EntityManagerInterface $entityManager): Response
    {
        $user = new User();

        $firstName = $request->request->get('firstN');
        $lastName = $request->request->get('lastN');
        $nickname = $request->request->get('nickname');
        $plainPassword = $request->request->get('password');

        $hashedPassword = $passwordHasher->hashPassword(
            $user,
            $plainPassword
        );

        $user->setPassword($hashedPassword);
        $user->setFirstName($firstName);
        $user->setLastName($lastName);
        $user->setUsername($nickname);
        $user->setRoles([]);

        $entityManager->persist($user);
        $entityManager->flush();

        return $this->redirectToRoute('app_login');
    }
}
