<?php // NotificateurSms.php
namespace App\Service;

use App\Entity\Personne;
use Symfony\Component\DependencyInjection\Attribute\AsAlias;
use Symfony\Contracts\HttpClient\HttpClientInterface;

#[AsAlias(Notificateur::class, when: 'prod')]
class NotificateurSms implements Notificateur
{
    public function __construct(private HttpClientInterface $client) {}

    public function prevenir(Personne $personne, string $message): void
    {
        // l'adresse hiya d'exemple, ma kaynach SMS 7a9i9i
        $this->client->request('POST', 'https://sms.example.com/send', [
            'json' => ['to' => $personne->getTelephone(), 'text' => $message],
        ]);
    }
}
