<?php

namespace App\Factory;

use App\Entity\Intervention;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Intervention>
 */
final class InterventionFactory extends PersistentObjectFactory
{
    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#factories-as-services
     *
     * @todo inject services if required
     */
    public function __construct()
    {
    }

    #[\Override]
    public static function class(): string
    {
        return Intervention::class;
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#model-factories
     *
     * @todo add your default values here
     */
    #[\Override]
    protected function defaults(): array|callable
    {
        return ['description' => self::faker()->randomElement(['Ecran fissuré', 'Surchauffe', 'Port USB mort', 'Clavier usé', 'Wi-Fi instable', 'Ventilateur bruyant', 'Charnière cassée', 'Ne démarre plus']),
        'statut' => self::faker()->randomElement(['recu', 'en_cours', 'clos']),
        'dateDepot' => new \DateTimeImmutable(),
        'machine' => MachineFactory::new()
        ];

    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    #[\Override]
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(Intervention $intervention): void {})
        ;
    }
}
