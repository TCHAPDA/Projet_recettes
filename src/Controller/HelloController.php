<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Taxe\CalculatorTaxe;
use App\Service\SendMailService;

final class HelloController extends AbstractController
{
    #[Route('/hello', name: 'app_hello', methods: ['GET'])]
    public function index(CalculatorTaxe $calculatorTaxe): Response
    {
        $prixHT = 360;
        $tva = $calculatorTaxe->calculerTVA($prixHT);
        $ttc = $calculatorTaxe->calculerTTC($prixHT);

        return $this->render('hello/index.html.twig', [
            'controller_name' => 'HelloController',
            'prixHT' => $prixHT,
            'tva' => $tva,
            'ttc' => $ttc,
        ]);
    }

    #[Route('/hello_world', name: 'app_hello_world')]
    public function show_hello_world(): Response
    {
        return $this->render('hello/hello_world.html.twig');
    }

    #[Route('/test-mail', name: 'app_test_mail')]
    public function testMail(SendMailService $mailer): Response
    {
        $prenom = 'Patrick';
        $nom = 'Tchapda';

        $mailer->send(
            'no-reply@monsite.net',
            'destinataire@monsite.net',
            'Titre de mon message',
            'test',
            ['prenom' => $prenom, 'nom' => $nom]
        );

        return new Response('Email envoyé');
    }

    #[Route('/test-mail-tous', name: 'app_test_mail_tous')]
    public function testMailTous(SendMailService $sendMailService): Response
    {
        $nbEnvoyes = $sendMailService->dire_bonjour_a_tous();

    return new Response("Emails envoyés : {$nbEnvoyes}");
    }
}
