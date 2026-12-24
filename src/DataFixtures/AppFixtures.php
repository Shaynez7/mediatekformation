<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

/**
 * Fixture principale de chargement des données de test
 */
class AppFixtures extends Fixture
{
    /**
     * Charge les données
     * @param ObjectManager $manager Gestionnaire d'entités
     * @return void
     */
    public function load(ObjectManager $manager): void
    {
        // $product = new Product();
        // $manager->persist($product);

        $manager->flush();
    }
}
