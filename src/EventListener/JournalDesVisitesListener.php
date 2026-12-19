<?php
namespace App\EventListener;

use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\Event\ResponseEvent;

class JournalDesVisitesListener
{
    public function __construct(private LoggerInterface $logger) {}

    #[AsEventListener]
    public function onRequestEvent(RequestEvent $event): void
    {
        if ($this->concerne($event->getRequest()->attributes->get('_route'))) {
            $this->logger->info('Visite de '.$event->getRequest()->getPathInfo());
        }
    }

    #[AsEventListener]
    public function onResponseEvent(ResponseEvent $event): void
    {
        if ($this->concerne($event->getRequest()->attributes->get('_route'))) {
            $event->getResponse()->headers->set('X-Atelier', 'Solidaire');
        }
    }

    private function concerne(?string $route): bool
    {
        return null !== $route && 1 === preg_match('/^(machines|pieces)_/', $route);
    }
}