<?php

namespace App\EventListener;

use App\Entity\Ingredient;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsEntityListener;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Events;
use Symfony\Component\String\Slugger\SluggerInterface;

#[AsEntityListener(event: Events::prePersist, entity: Ingredient::class)]
#[AsEntityListener(event: Events::preUpdate, entity: Ingredient::class)]
class IngredientListener
{
    // public function __construct(
    //     private SluggerInterface $slugger,
    //     private EntityManagerInterface $entityManager
    // ) {
    // }

    private SluggerInterface $slugger;
    private ?EntityManagerInterface $entityManager;

    public function __construct(
        SluggerInterface $slugger,
        ?EntityManagerInterface $entityManager = null
    ){
        $this->slugger = $slugger;
        $this->entityManager = $entityManager;
    }

    public function prePersist(Ingredient $ingredient): void
    {
        $this->updateSlug($ingredient);
    }

    public function preUpdate(Ingredient $ingredient): void
    {
        $ingredient->setUpdatedAt(new \DateTimeImmutable());
        $this->updateSlug($ingredient);

        if ($this->entityManager) {
            $metadata = $this->entityManager->getClassMetadata(Ingredient::class);
            $this->entityManager->getUnitOfWork()->recomputeSingleEntityChangeSet($metadata, $ingredient);
        }
    }

    private function updateSlug(Ingredient $ingredient): void
    {
        if ($ingredient->getName() !== null) {
            $ingredient->setSlug(
                (string) $this->slugger->slug($ingredient->getName())->lower()
            );
        }
    }
}