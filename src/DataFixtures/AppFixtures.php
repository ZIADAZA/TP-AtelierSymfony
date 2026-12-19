<?php

namespace App\DataFixtures;

use App\Entity\{Intervention, Machine, Personne, Piece, User};
use App\Factory\{InterventionFactory, MachineFactory, PersonneFactory, PieceFactory};
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $hasher) {}

    public function load(ObjectManager $manager): void
    {
        
        $personnes = [];
        foreach (['Nadia' => '0600000001', 'Karim' => '0600000002'] as $nom => $tel) {
            $personnes[$nom] = (new Personne())->setNom($nom)->setTelephone($tel);
            $manager->persist($personnes[$nom]);
        }
        
        $machines = [];
        foreach ([['A12', 'Lenovo', 'Nadia'], ['C19', 'HP', 'Nadia'], ['B07', 'Dell', 'Karim']] as [$serie, $marque, $nom]) {
            $machines[$serie] = (new Machine())->setSerie($serie)->setMarque($marque)->setPersonne($personnes[$nom]);
            $manager->persist($machines[$serie]);
        }
        
        $pieces = [];
        foreach (['Ecran 14 pouces', 'Disque SSD 256 Go', 'Nappe d’écran', 'Batterie 45 Wh'] as $nom) {
            $piece = (new Piece())->setNom($nom);
            $manager->persist($piece);
            $pieces[] = $piece;
        }
        
        $donnees = [
            ['A12', 'Disque lent', 'clos', [1]],
            ['A12', 'Ecran noir', 'recu', [0, 2]],
            ['C19', 'Disque plein', 'clos', [1]],
            ['B07', 'Batterie faible', 'clos', [3]],
            ['C19', 'Clavier bloque', 'en_cours', []],
        ];
        foreach ($donnees as [$serie, $description, $statut, $indices]) {
            $intervention = (new Intervention())
                ->setMachine($machines[$serie])->setDescription($description)->setStatut($statut);
            foreach ($indices as $i) {
                $intervention->addPiece($pieces[$i]);
            }
            $manager->persist($intervention);
        }
        
        foreach (['test@example.com' => [], 'technicien@example.com' => ['ROLE_TECHNICIEN']] as $email => $roles) {
            $user = (new User())->setEmail($email)->setRoles($roles);
            $user->setPassword($this->hasher->hashPassword($user, 'password'));
            $manager->persist($user);
        }
        $manager->flush();

        
        foreach (PersonneFactory::createMany(5) as $personne) {
            foreach (MachineFactory::createMany(2, ['personne' => $personne]) as $machine) {
                InterventionFactory::createMany(3, ['machine' => $machine]);
            }
        }
        PieceFactory::createMany(6);
    }
}