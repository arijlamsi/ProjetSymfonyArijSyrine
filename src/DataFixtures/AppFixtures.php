<?php

namespace App\DataFixtures;

use App\Entity\User;
use App\Entity\Plat;
use App\Entity\TableRestaurant;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        /* =======================
         * ADMIN USER
         * ======================= */
        $admin = new User();
        $admin->setEmail('admin@restaurant.com');
        $admin->setRoles(['ROLE_ADMIN']);

        $hashedPassword = $this->passwordHasher->hashPassword(
            $admin,
            'admin123' // password
        );
        $admin->setPassword($hashedPassword);

        $manager->persist($admin);

        /* =======================
         * TABLES
         * ======================= */
        for ($i = 1; $i <= 5; $i++) {
            $table = new TableRestaurant();
            $table->setNumero($i);
            $table->setCode('TABLE-' . $i);
            $table->setIsActive(true);

            $manager->persist($table);
        }

        /* =======================
         * PLATS
         * ======================= */
        $plats = [
            ['Pizza', 25, 'Main'],
            ['Pasta', 20, 'Main'],
            ['Salade', 12, 'Entrée'],
            ['Burger', 22, 'Main'],
            ['Tiramisu', 10, 'Dessert'],
        ];

        foreach ($plats as [$nom, $prix, $categorie]) {
            $plat = new Plat();
            $plat->setNom($nom);
            $plat->setPrix($prix);
            $plat->setCategorie($categorie);

            $manager->persist($plat);
        }

        $manager->flush();
    }
}
