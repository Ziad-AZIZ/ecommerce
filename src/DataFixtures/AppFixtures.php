<?php
namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Product;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $cat1 = new Category();
        $cat1->setName('Electronics');
        $manager->persist($cat1);

        $cat2 = new Category();
        $cat2->setName('Audio');
        $manager->persist($cat2);

        $cat3 = new Category();
        $cat3->setName('Accessories');
        $manager->persist($cat3);

        $p1 = new Product();
        $p1->setName('Wireless Headphones');
        $p1->setPrice(79.99);
        $p1->setDescription('High quality wireless headphones with noise cancellation.');
        $p1->setCategory($cat1);
        $manager->persist($p1);

        $p2 = new Product();
        $p2->setName('Gaming Mouse');
        $p2->setPrice(49.99);
        $p2->setDescription('Ergonomic gaming mouse with RGB lighting.');
        $p2->setCategory($cat1);
        $manager->persist($p2);

        $p3 = new Product();
        $p3->setName('AirPods');
        $p3->setPrice(129.99);
        $p3->setDescription('Premium wireless earbuds with active noise cancellation.');
        $p3->setCategory($cat2);
        $manager->persist($p3);

        $p4 = new Product();
        $p4->setName('Bluetooth Speaker');
        $p4->setPrice(59.99);
        $p4->setDescription('Portable bluetooth speaker with 360 sound.');
        $p4->setCategory($cat2);
        $manager->persist($p4);

        $p5 = new Product();
        $p5->setName('USB-C Cable');
        $p5->setPrice(9.99);
        $p5->setDescription('Fast charging USB-C cable 2 meters.');
        $p5->setCategory($cat3);
        $manager->persist($p5);

        $manager->flush();
    }
}
