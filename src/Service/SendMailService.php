<?php

namespace App\Service;

use App\Entity\User;
use App\Repository\UserRepository;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;

class SendMailService
{
    public function __construct(
        private MailerInterface $mailer,
        private UserRepository $userRepository
    ) {
    }

    public function send(
        string $from,
        string $to,
        string $subject,
        string $template,
        array $context
    ): void {
        $email = (new TemplatedEmail())
            ->from($from)
            ->to($to)
            ->subject($subject)
            ->htmlTemplate("emails/$template.html.twig")
            ->context($context);

        $this->mailer->send($email);
    }

    public function dire_bonjour_a_tous(string $from = 'no-reply@monsite.net'): void
    {
        $users = $this->userRepository->findAll();

        foreach ($users as $user) {
            if (!$user instanceof User || !$user->getEmail()) {
                continue;
            }

            $emailAddress = (string) $user->getEmail();

            $this->send(
                $from,
                $emailAddress,
                'Bonjour',
                'test',
                [
                    'prenom' => method_exists($user, 'getPrenom') ? (string) $user->getPrenom() : '',
                    'nom' => method_exists($user, 'getNom') ? (string) $user->getNom() : '',
                    'userEmail' => $emailAddress,
                    'message' => 'Bonjour',
                ]
            );
        }
    }

    public function dire_bonjour(string $emailUser, string $from = 'no-reply@monsite.net'): void
    {
        $this->send(
            $from,
            $emailUser,
            'Connexion détectée',
            'test',
            [
                'prenom' => '',
                'nom' => '',
                'userEmail' => $emailUser,
                'message' => 'Bonjour, une connexion a été détectée',
            ]
        );
    }
}