<?php

namespace App\Controller;

use App\Entity\Contact;
use App\Form\ContactType;
use App\Service\SendMailService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ContactController extends AbstractController
{
    #[Route('/contact', name: 'app_contact', methods: ['GET', 'POST'])]
    public function index(Request $request, SendMailService $sendMailService): Response
    {
        $contact = new Contact();
        $form = $this->createForm(ContactType::class, $contact);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $adminEmail = 'admin@monsite.net';

            $sendMailService->send(
                'no-reply@monsite.net',
                $adminEmail,
                '[Contact] ' . (string) $contact->subject,
                'contact',
                [
                    'fullName' => (string) $contact->fullName,
                    'contactEmail' => (string) $contact->email,
                    'subject' => (string) $contact->subject,
                    'message' => (string) $contact->message,
                ]
            );

            $this->addFlash('success', 'Votre message a bien été envoyé à l’administrateur.');

            return $this->redirectToRoute('app_contact');
        }

        return $this->render('contact/index.html.twig', [
            'form' => $form,
        ]);
    }
}