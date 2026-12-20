<?php

namespace App\Entity;

use Symfony\Component\Validator\Constraints as Assert;

class Contact
{
    #[Assert\NotBlank(message: 'Veuillez renseigner votre nom.')]
    #[Assert\Length(max: 100)]
    public ?string $fullName = null;

    #[Assert\NotBlank(message: 'Veuillez renseigner votre email.')]
    #[Assert\Email(message: 'Adresse email invalide.')]
    public ?string $email = null;

    #[Assert\NotBlank(message: 'Veuillez renseigner un sujet.')]
    #[Assert\Length(max: 150)]
    public ?string $subject = null;

    #[Assert\NotBlank(message: 'Veuillez écrire votre message.')]
    public ?string $message = null;
}