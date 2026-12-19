<?php
namespace App\Security\Voter;

use App\Entity\Intervention;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

final class InterventionVoter extends Voter
{
    public const CLOTURER = 'INTERVENTION_CLOTURER';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return self::CLOTURER === $attribute && $subject instanceof Intervention;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        return in_array('ROLE_TECHNICIEN', $token->getRoleNames(), true)
            && 'clos' !== $subject->getStatut();
    }
}